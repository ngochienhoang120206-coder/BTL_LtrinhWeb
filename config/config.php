<?php
declare(strict_types=1);

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}
if (!defined('APP_PATH')) {
    define('APP_PATH', ROOT_PATH . '/app');
}
if (!defined('VIEW_PATH')) {
    define('VIEW_PATH', APP_PATH . '/views');
}
if (!defined('PUBLIC_PATH')) {
    define('PUBLIC_PATH', ROOT_PATH . '/public');
}
if (!defined('UPLOAD_PATH')) {
    define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');
}

// Nạp biến môi trường từ tệp .env (không ghi đè biến đã cấu hình sẵn trên Docker)
$envFile = ROOT_PATH . '/.env';
if (is_file($envFile) && is_readable($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines !== false) {
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
                continue;
            }
            [$key, $value] = explode('=', $trimmed, 2);
            $key = trim($key);
            $value = trim($value, " \t\n\r\0\x0B\"'");
            if ($key !== '' && getenv($key) === false) {
                putenv("{$key}={$value}");
                $_ENV[$key] = $value;
            }
        }
    }
}

if (!function_exists('env')) {
    function env(string $key, ?string $default = null): ?string
    {
        $val = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($val === false || $val === null || $val === '') {
            return $default;
        }
        return (string) $val;
    }
}

date_default_timezone_set(env('APP_TIMEZONE', 'Asia/Ho_Chi_Minh') ?? 'Asia/Ho_Chi_Minh');

if (!defined('APP_ENV')) {
    define('APP_ENV', env('APP_ENV', 'development'));
}
if (!defined('BASE_URL')) {
    define('BASE_URL', rtrim(env('BASE_URL', 'http://localhost:8080') ?? 'http://localhost:8080', '/'));
}
if (!defined('PER_PAGE')) {
    define('PER_PAGE', 6);
}
if (!defined('ADMIN_PER_PAGE')) {
    define('ADMIN_PER_PAGE', 8);
}
if (!defined('FREE_SHIPPING_THRESHOLD')) {
    define('FREE_SHIPPING_THRESHOLD', 250000);
}
if (!defined('SHIPPING_FEE')) {
    define('SHIPPING_FEE', 25000);
}

// --- Hàm tiện ích toàn cục ---

/** Chống XSS khi xuất dữ liệu ra HTML */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Tạo URL đầy đủ theo BASE_URL */
function url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    return $clean === '' ? BASE_URL . '/' : BASE_URL . '/' . $clean;
}

/** Tạo URL cho tài nguyên tĩnh trong public/ */
function asset(string $path): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/** Định dạng tiền tệ Việt Nam */
function format_vnd(int|float|string $amount): string
{
    return number_format((float) $amount, 0, ',', '.') . '₫';
}

/** Tạo đường dẫn SEO (slug) từ chuỗi tiếng Việt */
function slugify(string $text): string
{
    $map = [
        'à'=>'a','á'=>'a','ạ'=>'a','ả'=>'a','ã'=>'a','â'=>'a','ầ'=>'a','ấ'=>'a','ậ'=>'a','ẩ'=>'a','ẫ'=>'a','ă'=>'a','ằ'=>'a','ắ'=>'a','ặ'=>'a','ẳ'=>'a','ẵ'=>'a',
        'è'=>'e','é'=>'e','ẹ'=>'e','ẻ'=>'e','ẽ'=>'e','ê'=>'e','ề'=>'e','ế'=>'e','ệ'=>'e','ể'=>'e','ễ'=>'e',
        'ì'=>'i','í'=>'i','ị'=>'i','ỉ'=>'i','ĩ'=>'i',
        'ò'=>'o','ó'=>'o','ọ'=>'o','ỏ'=>'o','õ'=>'o','ô'=>'o','ồ'=>'o','ố'=>'o','ộ'=>'o','ổ'=>'o','ỗ'=>'o','ơ'=>'o','ờ'=>'o','ớ'=>'o','ợ'=>'o','ở'=>'o','ỡ'=>'o',
        'ù'=>'u','ú'=>'u','ụ'=>'u','ủ'=>'u','ũ'=>'u','ư'=>'u','ừ'=>'u','ứ'=>'u','ự'=>'u','ử'=>'u','ữ'=>'u',
        'ỳ'=>'y','ý'=>'y','ỵ'=>'y','ỷ'=>'y','ỹ'=>'y','đ'=>'d',
    ];
    $lower = mb_strtolower(trim($text), 'UTF-8');
    $ascii = strtr($lower, $map);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $ascii) ?? '';
    return trim($slug, '-') ?: 'item-' . time();
}

/** Lưu & đọc Flash Message 1 lần qua Session */
function set_flash(string $type, string $message): void
{
    $_SESSION['_flash'][$type] = $message;
}

function get_flash(string $type): ?string
{
    if (!isset($_SESSION['_flash'][$type])) {
        return null;
    }
    $msg = (string) $_SESSION['_flash'][$type];
    unset($_SESSION['_flash'][$type]);
    return $msg;
}

/** Giữ lại dữ liệu form vừa nhập khi validate phía Server báo lỗi */
function old(string $key, string $default = ''): string
{
    return isset($_SESSION['_old'][$key]) ? (string) $_SESSION['_old'][$key] : $default;
}

function clear_old_input(): void
{
    unset($_SESSION['_old']);
}

/** Lấy/tạo CSRF Token để gắn trực tiếp vào mọi form POST */
function csrf_token(): string
{
    if (class_exists('Csrf')) {
        return Csrf::token();
    }
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}