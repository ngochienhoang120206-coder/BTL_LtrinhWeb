<?php

declare(strict_types=1);

class CommentModel
{
    public function __construct(private PDO $db)
    {
    }

    public function getVisibleForPost(int $postId): array
    {
        $stmt = $this->db->prepare(
            'SELECT c.id, c.rating, c.content, c.created_at,
                    COALESCE(u.name, \'Thành viên Verde Sana\') AS author_name, u.avatar
             FROM comments c
             LEFT JOIN users u ON u.id = c.user_id
             WHERE c.post_id = :post_id AND c.status = \'visible\'
             ORDER BY c.created_at DESC, c.id DESC'
        );
        $stmt->execute(['post_id' => $postId]);
        return $stmt->fetchAll();
    }

    public function getVisibleForProduct(int $productId): array
    {
        $stmt = $this->db->prepare(
            'SELECT c.id, c.rating, c.content, c.created_at,
                    COALESCE(u.name, \'Thành viên Verde Sana\') AS author_name, u.avatar
             FROM comments c
             LEFT JOIN users u ON u.id = c.user_id
             WHERE c.product_id = :product_id AND c.status = \'visible\'
             ORDER BY c.created_at DESC, c.id DESC'
        );
        $stmt->execute(['product_id' => $productId]);
        return $stmt->fetchAll();
    }

    public function createForPost(int $userId, int $postId, string $content): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO comments (user_id, post_id, content, status)
             SELECT :insert_user_id, p.id, :content, \'pending\'
             FROM posts p
             INNER JOIN users u ON u.id = :check_user_id AND u.role = \'member\' AND u.is_locked = 0
             WHERE p.id = :post_id AND p.is_published = 1'
        );
        $stmt->execute([
            'insert_user_id' => $userId,
            'check_user_id' => $userId,
            'content' => $content,
            'post_id' => $postId,
        ]);
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException('Bài viết không còn khả dụng để bình luận.');
        }
        return (int) $this->db->lastInsertId();
    }

    public function createForProductBySlug(int $userId, string $productSlug, int $rating, string $content): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO comments (user_id, product_id, rating, content, status)
             SELECT :insert_user_id, p.id, :rating, :content, \'pending\'
             FROM products p
             INNER JOIN users u ON u.id = :check_user_id AND u.role = \'member\' AND u.is_locked = 0
             WHERE p.slug = :slug AND p.is_active = 1'
        );
        $stmt->execute([
            'insert_user_id' => $userId,
            'check_user_id' => $userId,
            'rating' => $rating,
            'content' => $content,
            'slug' => $productSlug,
        ]);
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException('Sản phẩm không còn khả dụng để đánh giá.');
        }
        return (int) $this->db->lastInsertId();
    }

    public function countAdmin(array $filters = []): int
    {
        [$where, $params] = $this->adminWhere($filters);
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM comments c
             LEFT JOIN users u ON u.id = c.user_id
             LEFT JOIN posts p ON p.id = c.post_id
             LEFT JOIN products pr ON pr.id = c.product_id ' . $where
        );
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function getAdminList(int $limit, int $offset, array $filters = []): array
    {
        [$where, $params] = $this->adminWhere($filters);
        $sql = 'SELECT c.id, c.rating, c.content, c.status, c.created_at,
                       u.name AS author_name, u.email AS author_email,
                       CASE WHEN c.post_id IS NOT NULL THEN \'Bài viết\' ELSE \'Sản phẩm\' END AS target_type,
                       COALESCE(p.title, pr.name) AS target_title,
                       COALESCE(p.slug, pr.slug) AS target_slug,
                       c.post_id, c.product_id
                FROM comments c
                LEFT JOIN users u ON u.id = c.user_id
                LEFT JOIN posts p ON p.id = c.post_id
                LEFT JOIN products pr ON pr.id = c.product_id ' . $where . '
                ORDER BY FIELD(c.status, \'pending\', \'visible\', \'hidden\'), c.created_at DESC, c.id DESC
                LIMIT :limit OFFSET :offset';
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', max(1, min(100, $limit)), PDO::PARAM_INT);
        $stmt->bindValue(':offset', max(0, $offset), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function updateStatus(int $commentId, string $status): bool
    {
        if (!in_array($status, ['pending', 'visible', 'hidden'], true)) {
            throw new InvalidArgumentException('Trạng thái bình luận không hợp lệ.');
        }
        $stmt = $this->db->prepare('UPDATE comments SET status = :status WHERE id = :id');
        return $stmt->execute(['status' => $status, 'id' => $commentId]);
    }

    public function delete(int $commentId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM comments WHERE id = :id');
        return $stmt->execute(['id' => $commentId]);
    }

    private function adminWhere(array $filters): array
    {
        $conditions = ['1 = 1'];
        $params = [];
        $status = (string) ($filters['status'] ?? '');
        $type = (string) ($filters['type'] ?? '');
        $keyword = trim((string) ($filters['keyword'] ?? ''));

        if (in_array($status, ['pending', 'visible', 'hidden'], true)) {
            $conditions[] = 'c.status = :status';
            $params['status'] = $status;
        }
        if ($type === 'post') {
            $conditions[] = 'c.post_id IS NOT NULL';
        } elseif ($type === 'product') {
            $conditions[] = 'c.product_id IS NOT NULL';
        }
        if ($keyword !== '') {
            $conditions[] = '(c.content LIKE :keyword_content OR u.name LIKE :keyword_author OR p.title LIKE :keyword_post OR pr.name LIKE :keyword_product)';
            $like = '%' . $keyword . '%';
            $params['keyword_content'] = $like;
            $params['keyword_author'] = $like;
            $params['keyword_post'] = $like;
            $params['keyword_product'] = $like;
        }

        return ['WHERE ' . implode(' AND ', $conditions), $params];
    }
}
