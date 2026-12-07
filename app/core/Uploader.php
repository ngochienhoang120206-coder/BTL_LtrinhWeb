<?php
declare(strict_types=1);

class Uploader
{
    private const MIME_TO_EXT = [
        'image/jpeg'    => 'jpg',
        'image/png'     => 'png',
        'image/webp'    => 'webp',
        'image/svg+xml' => 'svg',
    ];

    /**
     * Tải ảnh lên thư mục public/uploads/{subFolder}/
     *
     * @param array  $file       Phần tử từ $_FILES['...']
     * @param string $subFolder  Thư mục con (vd: 'avatars', 'products', 'news', 'banners', 'about')
     * @param int    $maxBytes   Giới hạn dung lượng (mặc định 5 MB)
     * @param bool   $allowSvg   Chỉ bật true cho upload Logo công ty
     * @return array{ok: bool, path?: string, error?: string}
     */
    public static function uploadImage(
        array $file,
        string $subFolder = 'general',
        int $maxBytes = 5242880,
        bool $allowSvg = false
    ): array {
        if (!isset($file['error']) || (int) $file['error'] === UPLOAD_ERR_NO_FILE) {
            return ['ok' => false, 'error' => 'Chưa chọn tệp ảnh để tải lên.'];
        }

        if ((int) $file['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Quá trình tải ảnh lên bị gián đoạn (mã lỗi ' . (int) $file['error'] . ').'];
        }

        $tmpName = (string) ($file['tmp_name'] ?? '');
        if ($tmpName === '' || !is_uploaded_file($tmpName)) {
            return ['ok' => false, 'error' => 'Tệp tải lên không hợp lệ.'];
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > $maxBytes) {
            $maxMb = round($maxBytes / 1048576, 2);
            return ['ok' => false, 'error' => "Dung lượng ảnh vượt quá giới hạn tối đa {$maxMb} MB."];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($tmpName);

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        if ($allowSvg) {
            $allowedMimes[] = 'image/svg+xml';
        }

        if (!in_array($mime, $allowedMimes, true) || !isset(self::MIME_TO_EXT[$mime])) {
            $labels = $allowSvg ? 'JPG, PNG, WEBP, SVG' : 'JPG, PNG, WEBP';
            return ['ok' => false, 'error' => "Định dạng tệp không hợp lệ. Chỉ chấp nhận {$labels}."];
        }

        // Kiểm tra bổ sung cho ảnh raster (chống giả mạo header ảnh)
        if ($mime !== 'image/svg+xml' && @getimagesize($tmpName) === false) {
            return ['ok' => false, 'error' => 'Tệp tải lên không phải là hình ảnh hợp lệ.'];
        }

        $safeFolder = preg_replace('/[^a-z0-9_-]/i', '', $subFolder) ?: 'general';
        $targetDir = UPLOAD_PATH . '/' . $safeFolder;
        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            return ['ok' => false, 'error' => 'Không thể tạo thư mục lưu trữ ảnh trên máy chủ.'];
        }

        self::ensureUploadProtection();

        $ext = self::MIME_TO_EXT[$mime];
        $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $destination = $targetDir . '/' . $filename;

        if (!move_uploaded_file($tmpName, $destination)) {
            return ['ok' => false, 'error' => 'Không thể lưu tệp ảnh lên máy chủ.'];
        }

        return [
            'ok'   => true,
            'path' => 'uploads/' . $safeFolder . '/' . $filename,
        ];
    }

    /** Xóa ảnh cũ (chỉ cho phép xóa tệp nằm trong public/uploads/) */
    public static function delete(?string $relativePath): void
    {
        if ($relativePath === null || !str_starts_with($relativePath, 'uploads/')) {
            return;
        }
        $fullPath = realpath(PUBLIC_PATH . '/' . $relativePath);
        $uploadsRoot = realpath(UPLOAD_PATH);
        if ($fullPath !== false && $uploadsRoot !== false && str_starts_with($fullPath, $uploadsRoot) && is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    /** Ghi .htaccess chặn thực thi PHP bên trong public/uploads/ */
    private static function ensureUploadProtection(): void
    {
        if (!is_dir(UPLOAD_PATH)) {
            @mkdir(UPLOAD_PATH, 0755, true);
        }
        $htaccess = UPLOAD_PATH . '/.htaccess';
        if (!is_file($htaccess)) {
            $rules = "<FilesMatch \"\\.(php|phtml|phar|php5|php7|php8)$\">\n"
                . "    Require all denied\n"
                . "</FilesMatch>\n"
                . "Options -Indexes\n";
            @file_put_contents($htaccess, $rules);
        }
    }
}