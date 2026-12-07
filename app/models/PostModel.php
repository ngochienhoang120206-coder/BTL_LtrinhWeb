<?php
declare(strict_types=1);

class PostModel
{
    private PDO $db;
    /** @var array<int, string>|null */
    private static ?array $tableColumns = null;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /** Lấy danh sách chuyên mục hiện có (tự gộp với 3 chuyên mục mặc định) */
    public function getCategories(): array
    {
        $defaults = ['Eat Clean', 'Công thức Detox', 'Tin khuyến mãi'];
        $rows = $this->db->query(
            'SELECT DISTINCT category FROM posts WHERE category IS NOT NULL AND category != "" ORDER BY category ASC'
        )->fetchAll();

        $categories = $defaults;
        foreach ($rows as $row) {
            $cat = trim((string) ($row['category'] ?? ''));
            if ($cat !== '' && !in_array($cat, $categories, true)) {
                $categories[] = $cat;
            }
        }

        return $categories;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM posts WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return is_array($row) ? $this->hydrate($row) : null;
    }

    public function findBySlug(string $slug, bool $onlyPublished = true): ?array
    {
        $pubSql = $onlyPublished ? ' AND is_published = 1' : '';
        $stmt = $this->db->prepare("SELECT * FROM posts WHERE slug = :slug{$pubSql} LIMIT 1");
        $stmt->execute([':slug' => trim($slug)]);
        $row = $stmt->fetch();
        return is_array($row) ? $this->hydrate($row) : null;
    }

    public function getFeaturedPublished(): ?array
    {
        $stmt = $this->db->query(
            'SELECT * FROM posts WHERE is_published = 1 ORDER BY is_featured DESC, created_at DESC, id DESC LIMIT 1'
        );
        $row = $stmt->fetch();
        return is_array($row) ? $this->hydrate($row) : null;
    }

