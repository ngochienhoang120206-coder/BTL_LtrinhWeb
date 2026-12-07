<?php
declare(strict_types=1);

class SaladIngredientModel
{
    public const GROUP_ORDER = ['base', 'protein', 'topping', 'sauce'];

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /** Lấy toàn bộ nguyên liệu đang bán, gom sẵn thành 4 nhóm Base / Protein / Topping / Sauce */
    public function getActiveGrouped(): array
    {
        $stmt = $this->db->query(
            'SELECT * FROM salad_ingredients WHERE is_active = 1 ORDER BY id ASC'
        );
        $rows = $stmt->fetchAll();

        $grouped = [
            'base'    => [],
            'protein' => [],
            'topping' => [],
            'sauce'   => [],
        ];

        foreach ($rows as $row) {
            $type = (string) ($row['group_type'] ?? '');
            if (isset($grouped[$type])) {
                $grouped[$type][] = $row;
            }
        }

        return $grouped;
    }

    public function getAll(?string $groupType = null, string $keyword = ''): array
    {
        $conditions = [];
        $params = [];

        if ($groupType !== null && in_array($groupType, self::GROUP_ORDER, true)) {
            $conditions[] = 'group_type = :group_type';
            $params[':group_type'] = $groupType;
        }

        $kw = trim($keyword);
        if ($kw !== '') {
            $conditions[] = '(name LIKE :kw OR ingredient_code LIKE :kw)';
            $params[':kw'] = '%' . $kw . '%';
        }

        $whereSql = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
        $sql = "SELECT * FROM salad_ingredients {$whereSql}
                ORDER BY FIELD(group_type, 'base', 'protein', 'topping', 'sauce'), id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM salad_ingredients WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    /** Lấy nhiều nguyên liệu theo danh sách ID (dùng tính giá thật phía máy chủ khi thêm vào giỏ) */
    public function findActiveByIds(array $ids): array
    {
        $cleanIds = array_values(array_unique(array_filter(
            array_map('intval', $ids),
            static fn (int $v): bool => $v > 0
        )));

        if ($cleanIds === []) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($cleanIds), '?'));
        $stmt = $this->db->prepare(
            "SELECT * FROM salad_ingredients WHERE is_active = 1 AND id IN ({$placeholders}) ORDER BY FIELD(group_type, 'base', 'protein', 'topping', 'sauce'), id ASC"
        );
        $stmt->execute($cleanIds);
        return $stmt->fetchAll();
    }

    public function generateNextCode(): string
    {
        $maxId = (int) $this->db->query('SELECT COALESCE(MAX(id), 0) FROM salad_ingredients')->fetchColumn();
        $next = $maxId + 1;
        do {
            $code = 'NL' . str_pad((string) $next, 2, '0', STR_PAD_LEFT);
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM salad_ingredients WHERE ingredient_code = :code');
            $stmt->execute([':code' => $code]);
            $exists = (int) $stmt->fetchColumn() > 0;
            $next++;
        } while ($exists);

        return $code;
    }

    public function create(array $data): int
    {
        $groupImages = [
            'base'    => 'assets/images/salad-builder/group-base.jpg',
            'protein' => 'assets/images/salad-builder/group-protein.jpg',
            'topping' => 'assets/images/salad-builder/group-topping.jpg',
            'sauce'   => 'assets/images/salad-builder/group-sauce.jpg',
        ];
        $group = (string) $data['group_type'];

        $sql = 'INSERT INTO salad_ingredients (
                    ingredient_code, name, group_type, amount, unit, price, kcal, image, is_active
                ) VALUES (
                    :ingredient_code, :name, :group_type, :amount, :unit, :price, :kcal, :image, :is_active
                )';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':ingredient_code' => $this->generateNextCode(),
            ':name'            => trim((string) $data['name']),
            ':group_type'      => $group,
            ':amount'          => (int) $data['amount'],
            ':unit'            => trim((string) ($data['unit'] ?? 'g')) ?: 'g',
            ':price'           => (int) $data['price'],
            ':kcal'            => (int) $data['kcal'],
            ':image'           => $data['image'] ?? ($groupImages[$group] ?? 'assets/images/salad-builder/group-base.jpg'),
            ':is_active'       => isset($data['is_active']) ? (int) $data['is_active'] : 1,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE salad_ingredients
                SET name = :name,
                    group_type = :group_type,
                    amount = :amount,
                    unit = :unit,
                    price = :price,
                    kcal = :kcal,
                    is_active = :is_active
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name'       => trim((string) $data['name']),
            ':group_type' => (string) $data['group_type'],
            ':amount'     => (int) $data['amount'],
            ':unit'       => trim((string) ($data['unit'] ?? 'g')) ?: 'g',
            ':price'      => (int) $data['price'],
            ':kcal'       => (int) $data['kcal'],
            ':is_active'  => isset($data['is_active']) ? (int) $data['is_active'] : 1,
            ':id'         => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM salad_ingredients WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}