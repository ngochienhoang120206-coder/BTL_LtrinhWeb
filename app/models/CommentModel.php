<?php
declare(strict_types=1);

class CommentModel
{
    public const STATUS_META = [
        'pending' => ['label' => 'Chờ duyệt', 'cls' => 'admin-badge--warning'],
        'visible' => ['label' => 'Đang hiển thị', 'cls' => 'admin-badge--success'],
        'hidden'  => ['label' => 'Đã ẩn', 'cls' => 'admin-badge--danger'],
    ];

    private PDO $db;
    /** @var array<int, string>|null */
    private static ?array $tableColumns = null;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /** Lấy danh sách bình luận đã duyệt của 1 bài viết */
    public function getApprovedByPost(int $postId): array
    {
        $sql = 'SELECT cm.*, u.avatar AS user_avatar
                FROM comments cm
                LEFT JOIN users u ON u.id = cm.user_id
                WHERE cm.post_id = :post_id AND cm.status = "visible"
                ORDER BY cm.created_at DESC, cm.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':post_id' => $postId]);
        return $stmt->fetchAll();
    }

    public function createPostComment(int $postId, int $userId, string $authorName, string $content): int
    {
        return $this->insertComment([
            'target_type' => 'post',
            'type'        => 'post',
            'post_id'     => $postId,
            'product_id'  => null,
            'user_id'     => $userId,
            'author_name' => $authorName,
            'rating'      => null,
            'content'     => trim($content),
            'status'      => 'pending',
        ]);
    }

    public function createProductReview(int $productId, int $userId, string $authorName, int $rating, string $content): int
    {
        $safeRating = max(1, min(5, $rating));
        return $this->insertComment([
            'target_type' => 'product',
            'type'        => 'product',
            'post_id'     => null,
            'product_id'  => $productId,
            'user_id'     => $userId,
            'author_name' => $authorName,
            'rating'      => $safeRating,
            'content'     => trim($content),
            'status'      => 'pending',
        ]);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM comments WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    /** Lọc & phân trang Bình luận / Đánh giá cho trang Admin Kiểm duyệt (Bước 17) */
    public function paginateAdmin(array $filters, int $limit, int $offset): array
    {
        $conditions = [];
        $params = [];

        $keyword = trim((string) ($filters['keyword'] ?? ''));
        if ($keyword !== '') {
            $conditions[] = '(cm.author_name LIKE :kw OR cm.content LIKE :kw OR p.title LIKE :kw OR pr.name LIKE :kw)';
            $params[':kw'] = '%' . $keyword . '%';
        }

        $type = trim((string) ($filters['type'] ?? ''));
        if ($type === 'post') {
            $conditions[] = 'cm.post_id IS NOT NULL';
        } elseif ($type === 'product') {
            $conditions[] = 'cm.product_id IS NOT NULL';
        }

        $status = trim((string) ($filters['status'] ?? ''));
        if (isset(self::STATUS_META[$status])) {
            $conditions[] = 'cm.status = :status';
            $params[':status'] = $status;
        }

        $whereSql = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $countSql = "SELECT COUNT(*)
                     FROM comments cm
                     LEFT JOIN posts p ON p.id = cm.post_id
                     LEFT JOIN products pr ON pr.id = cm.product_id
                     {$whereSql}";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT cm.*,
                       u.email AS user_email,
                       u.avatar AS user_avatar,
                       p.title AS post_title,
                       p.slug AS post_slug,
                       pr.name AS product_name,
                       pr.slug AS product_slug
                FROM comments cm
                LEFT JOIN users u ON u.id = cm.user_id
                LEFT JOIN posts p ON p.id = cm.post_id
                LEFT JOIN products pr ON pr.id = cm.product_id
                {$whereSql}
                ORDER BY CASE WHEN cm.status = 'pending' THEN 0 ELSE 1 END, cm.created_at DESC, cm.id DESC
                LIMIT :limit OFFSET :offset";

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

    public function countSummary(): array
    {
        $row = $this->db->query(
            'SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) AS pending_count,
                SUM(CASE WHEN status = "visible" THEN 1 ELSE 0 END) AS visible_count,
                SUM(CASE WHEN status = "hidden" THEN 1 ELSE 0 END) AS hidden_count
             FROM comments'
        )->fetch() ?: [];

        return [
            'total'   => (int) ($row['total'] ?? 0),
            'pending' => (int) ($row['pending_count'] ?? 0),
            'visible' => (int) ($row['visible_count'] ?? 0),
            'hidden'  => (int) ($row['hidden_count'] ?? 0),
        ];
    }

    public function updateStatus(int $id, string $status): bool
    {
        if (!isset(self::STATUS_META[$status])) {
            return false;
        }
        $stmt = $this->db->prepare('UPDATE comments SET status = :status WHERE id = :id');
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM comments WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    private function insertComment(array $data): int
    {
        $cols = $this->getColumns();
        if (in_array('comment_code', $cols, true)) {
            $data['comment_code'] = $this->generateNextCode();
        }

        $fields = [];
        $placeholders = [];
        $params = [];
        foreach ($data as $col => $val) {
            if (in_array($col, $cols, true)) {
                $fields[] = $col;
                $placeholders[] = ':' . $col;
                $params[':' . $col] = $val;
            }
        }

        $sql = 'INSERT INTO comments (' . implode(', ', $fields) . ') VALUES (' . implode(', ', $placeholders) . ')';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $this->db->lastInsertId();
    }

    private function generateNextCode(): string
    {
        $maxId = (int) $this->db->query('SELECT COALESCE(MAX(id), 0) FROM comments')->fetchColumn();
        $next = $maxId + 1;
        do {
            $code = 'BL' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM comments WHERE comment_code = :code');
            $stmt->execute([':code' => $code]);
            $exists = (int) $stmt->fetchColumn() > 0;
            $next++;
        } while ($exists);

        return $code;
    }

    /** @return array<int, string> */
    private function getColumns(): array
    {
        if (self::$tableColumns === null) {
            $rows = $this->db->query('SHOW COLUMNS FROM comments')->fetchAll();
            self::$tableColumns = array_map(
                static fn (array $r): string => (string) $r['Field'],
                $rows
            );
        }
        return self::$tableColumns;
    }
}