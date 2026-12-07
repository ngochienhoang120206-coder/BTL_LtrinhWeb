<?php
declare(strict_types=1);

class AboutModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getContent(): array
    {
        $defaults = [
            'id'             => 1,
            'title'          => 'Câu chuyện Verde Sana',
            'content'        => '<p>Verde Sana mang đến các lựa chọn Salad và thức uống từ nguyên liệu tươi sạch mỗi ngày.</p>',
            'image'          => 'assets/images/about/about-01-nong-trai.jpg',
            'gallery_images' => [
                'assets/images/about/about-01-nong-trai.jpg',
                'assets/images/about/about-02-nguyen-lieu.jpg',
                'assets/images/about/about-03-che-bien.jpg',
                'assets/images/about/about-04-doi-ngu.jpg',
            ],
            'updated_at'     => null,
        ];

        $stmt = $this->db->query('SELECT * FROM about_content WHERE id = 1 LIMIT 1');
        $row = $stmt->fetch();
        if (!is_array($row)) {
            return $defaults;
        }

        $gallery = $defaults['gallery_images'];
        if (!empty($row['gallery_images'])) {
            $decoded = json_decode((string) $row['gallery_images'], true);
            if (is_array($decoded) && $decoded !== []) {
                $gallery = array_values(array_filter(
                    $decoded,
                    static fn ($item): bool => is_string($item) && trim($item) !== ''
                ));
            }
        }

        return [
            'id'             => (int) $row['id'],
            'title'          => (string) ($row['title'] ?: $defaults['title']),
            'content'        => (string) ($row['content'] ?: $defaults['content']),
            'image'          => (string) ($row['image'] ?: $defaults['image']),
            'gallery_images' => $gallery,
            'updated_at'     => $row['updated_at'] ?? null,
        ];
    }

    public function updateContent(array $data): bool
    {
        $galleryJson = json_encode(
            array_values($data['gallery_images'] ?? []),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        $sql = 'INSERT INTO about_content (id, title, content, image, gallery_images)
                VALUES (1, :title, :content, :image, :gallery_images)
                ON DUPLICATE KEY UPDATE
                    title = VALUES(title),
                    content = VALUES(content),
                    image = VALUES(image),
                    gallery_images = VALUES(gallery_images)';

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':title'          => trim((string) $data['title']),
            ':content'        => (string) $data['content'],
            ':image'          => (string) $data['image'],
            ':gallery_images' => $galleryJson,
        ]);
    }
}