    public function getRelated(int $excludeId, string $category, int $limit = 3): array
    {
        $sql = 'SELECT * FROM posts
                WHERE is_published = 1 AND id != :exclude_id
                ORDER BY CASE WHEN category = :category THEN 0 ELSE 1 END, created_at DESC, id DESC
                LIMIT :limit';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':exclude_id', $excludeId, PDO::PARAM_INT);
        $stmt->bindValue(':category', $category);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function paginate(array $filters, int $limit, int $offset, bool $onlyPublished = true): array
    {
        $conditions = [];
        $params = [];

        if ($onlyPublished) {
            $conditions[] = 'is_published = 1';
        } else {
            $status = (string) ($filters['status'] ?? '');
            if ($status === '1' || $status === 'published') {
                $conditions[] = 'is_published = 1';
            } elseif ($status === '0' || $status === 'draft') {
                $conditions[] = 'is_published = 0';
            }
        }

        $keyword = trim((string) ($filters['keyword'] ?? ''));
        if ($keyword !== '') {
            $conditions[] = '(title LIKE :kw OR post_code LIKE :kw OR summary LIKE :kw OR meta_keywords LIKE :kw)';
            $params[':kw'] = '%' . $keyword . '%';
        }

        $category = trim((string) ($filters['category'] ?? ''));
        if ($category !== '') {
            $conditions[] = 'category = :category';
            $params[':category'] = $category;
        }

        $whereSql = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM posts {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $orderBy = $onlyPublished ? 'is_featured DESC, created_at DESC, id DESC' : 'id DESC';
        $sql = "SELECT * FROM posts {$whereSql} ORDER BY {$orderBy} LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => array_map([$this, 'hydrate'], $stmt->fetchAll()),
            'total' => $total,
        ];
    }

    public function slugExists(string $slug, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM posts WHERE slug = :slug AND id != :id');
            $stmt->execute([':slug' => $slug, ':id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM posts WHERE slug = :slug');
            $stmt->execute([':slug' => $slug]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }

    public function generateUniqueSlug(string $title, ?string $preferredSlug = null, ?int $excludeId = null): string
    {
        $base = slugify($preferredSlug !== null && trim($preferredSlug) !== '' ? $preferredSlug : $title);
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
        $maxId = (int) $this->db->query('SELECT COALESCE(MAX(id), 0) FROM posts')->fetchColumn();
        $next = $maxId + 1;
        do {
            $code = 'BV' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM posts WHERE post_code = :code');
            $stmt->execute([':code' => $code]);
            $exists = (int) $stmt->fetchColumn() > 0;
            $next++;
        } while ($exists);

        return $code;
    }

    public function create(array $data): int
    {
        $cols = $this->getColumns();
        $payload = [
            'post_code'        => $this->generateNextCode(),
            'title'            => trim((string) $data['title']),
            'slug'             => (string) $data['slug'],
            'category'         => trim((string) $data['category']),
            'summary'          => trim((string) ($data['summary'] ?? '')),
            'content'          => (string) $data['content'],
            'cover_image'      => (string) $data['cover_image'],
            'author_name'      => trim((string) ($data['author_name'] ?? 'Verde Sana')),
            'author_id'        => !empty($data['author_id']) ? (int) $data['author_id'] : null,
            'meta_title'       => trim((string) ($data['meta_title'] ?? '')) ?: null,
            'meta_description' => trim((string) ($data['meta_description'] ?? '')) ?: null,
            'meta_keywords'    => trim((string) ($data['meta_keywords'] ?? '')) ?: null,
            'is_featured'      => !empty($data['is_featured']) ? 1 : 0,
            'is_published'     => isset($data['is_published']) ? (int) $data['is_published'] : 1,
        ];

        $fields = [];
        $placeholders = [];
        $params = [];
        foreach ($payload as $col => $val) {
            if (in_array($col, $cols, true)) {
                $fields[] = $col;
                $placeholders[] = ':' . $col;
                $params[':' . $col] = $val;
            }
        }

        $sql = 'INSERT INTO posts (' . implode(', ', $fields) . ') VALUES (' . implode(', ', $placeholders) . ')';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $cols = $this->getColumns();
        $payload = [
            'title'            => trim((string) $data['title']),
            'slug'             => (string) $data['slug'],
            'category'         => trim((string) $data['category']),
            'summary'          => trim((string) ($data['summary'] ?? '')),
            'content'          => (string) $data['content'],
            'cover_image'      => (string) $data['cover_image'],
            'author_name'      => trim((string) ($data['author_name'] ?? 'Verde Sana')),
            'meta_title'       => trim((string) ($data['meta_title'] ?? '')) ?: null,
            'meta_description' => trim((string) ($data['meta_description'] ?? '')) ?: null,
            'meta_keywords'    => trim((string) ($data['meta_keywords'] ?? '')) ?: null,
            'is_featured'      => !empty($data['is_featured']) ? 1 : 0,
            'is_published'     => isset($data['is_published']) ? (int) $data['is_published'] : 1,
        ];

        $sets = [];
        $params = [':id' => $id];
        foreach ($payload as $col => $val) {
            if (in_array($col, $cols, true)) {
                $sets[] = "{$col} = :{$col}";
                $params[':' . $col] = $val;
            }
        }

        $sql = 'UPDATE posts SET ' . implode(', ', $sets) . ' WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM posts WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /** @return array<int, string> */
    private function getColumns(): array
    {
        if (self::$tableColumns === null) {
            $rows = $this->db->query('SHOW COLUMNS FROM posts')->fetchAll();
            self::$tableColumns = array_map(
                static fn (array $r): string => (string) $r['Field'],
                $rows
            );
        }
        return self::$tableColumns;
    }

    private function hydrate(array $row): array
    {
        $row['author_display'] = trim((string) ($row['author_name'] ?? '')) ?: 'Verde Sana';
        $row['keywords_list'] = !empty($row['meta_keywords'])
            ? array_values(array_filter(array_map('trim', explode(',', (string) $row['meta_keywords']))))
            : ['Verde Sana', (string) ($row['category'] ?? 'Dinh dưỡng'), 'Nguyên liệu tươi'];
        return $row;
    }
}