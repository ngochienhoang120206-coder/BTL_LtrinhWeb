<?php

declare(strict_types=1);

/** R4 Post queries. Cac cot SEO co san trong posts; noi dung phu R4 nam o post_details. */
class PostModel
{
    public function __construct(private PDO $db)
    {
    }

    public function countPublished(array $filters = []): int
    {
        [$where, $params] = $this->publishedWhere($filters);
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM posts p LEFT JOIN post_details pd ON pd.post_id = p.id ' . $where
        );
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function getPublished(int $limit, int $offset, array $filters = []): array
    {
        [$where, $params] = $this->publishedWhere($filters);
        $sql = 'SELECT p.id, p.title, p.slug, p.meta_title, p.meta_description, p.meta_keywords,
                       p.is_published, p.created_at,
                       COALESCE(pd.category, \'Eat Clean\') AS category,
                       pd.excerpt, pd.cover_image,
                       COALESCE(pd.published_at, p.created_at) AS published_at,
                       (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id AND c.status = \'visible\') AS comment_count
                FROM posts p
                LEFT JOIN post_details pd ON pd.post_id = p.id ' . $where . '
                ORDER BY COALESCE(pd.published_at, p.created_at) DESC, p.id DESC
                LIMIT :limit OFFSET :offset';
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', max(1, min(50, $limit)), PDO::PARAM_INT);
        $stmt->bindValue(':offset', max(0, $offset), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getPublishedBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, COALESCE(pd.category, \'Eat Clean\') AS category, pd.excerpt, pd.cover_image,
                    COALESCE(pd.published_at, p.created_at) AS published_at,
                    pd.updated_at
             FROM posts p
             LEFT JOIN post_details pd ON pd.post_id = p.id
             WHERE p.slug = :slug AND p.is_published = 1 LIMIT 1'
        );
        $stmt->execute(['slug' => $slug]);
        $post = $stmt->fetch();
        return $post ?: null;
    }

    public function getRelated(int $postId, string $category, int $limit = 3): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.id, p.title, p.slug, COALESCE(pd.category, \'Eat Clean\') AS category,
                    pd.excerpt, pd.cover_image, COALESCE(pd.published_at, p.created_at) AS published_at
             FROM posts p
             LEFT JOIN post_details pd ON pd.post_id = p.id
             WHERE p.is_published = 1 AND p.id <> :id
               AND COALESCE(pd.category, \'Eat Clean\') = :category
             ORDER BY COALESCE(pd.published_at, p.created_at) DESC, p.id DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':id', $postId, PDO::PARAM_INT);
        $stmt->bindValue(':category', $category, PDO::PARAM_STR);
        $stmt->bindValue(':limit', max(1, min(6, $limit)), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCategories(): array
    {
        $stmt = $this->db->query(
            'SELECT DISTINCT COALESCE(pd.category, \'Eat Clean\') AS category
             FROM posts p LEFT JOIN post_details pd ON pd.post_id = p.id
             WHERE p.is_published = 1
             ORDER BY category ASC'
        );
        return array_map(static fn (array $row): string => (string) $row['category'], $stmt->fetchAll());
    }

    public function countAdmin(array $filters = []): int
    {
        [$where, $params] = $this->adminWhere($filters);
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM posts p LEFT JOIN post_details pd ON pd.post_id = p.id ' . $where
        );
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function getAdminList(int $limit, int $offset, array $filters = []): array
    {
        [$where, $params] = $this->adminWhere($filters);
        $sql = 'SELECT p.id, p.title, p.slug, p.is_published, p.created_at,
                       COALESCE(pd.category, \'Eat Clean\') AS category,
                       pd.cover_image, pd.updated_at,
                       COALESCE(pd.published_at, p.created_at) AS published_at,
                       (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) AS comment_count
                FROM posts p LEFT JOIN post_details pd ON pd.post_id = p.id ' . $where . '
                ORDER BY COALESCE(pd.updated_at, p.created_at) DESC, p.id DESC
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

    public function findAdminById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, COALESCE(pd.category, \'Eat Clean\') AS category,
                    pd.excerpt, pd.cover_image, pd.published_at, pd.updated_at
             FROM posts p LEFT JOIN post_details pd ON pd.post_id = p.id
             WHERE p.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $post = $stmt->fetch();
        return $post ?: null;
    }

    public function slugExists(string $slug, ?int $exceptId = null): bool
    {
        $sql = 'SELECT id FROM posts WHERE slug = :slug';
        $params = ['slug' => $slug];
        if ($exceptId !== null) {
            $sql .= ' AND id <> :except_id';
            $params['except_id'] = $exceptId;
        }
        $sql .= ' LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (bool) $stmt->fetchColumn();
    }

    public function create(array $data): int
    {
        $this->db->beginTransaction();
        try {
            $postStmt = $this->db->prepare(
                'INSERT INTO posts (title, slug, content, meta_title, meta_description, meta_keywords, is_published)
                 VALUES (:title, :slug, :content, :meta_title, :meta_description, :meta_keywords, :is_published)'
            );
            $postStmt->execute([
                'title' => $data['title'],
                'slug' => $data['slug'],
                'content' => $data['content'],
                'meta_title' => $data['meta_title'],
                'meta_description' => $data['meta_description'],
                'meta_keywords' => $data['meta_keywords'],
                'is_published' => $data['is_published'],
            ]);
            $postId = (int) $this->db->lastInsertId();

            $detailsStmt = $this->db->prepare(
                'INSERT INTO post_details (post_id, category, excerpt, cover_image, published_at)
                 VALUES (:post_id, :category, :excerpt, :cover_image, :published_at)'
            );
            $detailsStmt->execute([
                'post_id' => $postId,
                'category' => $data['category'],
                'excerpt' => $data['excerpt'],
                'cover_image' => $data['cover_image'],
                'published_at' => $data['published_at'],
            ]);
            $this->db->commit();
            return $postId;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function update(int $id, array $data): bool
    {
        $this->db->beginTransaction();
        try {
            $postStmt = $this->db->prepare(
                'UPDATE posts SET title = :title, slug = :slug, content = :content,
                    meta_title = :meta_title, meta_description = :meta_description,
                    meta_keywords = :meta_keywords, is_published = :is_published
                 WHERE id = :id'
            );
            $postStmt->execute([
                'id' => $id,
                'title' => $data['title'],
                'slug' => $data['slug'],
                'content' => $data['content'],
                'meta_title' => $data['meta_title'],
                'meta_description' => $data['meta_description'],
                'meta_keywords' => $data['meta_keywords'],
                'is_published' => $data['is_published'],
            ]);

            $detailsStmt = $this->db->prepare(
                'INSERT INTO post_details (post_id, category, excerpt, cover_image, published_at)
                 VALUES (:post_id, :category, :excerpt, :cover_image, :published_at)
                 ON DUPLICATE KEY UPDATE category = VALUES(category), excerpt = VALUES(excerpt),
                    cover_image = VALUES(cover_image), published_at = VALUES(published_at), updated_at = CURRENT_TIMESTAMP'
            );
            $detailsStmt->execute([
                'post_id' => $id,
                'category' => $data['category'],
                'excerpt' => $data['excerpt'],
                'cover_image' => $data['cover_image'],
                'published_at' => $data['published_at'],
            ]);
            $this->db->commit();
            return true;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM posts WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function getPublishedForSitemap(): array
    {
        $stmt = $this->db->query(
            'SELECT p.slug, COALESCE(pd.published_at, p.created_at) AS last_modified
             FROM posts p LEFT JOIN post_details pd ON pd.post_id = p.id
             WHERE p.is_published = 1
             ORDER BY COALESCE(pd.published_at, p.created_at) DESC'
        );
        return $stmt->fetchAll();
    }

    private function publishedWhere(array $filters): array
    {
        $conditions = ['p.is_published = 1'];
        $params = [];
        $keyword = trim((string) ($filters['keyword'] ?? ''));
        $category = trim((string) ($filters['category'] ?? ''));

        if ($keyword !== '') {
            $conditions[] = '(p.title LIKE :keyword_title OR pd.excerpt LIKE :keyword_excerpt OR p.content LIKE :keyword_content)';
            $like = '%' . $keyword . '%';
            $params['keyword_title'] = $like;
            $params['keyword_excerpt'] = $like;
            $params['keyword_content'] = $like;
        }
        if ($category !== '') {
            $conditions[] = 'COALESCE(pd.category, \'Eat Clean\') = :category';
            $params['category'] = $category;
        }

        return ['WHERE ' . implode(' AND ', $conditions), $params];
    }

    private function adminWhere(array $filters): array
    {
        $conditions = ['1 = 1'];
        $params = [];
        $keyword = trim((string) ($filters['keyword'] ?? ''));
        $status = (string) ($filters['status'] ?? '');

        if ($keyword !== '') {
            $conditions[] = '(p.title LIKE :keyword_title OR p.slug LIKE :keyword_slug OR pd.category LIKE :keyword_category)';
            $like = '%' . $keyword . '%';
            $params['keyword_title'] = $like;
            $params['keyword_slug'] = $like;
            $params['keyword_category'] = $like;
        }
        if ($status === 'published') {
            $conditions[] = 'p.is_published = 1';
        } elseif ($status === 'draft') {
            $conditions[] = 'p.is_published = 0';
        }

        return ['WHERE ' . implode(' AND ', $conditions), $params];
    }
}
