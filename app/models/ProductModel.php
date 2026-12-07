<?php
declare(strict_types=1);

class ProductModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getCategories(): array
    {
        return $this->db->query(
            'SELECT * FROM categories ORDER BY sort_order ASC, id ASC'
        )->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return is_array($row) ? $this->hydrate($row) : null;
    }

    public function findBySlug(string $slug, bool $onlyActive = true): ?array
    {
        $activeSql = $onlyActive ? ' AND p.is_active = 1' : '';
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.slug = :slug{$activeSql}
             LIMIT 1"
        );
        $stmt->execute([':slug' => trim($slug)]);
        $row = $stmt->fetch();
        return is_array($row) ? $this->hydrate($row) : null;
    }

    public function slugExists(string $slug, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM products WHERE slug = :slug AND id != :id');
            $stmt->execute([':slug' => $slug, ':id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM products WHERE slug = :slug');
            $stmt->execute([':slug' => $slug]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }

    public function generateUniqueSlug(string $name, ?string $preferredSlug = null, ?int $excludeId = null): string
    {
        $base = slugify($preferredSlug !== null && trim($preferredSlug) !== '' ? $preferredSlug : $name);
        $slug = $base;
        $counter = 2;
        while ($this->slugExists($slug, $excludeId)) {
            $slug = $base . '-' . $counter;
            $counter++;
        }
        return $slug;
    }

    public function generateNextCode(): string
    {
        $maxId = (int) $this->db->query('SELECT COALESCE(MAX(id), 0) FROM products')->fetchColumn();
        $next = $maxId + 1;
        do {
            $code = 'SP' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM products WHERE product_code = :code');
            $stmt->execute([':code' => $code]);
            $exists = (int) $stmt->fetchColumn() > 0;
            $next++;
        } while ($exists);

        return $code;
    }

    /** Phân trang + tìm kiếm + lọc danh mục, mức giá, mục tiêu dinh dưỡng, trạng thái */
    public function paginate(array $filters, int $limit, int $offset, bool $onlyActive = true): array
    {
        $conditions = [];
        $params = [];

        if ($onlyActive) {
            $conditions[] = 'p.is_active = 1';
        } else {
            $status = (string) ($filters['status'] ?? '');
            if ($status === '1' || $status === 'active') {
                $conditions[] = 'p.is_active = 1';
            } elseif ($status === '0' || $status === 'hidden') {
                $conditions[] = 'p.is_active = 0';
            }
        }

        $keyword = trim((string) ($filters['keyword'] ?? ''));
        if ($keyword !== '') {
            $conditions[] = '(p.name LIKE :kw OR p.product_code LIKE :kw OR p.description LIKE :kw OR p.ingredients LIKE :kw OR p.meta_keywords LIKE :kw)';
            $params[':kw'] = '%' . $keyword . '%';
        }

        $category = trim((string) ($filters['category'] ?? ''));
        if ($category !== '') {
            if ($category === 'juice') {
                $category = 'cold-pressed-juice';
            }
            if (ctype_digit($category)) {
                $conditions[] = 'p.category_id = :category_id';
                $params[':category_id'] = (int) $category;
            } else {
                $conditions[] = 'c.slug = :category_slug';
                $params[':category_slug'] = $category;
            }
        }

        $priceRange = (string) ($filters['price'] ?? '');
        if ($priceRange === 'under-80000') {
            $conditions[] = 'p.price < 80000';
        } elseif ($priceRange === '80000-150000') {
            $conditions[] = 'p.price BETWEEN 80000 AND 150000';
        } elseif ($priceRange === 'over-150000') {
            $conditions[] = 'p.price > 150000';
        }

        $goal = trim((string) ($filters['goal'] ?? ''));
        if (in_array($goal, ['light', 'protein', 'energy', 'detox'], true)) {
            $conditions[] = 'FIND_IN_SET(:goal, p.goals) > 0';
            $params[':goal'] = $goal;
        }

        $whereSql = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $countSql = "SELECT COUNT(*) FROM products p LEFT JOIN categories c ON c.id = p.category_id {$whereSql}";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $orderBy = $onlyActive ? 'p.is_featured DESC, p.id ASC' : 'p.id DESC';
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                {$whereSql}
                ORDER BY {$orderBy}
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $items = array_map([$this, 'hydrate'], $stmt->fetchAll());

        return [
            'items' => $items,
            'total' => $total,
        ];
    }

    /** Lấy tối đa 3 sản phẩm liên quan (ưu tiên cùng danh mục) */
    public function getRelated(int $excludeId, ?int $categoryId, int $limit = 3): array
    {
        $sql = 'SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE p.is_active = 1 AND p.id != :exclude_id
                ORDER BY CASE WHEN p.category_id = :cat_id THEN 0 ELSE 1 END, p.is_featured DESC, p.id ASC
                LIMIT :limit';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':exclude_id', $excludeId, PDO::PARAM_INT);
        $stmt->bindValue(':cat_id', (int) ($categoryId ?? 0), PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    /** Lấy danh sách đánh giá đã duyệt của sản phẩm */
    public function getApprovedReviews(int $productId): array
    {
        $sql = 'SELECT cm.*, u.avatar AS user_avatar
                FROM comments cm
                LEFT JOIN users u ON u.id = cm.user_id
                WHERE cm.product_id = :product_id AND cm.status = "visible"
                ORDER BY cm.created_at DESC, cm.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':product_id' => $productId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO products (
                    product_code, category_id, name, slug, description, long_description,
                    ingredients, sauce_options, serving, variants_json, goals, price,
                    image, detail_images_json, kcal, protein, carbs, fat,
                    meta_title, meta_description, meta_keywords, is_featured, is_active
                ) VALUES (
                    :product_code, :category_id, :name, :slug, :description, :long_description,
                    :ingredients, :sauce_options, :serving, :variants_json, :goals, :price,
                    :image, :detail_images_json, :kcal, :protein, :carbs, :fat,
                    :meta_title, :meta_description, :meta_keywords, :is_featured, :is_active
                )';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':product_code'       => $this->generateNextCode(),
            ':category_id'        => !empty($data['category_id']) ? (int) $data['category_id'] : null,
            ':name'               => trim((string) $data['name']),
            ':slug'               => (string) $data['slug'],
            ':description'        => trim((string) ($data['description'] ?? '')),
            ':long_description'   => trim((string) ($data['long_description'] ?? '')) ?: null,
            ':ingredients'        => trim((string) ($data['ingredients'] ?? '')) ?: null,
            ':sauce_options'      => trim((string) ($data['sauce_options'] ?? '')) ?: null,
            ':serving'            => trim((string) ($data['serving'] ?? '')) ?: null,
            ':variants_json'      => $data['variants_json'] ?? null,
            ':goals'              => trim((string) ($data['goals'] ?? '')) ?: null,
            ':price'              => (int) $data['price'],
            ':image'              => (string) $data['image'],
            ':detail_images_json' => $data['detail_images_json'] ?? null,
            ':kcal'               => $data['kcal'] !== null && $data['kcal'] !== '' ? (int) $data['kcal'] : null,
            ':protein'            => $data['protein'] !== null && $data['protein'] !== '' ? (float) $data['protein'] : null,
            ':carbs'              => $data['carbs'] !== null && $data['carbs'] !== '' ? (float) $data['carbs'] : null,
            ':fat'                => $data['fat'] !== null && $data['fat'] !== '' ? (float) $data['fat'] : null,
            ':meta_title'         => trim((string) ($data['meta_title'] ?? '')) ?: null,
            ':meta_description'   => trim((string) ($data['meta_description'] ?? '')) ?: null,
            ':meta_keywords'      => trim((string) ($data['meta_keywords'] ?? '')) ?: null,
            ':is_featured'        => !empty($data['is_featured']) ? 1 : 0,
            ':is_active'          => isset($data['is_active']) ? (int) $data['is_active'] : 1,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE products
                SET category_id = :category_id,
                    name = :name,
                    slug = :slug,
                    description = :description,
                    long_description = :long_description,
                    ingredients = :ingredients,
                    sauce_options = :sauce_options,
                    serving = :serving,
                    variants_json = :variants_json,
                    goals = :goals,
                    price = :price,
                    image = :image,
                    kcal = :kcal,
                    protein = :protein,
                    carbs = :carbs,
                    fat = :fat,
                    meta_title = :meta_title,
                    meta_description = :meta_description,
                    meta_keywords = :meta_keywords,
                    is_featured = :is_featured,
                    is_active = :is_active
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':category_id'      => !empty($data['category_id']) ? (int) $data['category_id'] : null,
            ':name'             => trim((string) $data['name']),
            ':slug'             => (string) $data['slug'],
            ':description'      => trim((string) ($data['description'] ?? '')),
            ':long_description' => trim((string) ($data['long_description'] ?? '')) ?: null,
            ':ingredients'      => trim((string) ($data['ingredients'] ?? '')) ?: null,
            ':sauce_options'    => trim((string) ($data['sauce_options'] ?? '')) ?: null,
            ':serving'          => trim((string) ($data['serving'] ?? '')) ?: null,
            ':variants_json'    => $data['variants_json'] ?? null,
            ':goals'            => trim((string) ($data['goals'] ?? '')) ?: null,
            ':price'            => (int) $data['price'],
            ':image'            => (string) $data['image'],
            ':kcal'             => $data['kcal'] !== null && $data['kcal'] !== '' ? (int) $data['kcal'] : null,
            ':protein'          => $data['protein'] !== null && $data['protein'] !== '' ? (float) $data['protein'] : null,
            ':carbs'            => $data['carbs'] !== null && $data['carbs'] !== '' ? (float) $data['carbs'] : null,
            ':fat'              => $data['fat'] !== null && $data['fat'] !== '' ? (float) $data['fat'] : null,
            ':meta_title'       => trim((string) ($data['meta_title'] ?? '')) ?: null,
            ':meta_description' => trim((string) ($data['meta_description'] ?? '')) ?: null,
            ':meta_keywords'    => trim((string) ($data['meta_keywords'] ?? '')) ?: null,
            ':is_featured'      => !empty($data['is_featured']) ? 1 : 0,
            ':is_active'        => isset($data['is_active']) ? (int) $data['is_active'] : 1,
            ':id'               => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /** Chuẩn hóa trường JSON & mảng tách dấu phẩy cho View */
    private function hydrate(array $row): array
    {
        $variants = [];
        if (!empty($row['variants_json'])) {
            $decoded = json_decode((string) $row['variants_json'], true);
            if (is_array($decoded)) {
                $variants = $decoded;
            }
        }
        $row['variants'] = $variants;

        $detailImages = [];
        if (!empty($row['detail_images_json'])) {
            $decoded = json_decode((string) $row['detail_images_json'], true);
            if (is_array($decoded)) {
                $detailImages = array_values(array_filter(
                    $decoded,
                    static fn ($p): bool => is_string($p) && trim($p) !== ''
                ));
            }
        }
        $row['detail_images'] = $detailImages;

        $row['ingredients_list'] = !empty($row['ingredients'])
            ? array_values(array_filter(array_map('trim', explode(',', (string) $row['ingredients']))))
            : [];

        $row['sauce_list'] = !empty($row['sauce_options'])
            ? array_values(array_filter(array_map('trim', explode(',', (string) $row['sauce_options']))))
            : [];

        $slug = (string) ($row['category_slug'] ?? 'salad');
        $cssMap = [
            'salad'              => 'salad',
            'cold-pressed-juice' => 'juice',
            'smoothie'           => 'smoothie',
            'detox'              => 'detox',
        ];
        $row['category_css'] = $cssMap[$slug] ?? 'salad';

        return $row;
    }
}