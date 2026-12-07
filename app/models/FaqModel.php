<?php
declare(strict_types=1);

class FaqModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /** Lấy toàn bộ câu hỏi đang hiển thị, gom nhóm theo danh mục cho trang Client */
    public function getActiveGrouped(): array
    {
        $stmt = $this->db->query(
            'SELECT * FROM faqs WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
        );
        $rows = $stmt->fetchAll();

        $groups = [];
        foreach ($rows as $row) {
            $cat = trim((string) ($row['category'] ?? 'Câu hỏi chung'));
            if (!isset($groups[$cat])) {
                $groups[$cat] = [
                    'name'  => $cat,
                    'slug'  => slugify($cat),
                    'items' => [],
                ];
            }
            $groups[$cat]['items'][] = $row;
        }

        return array_values($groups);
    }

    public function getCategories(): array
    {
        $stmt = $this->db->query(
            'SELECT DISTINCT category FROM faqs WHERE category != "" ORDER BY category ASC'
        );
        return array_map(
            static fn (array $r): string => (string) $r['category'],
            $stmt->fetchAll()
        );
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM faqs WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    public function generateNextCode(): string
    {
        $maxId = (int) $this->db->query('SELECT COALESCE(MAX(id), 0) FROM faqs')->fetchColumn();
        $next = $maxId + 1;
        do {
            $code = 'FAQ' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM faqs WHERE faq_code = :code');
            $stmt->execute([':code' => $code]);
            $exists = (int) $stmt->fetchColumn() > 0;
            $next++;
        } while ($exists);

        return $code;
    }

    public function paginate(array $filters, int $limit, int $offset): array
    {
        $conditions = [];
        $params = [];

        $keyword = trim((string) ($filters['keyword'] ?? ''));
        if ($keyword !== '') {
            $conditions[] = '(faq_code LIKE :kw OR question LIKE :kw OR answer LIKE :kw OR category LIKE :kw)';
            $params[':kw'] = '%' . $keyword . '%';
        }

        $category = trim((string) ($filters['category'] ?? ''));
        if ($category !== '') {
            $conditions[] = 'category = :category';
            $params[':category'] = $category;
        }

        $status = (string) ($filters['status'] ?? '');
        if ($status === '1' || $status === 'active') {
            $conditions[] = 'is_active = 1';
        } elseif ($status === '0' || $status === 'hidden') {
            $conditions[] = 'is_active = 0';
        }

        $whereSql = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM faqs {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT * FROM faqs {$whereSql} ORDER BY sort_order ASC, id DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'total' => $total,
        ];
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO faqs (faq_code, category, question, answer, sort_order, is_active)
                VALUES (:faq_code, :category, :question, :answer, :sort_order, :is_active)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':faq_code'   => $this->generateNextCode(),
            ':category'   => trim((string) $data['category']),
            ':question'   => trim((string) $data['question']),
            ':answer'     => trim((string) $data['answer']),
            ':sort_order' => (int) ($data['sort_order'] ?? 1),
            ':is_active'  => (int) ($data['is_active'] ?? 1),
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE faqs
                SET category = :category,
                    question = :question,
                    answer = :answer,
                    sort_order = :sort_order,
                    is_active = :is_active
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':category'   => trim((string) $data['category']),
            ':question'   => trim((string) $data['question']),
            ':answer'     => trim((string) $data['answer']),
            ':sort_order' => (int) ($data['sort_order'] ?? 1),
            ':is_active'  => (int) ($data['is_active'] ?? 1),
            ':id'         => $id,
        ]);
    }

    public function toggleActive(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE faqs SET is_active = IF(is_active = 1, 0, 1) WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM faqs WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}