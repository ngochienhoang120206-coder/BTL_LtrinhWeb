<?php
declare(strict_types=1);

class CartModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /** Đếm nhanh tổng số lượng món trong giỏ đang hoạt động (dùng cho Header Badge) */
    public static function getActiveBadgeCount(): int
    {
        try {
            $model = new self();
            $cart = $model->findCurrentActiveCart();
            if ($cart === null) {
                return 0;
            }
            $stmt = Database::getInstance()->prepare(
                'SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE cart_id = :cart_id'
            );
            $stmt->execute([':cart_id' => (int) $cart['id']]);
            return (int) $stmt->fetchColumn();
        } catch (Throwable $e) {
            return 0;
        }
    }

    public function generateNextCode(): string
    {
        $maxId = (int) $this->db->query('SELECT COALESCE(MAX(id), 0) FROM carts')->fetchColumn();
        $next = $maxId + 1;
        do {
            $code = 'GH' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM carts WHERE cart_code = :code');
            $stmt->execute([':code' => $code]);
            $exists = (int) $stmt->fetchColumn() > 0;
            $next++;
        } while ($exists);

        return $code;
    }

    /** Tìm giỏ hàng đang hoạt động của người dùng/phiên hiện tại (tự gộp giỏ khách khi đã đăng nhập) */
    public function findCurrentActiveCart(): ?array
    {
        $userId = AuthMiddleware::id();
        $sessionId = session_id();

        $guestCart = null;
        if ($sessionId !== '') {
            $stmt = $this->db->prepare(
                'SELECT * FROM carts WHERE session_id = :sid AND user_id IS NULL AND status = "active" ORDER BY id DESC LIMIT 1'
            );
            $stmt->execute([':sid' => $sessionId]);
            $row = $stmt->fetch();
            if (is_array($row)) {
                $guestCart = $row;
            }
        }

        if ($userId !== null) {
            $stmt = $this->db->prepare(
                'SELECT * FROM carts WHERE user_id = :uid AND status = "active" ORDER BY id DESC LIMIT 1'
            );
            $stmt->execute([':uid' => $userId]);
            $userCart = $stmt->fetch();
            $userCart = is_array($userCart) ? $userCart : null;

            if ($userCart !== null && $guestCart !== null) {
                $this->mergeGuestCartIntoUserCart((int) $guestCart['id'], (int) $userCart['id']);
                return $userCart;
            }

            if ($userCart === null && $guestCart !== null) {
                $upd = $this->db->prepare('UPDATE carts SET user_id = :uid WHERE id = :id');
                $upd->execute([':uid' => $userId, ':id' => (int) $guestCart['id']]);
                $guestCart['user_id'] = $userId;
                return $guestCart;
            }

            return $userCart;
        }

        return $guestCart;
    }

    public function getOrCreateActiveCart(): array
    {
        $existing = $this->findCurrentActiveCart();
        if ($existing !== null) {
            return $existing;
        }

        $userId = AuthMiddleware::id();
        $sessionId = session_id() ?: bin2hex(random_bytes(16));
        $code = $this->generateNextCode();

        $stmt = $this->db->prepare(
            'INSERT INTO carts (cart_code, user_id, session_id, status)
             VALUES (:code, :uid, :sid, "active")'
        );
        $stmt->execute([
            ':code' => $code,
            ':uid'  => $userId,
            ':sid'  => $sessionId,
        ]);

        $id = (int) $this->db->lastInsertId();
        return [
            'id'         => $id,
            'cart_code'  => $code,
            'user_id'    => $userId,
            'session_id' => $sessionId,
            'status'     => 'active',
        ];
    }

    /** Trả về toàn bộ thông tin giỏ hiện tại + danh sách món + tổng tiền */
    public function getCurrentCartSummary(): array
    {
        $cart = $this->findCurrentActiveCart();
        if ($cart === null) {
            return [
                'cart'         => null,
                'items'        => [],
                'item_count'   => 0,
                'subtotal'     => 0,
                'delivery_fee' => 0,
                'total'        => 0,
            ];
        }

        $items = $this->getItems((int) $cart['id']);
        $subtotal = 0;
        $itemCount = 0;

        foreach ($items as &$item) {
            $qty = max(1, (int) $item['quantity']);
            $price = (int) $item['unit_price'];
            $item['line_total'] = $price * $qty;
            $subtotal += $item['line_total'];
            $itemCount += $qty;
        }
        unset($item);

        $deliveryFee = ($subtotal === 0 || $subtotal >= FREE_SHIPPING_THRESHOLD) ? 0 : SHIPPING_FEE;

        return [
            'cart'         => $cart,
            'items'        => $items,
            'item_count'   => $itemCount,
            'subtotal'     => $subtotal,
            'delivery_fee' => $deliveryFee,
            'total'        => $subtotal + $deliveryFee,
        ];
    }

    public function getItems(int $cartId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM cart_items WHERE cart_id = :cart_id ORDER BY id ASC');
        $stmt->execute([':cart_id' => $cartId]);
        $rows = $stmt->fetchAll();

        foreach ($rows as &$row) {
            $custom = null;
            if (!empty($row['custom_data'])) {
                $decoded = json_decode((string) $row['custom_data'], true);
                if (is_array($decoded)) {
                    $custom = $decoded;
                }
            }
            $row['custom_parsed'] = $custom;
            $row['detail_text'] = self::formatItemDetails($row);
        }
        unset($row);

        return $rows;
    }

    public function addItem(int $cartId, array $data): void
    {
        $itemType = (string) ($data['item_type'] ?? 'product');
        $productId = !empty($data['product_id']) ? (int) $data['product_id'] : null;
        $name = trim((string) $data['name']);
        $variantLabel = trim((string) ($data['variant_label'] ?? '')) ?: null;
        $unitPrice = max(0, (int) $data['unit_price']);
        $quantity = max(1, min(50, (int) ($data['quantity'] ?? 1)));
        $image = trim((string) ($data['image'] ?? '')) ?: null;
        $customJson = !empty($data['custom_data'])
            ? json_encode($data['custom_data'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            : null;

        // Kiểm tra trùng món trong giỏ để cộng dồn số lượng
        $existing = $this->findMatchingItem($cartId, $itemType, $productId, $name, $variantLabel, $customJson);
        if ($existing !== null) {
            $newQty = min(50, (int) $existing['quantity'] + $quantity);
            $upd = $this->db->prepare('UPDATE cart_items SET quantity = :qty WHERE id = :id');
            $upd->execute([':qty' => $newQty, ':id' => (int) $existing['id']]);
        } else {
            $ins = $this->db->prepare(
                'INSERT INTO cart_items (cart_id, product_id, item_type, name, variant_label, unit_price, quantity, image, custom_data)
                 VALUES (:cart_id, :product_id, :item_type, :name, :variant_label, :unit_price, :quantity, :image, :custom_data)'
            );
            $ins->execute([
                ':cart_id'       => $cartId,
                ':product_id'    => $productId,
                ':item_type'     => $itemType,
                ':name'          => $name,
                ':variant_label' => $variantLabel,
                ':unit_price'    => $unitPrice,
                ':quantity'      => $quantity,
                ':image'         => $image,
                ':custom_data'   => $customJson,
            ]);
        }

        $this->touchCart($cartId);
    }

    public function updateItemQuantity(int $cartId, int $itemId, int $quantity): bool
    {
        if ($quantity <= 0) {
            return $this->removeItem($cartId, $itemId);
        }

        $safeQty = min(50, $quantity);
        $stmt = $this->db->prepare(
            'UPDATE cart_items SET quantity = :qty WHERE id = :id AND cart_id = :cart_id'
        );
        $ok = $stmt->execute([
            ':qty'     => $safeQty,
            ':id'      => $itemId,
            ':cart_id' => $cartId,
        ]);
        $this->touchCart($cartId);
        return $ok;
    }

    public function removeItem(int $cartId, int $itemId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM cart_items WHERE id = :id AND cart_id = :cart_id');
        $ok = $stmt->execute([':id' => $itemId, ':cart_id' => $cartId]);
        $this->touchCart($cartId);
        return $ok;
    }

    public function clearCart(int $cartId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM cart_items WHERE cart_id = :cart_id');
        $ok = $stmt->execute([':cart_id' => $cartId]);
        $this->touchCart($cartId);
        return $ok;
    }

    public function markAsOrdered(int $cartId): bool
    {
        $stmt = $this->db->prepare('UPDATE carts SET status = "ordered" WHERE id = :id');
        return $stmt->execute([':id' => $cartId]);
    }

    /** Lọc & phân trang danh sách Giỏ hàng cho Admin (Bước 15) */
    public function paginateAdmin(array $filters, int $limit, int $offset): array
    {
        $conditions = [];
        $params = [];

        $keyword = trim((string) ($filters['cart_keyword'] ?? ''));
        if ($keyword !== '') {
            $conditions[] = '(c.cart_code LIKE :kw OR c.session_id LIKE :kw OR u.name LIKE :kw OR u.email LIKE :kw)';
            $params[':kw'] = '%' . $keyword . '%';
        }

        $status = (string) ($filters['cart_status'] ?? '');
        if (in_array($status, ['active', 'ordered', 'abandoned'], true)) {
            $conditions[] = 'c.status = :status';
            $params[':status'] = $status;
        }

        $whereSql = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $countSql = "SELECT COUNT(*) FROM carts c LEFT JOIN users u ON u.id = c.user_id {$whereSql}";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT c.*, u.name AS user_name, u.email AS user_email, u.phone AS user_phone,
                       COALESCE(SUM(ci.quantity), 0) AS total_qty,
                       COALESCE(SUM(ci.quantity * ci.unit_price), 0) AS subtotal
                FROM carts c
                LEFT JOIN users u ON u.id = c.user_id
                LEFT JOIN cart_items ci ON ci.cart_id = c.id
                {$whereSql}
                GROUP BY c.id
                ORDER BY c.id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $carts = $stmt->fetchAll();
        foreach ($carts as &$c) {
            $c['items'] = $this->getItems((int) $c['id']);
        }
        unset($c);

        return [
            'items' => $carts,
            'total' => $total,
        ];
    }

    public function updateStatus(int $cartId, string $status): bool
    {
        if (!in_array($status, ['active', 'ordered', 'abandoned'], true)) {
            return false;
        }
        $stmt = $this->db->prepare('UPDATE carts SET status = :status WHERE id = :id');
        return $stmt->execute([':status' => $status, ':id' => $cartId]);
    }

    public static function formatItemDetails(array $item): string
    {
        $parts = [];
        if (!empty($item['variant_label'])) {
            $parts[] = (string) $item['variant_label'];
        }
        $custom = $item['custom_parsed'] ?? null;
        if ($custom === null && !empty($item['custom_data'])) {
            $decoded = json_decode((string) $item['custom_data'], true);
            if (is_array($decoded)) {
                $custom = $decoded;
            }
        }
        if (is_array($custom)) {
            if (!empty($custom['base'])) {
                $parts[] = 'Nền: ' . $custom['base'];
            }
            if (!empty($custom['protein'])) {
                $parts[] = 'Đạm: ' . $custom['protein'];
            }
            if (!empty($custom['toppings'])) {
                $parts[] = 'Topping: ' . $custom['toppings'];
            }
            if (!empty($custom['sauce'])) {
                $parts[] = 'Sauce: ' . $custom['sauce'];
            }
            if (!empty($custom['kcal'])) {
                $parts[] = (int) $custom['kcal'] . ' kcal';
            }
        }

        return implode(' • ', $parts);
    }

    private function findMatchingItem(
        int $cartId,
        string $itemType,
        ?int $productId,
        string $name,
        ?string $variantLabel,
        ?string $customJson
    ): ?array {
        $stmt = $this->db->prepare('SELECT * FROM cart_items WHERE cart_id = :cart_id AND item_type = :type');
        $stmt->execute([':cart_id' => $cartId, ':type' => $itemType]);

        foreach ($stmt->fetchAll() as $row) {
            if ($itemType === 'product') {
                if ((int) $row['product_id'] === (int) $productId && (string) ($row['variant_label'] ?? '') === (string) ($variantLabel ?? '')) {
                    return $row;
                }
            } elseif ($itemType === 'detox_plan') {
                if ((string) $row['name'] === $name) {
                    return $row;
                }
            } elseif ($itemType === 'custom_salad') {
                if ((string) ($row['custom_data'] ?? '') === (string) ($customJson ?? '')) {
                    return $row;
                }
            }
        }

        return null;
    }

    private function mergeGuestCartIntoUserCart(int $guestCartId, int $userCartId): void
    {
        if ($guestCartId === $userCartId) {
            return;
        }
        $guestItems = $this->getItems($guestCartId);
        foreach ($guestItems as $gi) {
            $this->addItem($userCartId, [
                'product_id'    => $gi['product_id'],
                'item_type'     => $gi['item_type'],
                'name'          => $gi['name'],
                'variant_label' => $gi['variant_label'],
                'unit_price'    => $gi['unit_price'],
                'quantity'      => $gi['quantity'],
                'image'         => $gi['image'],
                'custom_data'   => $gi['custom_parsed'],
            ]);
        }
        $del = $this->db->prepare('DELETE FROM carts WHERE id = :id');
        $del->execute([':id' => $guestCartId]);
    }

    private function touchCart(int $cartId): void
    {
        $stmt = $this->db->prepare('UPDATE carts SET updated_at = NOW() WHERE id = :id');
        $stmt->execute([':id' => $cartId]);
    }
}