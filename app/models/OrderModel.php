<?php
declare(strict_types=1);

class OrderModel
{
    public const STATUS_META = [
        'pending'    => ['label' => 'Chờ xác nhận', 'css' => 'order-status--pending'],
        'preparing'  => ['label' => 'Đang pha chế', 'css' => 'order-status--preparing'],
        'delivering' => ['label' => 'Đang giao', 'css' => 'order-status--delivering'],
        'completed'  => ['label' => 'Hoàn thành', 'css' => 'order-status--completed'],
        'cancelled'  => ['label' => 'Đã hủy', 'css' => 'order-status--cancelled'],
    ];

    public const PAYMENT_LABELS = [
        'cod'           => 'Thanh toán khi nhận hàng (COD)',
        'bank_transfer' => 'Chuyển khoản ngân hàng',
    ];

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function generateOrderCode(): string
    {
        $prefix = 'VS-' . date('Ymd') . '-';
        do {
            $code = $prefix . random_int(1000, 9999);
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM orders WHERE order_code = :code');
            $stmt->execute([':code' => $code]);
            $exists = (int) $stmt->fetchColumn() > 0;
        } while ($exists);

        return $code;
    }

    /** Tạo đơn hàng & chi tiết đơn hàng trong 1 Transaction an toàn */
    public function createFromCart(array $cartSummary, array $customerData, ?int $userId): array
    {
        $items = $cartSummary['items'] ?? [];
        if (empty($items)) {
            throw new RuntimeException('Giỏ hàng hiện đang trống.');
        }

        $subtotal = (int) $cartSummary['subtotal'];
        $deliveryFee = (int) $cartSummary['delivery_fee'];
        $total = (int) $cartSummary['total'];
        $cartId = !empty($cartSummary['cart']['id']) ? (int) $cartSummary['cart']['id'] : null;
        $orderCode = $this->generateOrderCode();

        $this->db->beginTransaction();
        try {
            $sql = 'INSERT INTO orders (
                        order_code, user_id, cart_id,
                        customer_name, customer_phone, customer_email, customer_address,
                        delivery_slot, dietary_note, payment_method,
                        subtotal, delivery_fee, total, status
                    ) VALUES (
                        :order_code, :user_id, :cart_id,
                        :customer_name, :customer_phone, :customer_email, :customer_address,
                        :delivery_slot, :dietary_note, :payment_method,
                        :subtotal, :delivery_fee, :total, "pending"
                    )';

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':order_code'       => $orderCode,
                ':user_id'          => $userId,
                ':cart_id'          => $cartId,
                ':customer_name'    => trim((string) $customerData['name']),
                ':customer_phone'   => trim((string) $customerData['phone']),
                ':customer_email'   => mb_strtolower(trim((string) $customerData['email']), 'UTF-8'),
                ':customer_address' => trim((string) $customerData['address']),
                ':delivery_slot'    => trim((string) $customerData['delivery_slot']),
                ':dietary_note'     => trim((string) ($customerData['dietary_note'] ?? '')),
                ':payment_method'   => ($customerData['payment_method'] ?? 'cod') === 'bank_transfer' ? 'bank_transfer' : 'cod',
                ':subtotal'         => $subtotal,
                ':delivery_fee'     => $deliveryFee,
                ':total'            => $total,
            ]);

            $orderId = (int) $this->db->lastInsertId();

            $itemSql = 'INSERT INTO order_items (
                            order_id, product_id, item_type, name, quantity, unit_price, custom_data
                        ) VALUES (
                            :order_id, :product_id, :item_type, :name, :quantity, :unit_price, :custom_data
                        )';
            $itemStmt = $this->db->prepare($itemSql);

            foreach ($items as $item) {
                $displayName = (string) $item['name'];
                if (!empty($item['variant_label']) && !str_contains($displayName, (string) $item['variant_label'])) {
                    $displayName .= ' (' . $item['variant_label'] . ')';
                }

                $itemStmt->execute([
                    ':order_id'    => $orderId,
                    ':product_id'  => !empty($item['product_id']) ? (int) $item['product_id'] : null,
                    ':item_type'   => (string) ($item['item_type'] ?? 'product'),
                    ':name'        => $displayName,
                    ':quantity'    => max(1, (int) $item['quantity']),
                    ':unit_price'  => max(0, (int) $item['unit_price']),
                    ':custom_data' => $item['custom_data'] ?? null,
                ]);
            }

            if ($cartId !== null) {
                $updCart = $this->db->prepare('UPDATE carts SET status = "ordered" WHERE id = :id');
                $updCart->execute([':id' => $cartId]);
            }

            $this->db->commit();

            return [
                'id'         => $orderId,
                'order_code' => $orderCode,
                'total'      => $total,
            ];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /** Lịch sử đơn hàng của riêng thành viên đang đăng nhập */
    public function paginateByUser(int $userId, string $status, int $limit, int $offset): array
    {
        $conditions = ['user_id = :user_id'];
        $params = [':user_id' => $userId];

        if ($status !== '' && isset(self::STATUS_META[$status])) {
            $conditions[] = 'status = :status';
            $params[':status'] = $status;
        }

        $whereSql = 'WHERE ' . implode(' AND ', $conditions);

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM orders {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT * FROM orders {$whereSql} ORDER BY created_at DESC, id DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $orders = $this->attachItems($stmt->fetchAll());

        return [
            'items' => $orders,
            'total' => $total,
        ];
    }

    /** Lọc & phân trang toàn bộ đơn hàng cho Admin (Bước 15) */
    public function paginateAdmin(array $filters, int $limit, int $offset): array
    {
        $conditions = [];
        $params = [];

        $keyword = trim((string) ($filters['keyword'] ?? ''));
        if ($keyword !== '') {
            $conditions[] = '(order_code LIKE :kw OR customer_name LIKE :kw OR customer_phone LIKE :kw OR customer_email LIKE :kw)';
            $params[':kw'] = '%' . $keyword . '%';
        }

        $status = (string) ($filters['status'] ?? '');
        if ($status !== '' && isset(self::STATUS_META[$status])) {
            $conditions[] = 'status = :status';
            $params[':status'] = $status;
        }

        $whereSql = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM orders {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT * FROM orders {$whereSql} ORDER BY created_at DESC, id DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $this->attachItems($stmt->fetchAll()),
            'total' => $total,
        ];
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM orders WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!is_array($row)) {
            return null;
        }
        $hydrated = $this->attachItems([$row]);
        return $hydrated[0] ?? null;
    }

    public function updateStatus(int $id, string $status): bool
    {
        if (!isset(self::STATUS_META[$status])) {
            return false;
        }
        $stmt = $this->db->prepare('UPDATE orders SET status = :status WHERE id = :id');
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    private function attachItems(array $orders): array
    {
        if ($orders === []) {
            return [];
        }

        $ids = array_map(static fn (array $o): int => (int) $o['id'], $orders);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("SELECT * FROM order_items WHERE order_id IN ({$placeholders}) ORDER BY id ASC");
        $stmt->execute($ids);

        $grouped = [];
        foreach ($stmt->fetchAll() as $item) {
            $item['detail_text'] = CartModel::formatItemDetails($item);
            $grouped[(int) $item['order_id']][] = $item;
        }

        foreach ($orders as &$order) {
            $oid = (int) $order['id'];
            $order['items'] = $grouped[$oid] ?? [];
            $summaryParts = [];
            foreach ($order['items'] as $it) {
                $summaryParts[] = $it['name'] . ' × ' . (int) $it['quantity'];
            }
            $order['items_summary'] = implode(', ', $summaryParts);
        }
        unset($order);

        return $orders;
    }
}