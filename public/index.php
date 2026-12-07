<?php
declare(strict_types=1);

// 1. Bật Security Headers cơ bản
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

// 2. Nạp cấu hình toàn cục & hàm tiện ích
require_once dirname(__DIR__) . '/config/config.php';

// 3. Khởi tạo Session an toàn (chống Session Fixation & đọc cookie qua JS)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ((int) ($_SERVER['SERVER_PORT'] ?? 80) === 443);

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// 4. Autoloader cho Core, Models và Controllers
spl_autoload_register(static function (string $class): void {
    $directories = [
        APP_PATH . '/core/',
        APP_PATH . '/models/',
        APP_PATH . '/controllers/',
        APP_PATH . '/controllers/admin/',
    ];

    foreach ($directories as $dir) {
        $file = $dir . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

// 5. Khởi tạo Router & đăng ký toàn bộ tuyến
$router = new Router();

// --- Hệ thống & SEO kỹ thuật ---
$router->get('/health', static function (): void {
    header('Content-Type: application/json; charset=utf-8');
    try {
        $pdo = Database::getInstance();
        $mysqlVersion = (string) $pdo->query('SELECT VERSION()')->fetchColumn();
        $tablesCount = (int) $pdo->query(
            "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE()"
        )->fetchColumn();

        echo json_encode([
            'status'        => 'ok',
            'app'           => 'Công ty TNHH Verde Sana',
            'php_version'   => PHP_VERSION,
            'mysql_version' => $mysqlVersion,
            'tables_count'  => $tablesCount,
            'session_id'    => session_id() !== '' ? 'active' : 'inactive',
        ], JSON_UNESCAPED_UNICODE);
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode([
            'status'  => 'error',
            'message' => APP_ENV === 'development' ? $e->getMessage() : 'Lỗi kết nối cơ sở dữ liệu.',
        ], JSON_UNESCAPED_UNICODE);
    }
});

$router->get('/sitemap.xml', static function (): void {
    header('Content-Type: application/xml; charset=utf-8');
    $today = date('Y-m-d');
    $urls = [
        ['loc' => url('/'),              'lastmod' => $today, 'priority' => '1.0'],
        ['loc' => url('/gioi-thieu'),    'lastmod' => $today, 'priority' => '0.8'],
        ['loc' => url('/san-pham'),      'lastmod' => $today, 'priority' => '0.9'],
        ['loc' => url('/tu-tron-salad'), 'lastmod' => $today, 'priority' => '0.9'],
        ['loc' => url('/tin-tuc'),       'lastmod' => $today, 'priority' => '0.8'],
        ['loc' => url('/hoi-dap'),       'lastmod' => $today, 'priority' => '0.7'],
        ['loc' => url('/lien-he'),       'lastmod' => $today, 'priority' => '0.7'],
    ];

    try {
        $pdo = Database::getInstance();
        $products = $pdo->query('SELECT slug, updated_at, created_at FROM products WHERE is_active = 1 ORDER BY id ASC')->fetchAll();
        foreach ($products as $p) {
            $ts = $p['updated_at'] ?? $p['created_at'] ?? null;
            $urls[] = [
                'loc'      => url('/san-pham/' . (string) $p['slug']),
                'lastmod'  => $ts ? date('Y-m-d', strtotime((string) $ts)) : $today,
                'priority' => '0.8',
            ];
        }

        $posts = $pdo->query('SELECT slug, updated_at, created_at FROM posts WHERE is_published = 1 ORDER BY id DESC')->fetchAll();
        foreach ($posts as $post) {
            $ts = $post['updated_at'] ?? $post['created_at'] ?? null;
            $urls[] = [
                'loc'      => url('/tin-tuc/' . (string) $post['slug']),
                'lastmod'  => $ts ? date('Y-m-d', strtotime((string) $ts)) : $today,
                'priority' => '0.7',
            ];
        }
    } catch (Throwable $e) {
        // Vẫn xuất các trang công khai cơ bản nếu CSDL gián đoạn
    }

    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $u) {
        echo "  <url>\n";
        echo '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
        echo '    <lastmod>' . htmlspecialchars($u['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</lastmod>\n";
        echo '    <priority>' . htmlspecialchars($u['priority'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</priority>\n";
        echo "  </url>\n";
    }
    echo "</urlset>\n";
});

// --- Trang công khai [R1]: Trang chủ & Liên hệ ---
$router->get('/', [HomeController::class, 'index']);
$router->get('/lien-he', [ContactController::class, 'index']);
$router->post('/lien-he', [ContactController::class, 'store']);

// --- Trang công khai [R2]: Giới thiệu & Hỏi/đáp (FAQ) ---
$router->get('/gioi-thieu', [AboutController::class, 'index']);
$router->get('/hoi-dap', [FaqController::class, 'index']);

// --- Trang công khai [R3]: Thực đơn, Chi tiết sản phẩm & Tự trộn Salad ---
$router->get('/san-pham', [ProductController::class, 'index']);
$router->get('/san-pham/{slug}', [ProductController::class, 'detail']);
$router->get('/tu-tron-salad', [SaladBuilderController::class, 'index']);

// --- Giỏ hàng, Thanh toán & Lịch sử đơn hàng [R3] ---
$router->get('/gio-hang', [CartController::class, 'index']);
$router->post('/gio-hang/them', [CartController::class, 'add']);
$router->post('/gio-hang/cap-nhat', [CartController::class, 'update']);
$router->post('/gio-hang/xoa', [CartController::class, 'remove']);
$router->post('/gio-hang/xoa-tat-ca', [CartController::class, 'clear']);

$router->get('/thanh-toan', [OrderController::class, 'showCheckout']);
$router->post('/thanh-toan', [OrderController::class, 'placeOrder']);
$router->get('/tai-khoan/don-hang', [OrderController::class, 'myOrders']);

// --- Trang công khai [R4]: Tin tức, Bình luận & Đánh giá sao ---
$router->get('/tin-tuc', [NewsController::class, 'index']);
$router->get('/tin-tuc/{slug}', [NewsController::class, 'detail']);
$router->post('/tin-tuc/{slug}/binh-luan', [CommentController::class, 'storePostComment']);
$router->post('/san-pham/{slug}/danh-gia', [CommentController::class, 'storeProductReview']);

// --- Xác thực tài khoản (Khách / Thành viên / Admin) ---
$router->get('/dang-nhap', [AuthController::class, 'showLogin']);
$router->post('/dang-nhap', [AuthController::class, 'login']);
$router->get('/dang-ky', [AuthController::class, 'showRegister']);
$router->post('/dang-ky', [AuthController::class, 'register']);
$router->post('/dang-xuat', [AuthController::class, 'logout']);

// --- Khu vực Thành viên (Hồ sơ, Upload Avatar, Đổi mật khẩu) ---
$router->get('/tai-khoan/ho-so', [ProfileController::class, 'showProfile']);
$router->post('/tai-khoan/ho-so', [ProfileController::class, 'updateProfile']);
$router->post('/tai-khoan/ho-so/avatar', [ProfileController::class, 'updateAvatar']);
$router->get('/tai-khoan/doi-mat-khau', [ProfileController::class, 'showChangePassword']);
$router->post('/tai-khoan/doi-mat-khau', [ProfileController::class, 'changePassword']);

// --- Quản trị Tổng quan (Admin Dashboard) ---
$router->get('/admin', [DashboardController::class, 'index']);

// --- Quản trị Người dùng (Admin) ---
$router->get('/admin/users', [UserAdminController::class, 'index']);
$router->post('/admin/users/{id}/update', [UserAdminController::class, 'update']);
$router->post('/admin/users/{id}/reset-password', [UserAdminController::class, 'resetPassword']);
$router->post('/admin/users/{id}/toggle-lock', [UserAdminController::class, 'toggleLock']);
$router->post('/admin/users/{id}/delete', [UserAdminController::class, 'delete']);

// --- Quản trị Hệ thống & Liên hệ [R1] (Admin) ---
$router->get('/admin/settings', [SettingAdminController::class, 'index']);
$router->post('/admin/settings', [SettingAdminController::class, 'updateSettings']);
$router->post('/admin/settings/banners/store', [SettingAdminController::class, 'storeBanner']);
$router->post('/admin/settings/banners/{id}/update', [SettingAdminController::class, 'updateBanner']);
$router->post('/admin/settings/banners/{id}/delete', [SettingAdminController::class, 'deleteBanner']);

$router->get('/admin/contacts', [ContactAdminController::class, 'index']);
$router->post('/admin/contacts/{id}/update', [ContactAdminController::class, 'update']);
$router->post('/admin/contacts/{id}/delete', [ContactAdminController::class, 'delete']);

// --- Quản trị Nội dung [R2]: Giới thiệu & Hỏi/đáp (Admin) ---
$router->get('/admin/about', [AboutAdminController::class, 'index']);
$router->post('/admin/about', [AboutAdminController::class, 'update']);

$router->get('/admin/faqs', [FaqAdminController::class, 'index']);
$router->post('/admin/faqs/store', [FaqAdminController::class, 'store']);
$router->post('/admin/faqs/{id}/update', [FaqAdminController::class, 'update']);
$router->post('/admin/faqs/{id}/toggle', [FaqAdminController::class, 'toggle']);
$router->post('/admin/faqs/{id}/delete', [FaqAdminController::class, 'delete']);

// --- Quản trị Kinh doanh & Salad [R3] (Admin): Sản phẩm & Nguyên liệu ---
$router->get('/admin/products', [ProductAdminController::class, 'index']);
$router->post('/admin/products/store', [ProductAdminController::class, 'store']);
$router->post('/admin/products/{id}/update', [ProductAdminController::class, 'update']);
$router->post('/admin/products/{id}/delete', [ProductAdminController::class, 'delete']);

$router->post('/admin/ingredients/store', [ProductAdminController::class, 'storeIngredient']);
$router->post('/admin/ingredients/{id}/update', [ProductAdminController::class, 'updateIngredient']);
$router->post('/admin/ingredients/{id}/delete', [ProductAdminController::class, 'deleteIngredient']);

// --- Quản trị Giỏ hàng & Đơn hàng [R3] (Admin) ---
$router->get('/admin/orders', [OrderAdminController::class, 'index']);
$router->post('/admin/orders/{id}/status', [OrderAdminController::class, 'updateStatus']);
$router->post('/admin/carts/{id}/status', [OrderAdminController::class, 'updateCartStatus']);

// --- Quản trị Tin tức & Cộng đồng [R4] (Admin) ---
$router->get('/admin/news', [NewsAdminController::class, 'index']);
$router->post('/admin/news/store', [NewsAdminController::class, 'store']);
$router->post('/admin/news/{id}/update', [NewsAdminController::class, 'update']);
$router->post('/admin/news/{id}/delete', [NewsAdminController::class, 'delete']);

$router->get('/admin/comments', [CommentAdminController::class, 'index']);
$router->post('/admin/comments/{id}/status', [CommentAdminController::class, 'updateStatus']);
$router->post('/admin/comments/{id}/delete', [CommentAdminController::class, 'delete']);

// 6. Điều phối request
try {
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    if (APP_ENV === 'development') {
        echo '<h1>500 — Lỗi hệ thống</h1><pre>' . e($e->getMessage() . "\n" . $e->getTraceAsString()) . '</pre>';
    } else {
        echo '<h1>500 — Đã xảy ra lỗi hệ thống</h1><p>Vui lòng thử lại sau.</p>';
    }
}