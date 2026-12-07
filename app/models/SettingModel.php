<?php
declare(strict_types=1);

class SettingModel
{
    private static ?array $cachedSettings = null;
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /** Lấy cấu hình thương hiệu chung (bảng settings, id = 1) */
    public static function getSettings(): array
    {
        if (self::$cachedSettings !== null) {
            return self::$cachedSettings;
        }

        $defaults = [
            'id'            => 1,
            'company_name'  => 'Công ty TNHH Verde Sana',
            'slogan'        => 'Tươi xanh mỗi ngày – Trọn vị lành mạnh',
            'short_intro'   => 'Verde Sana mang đến các lựa chọn Salad và thức uống từ nguyên liệu tươi, với thực đơn đa dạng và khả năng tùy chọn thành phần để phù hợp sở thích của mỗi khách hàng.',
            'logo'          => 'assets/images/brand/logo-verdesana.png',
            'phone'         => '028 3868 9999',
            'email'         => 'lienhe@verdesana.vn',
            'address'       => '268 Lý Thường Kiệt, Quận 10, TP. Hồ Chí Minh',
            'opening_hours' => '08:00 – 20:00 (Thứ Hai – Chủ Nhật)',
        ];

        try {
            $stmt = Database::getInstance()->query('SELECT * FROM settings WHERE id = 1 LIMIT 1');
            $row = $stmt->fetch();
            self::$cachedSettings = is_array($row) ? array_merge($defaults, $row) : $defaults;
        } catch (Throwable $e) {
            self::$cachedSettings = $defaults;
        }

        return self::$cachedSettings;
    }

    public function updateSettings(array $data): bool
    {
        $sql = 'UPDATE settings
                SET company_name = :company_name,
                    slogan = :slogan,
                    short_intro = :short_intro,
                    logo = :logo,
                    phone = :phone,
                    email = :email,
                    address = :address,
                    opening_hours = :opening_hours
                WHERE id = 1';

        $stmt = $this->db->prepare($sql);
        $ok = $stmt->execute([
            ':company_name'  => $data['company_name'],
            ':slogan'        => $data['slogan'],
            ':short_intro'   => $data['short_intro'],
            ':logo'          => $data['logo'],
            ':phone'         => $data['phone'],
            ':email'         => $data['email'],
            ':address'       => $data['address'],
            ':opening_hours' => $data['opening_hours'],
        ]);

        self::$cachedSettings = null;
        return $ok;
    }

    /** Lấy danh sách Banner đang hiển thị cho Trang chủ */
    public function getActiveBanners(): array
    {
        $stmt = $this->db->query(
            'SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
        );
        return $stmt->fetchAll();
    }

    /** Lấy toàn bộ Banner cho trang Admin */
    public function getAllBanners(): array
    {
        $stmt = $this->db->query(
            'SELECT * FROM banners ORDER BY sort_order ASC, id ASC'
        );
        return $stmt->fetchAll();
    }

    public function findBanner(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM banners WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    public function createBanner(array $data): int
    {
        $sql = 'INSERT INTO banners (title, description, cta_label, cta_url, image, sort_order, is_active)
                VALUES (:title, :description, :cta_label, :cta_url, :image, :sort_order, :is_active)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':title'       => $data['title'],
            ':description' => $data['description'],
            ':cta_label'   => $data['cta_label'],
            ':cta_url'     => $data['cta_url'],
            ':image'       => $data['image'],
            ':sort_order'  => (int) ($data['sort_order'] ?? 1),
            ':is_active'   => (int) ($data['is_active'] ?? 1),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateBanner(int $id, array $data): bool
    {
        $sql = 'UPDATE banners
                SET title = :title,
                    description = :description,
                    cta_label = :cta_label,
                    cta_url = :cta_url,
                    image = :image,
                    sort_order = :sort_order,
                    is_active = :is_active
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':title'       => $data['title'],
            ':description' => $data['description'],
            ':cta_label'   => $data['cta_label'],
            ':cta_url'     => $data['cta_url'],
            ':image'       => $data['image'],
            ':sort_order'  => (int) ($data['sort_order'] ?? 1),
            ':is_active'   => (int) ($data['is_active'] ?? 1),
            ':id'          => $id,
        ]);
    }

    public function deleteBanner(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM banners WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}