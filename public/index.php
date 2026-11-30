<?php

declare(strict_types=1);

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once dirname(__DIR__) . '/config/config.php';

// Autoloader PHP thuần cho các thư mục trong app/
spl_autoload_register(function (string $className): void {
    $directories = [
        APP_PATH . '/core/',
        APP_PATH . '/models/',
        APP_PATH . '/controllers/',
        APP_PATH . '/controllers/admin/',
    ];

    foreach ($directories as $dir) {
        $file = $dir . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$router = new Router();

// Route kiểm tra nhanh sau khi chạy Docker (khi có HomeController thì thay bằng [HomeController::class, 'index'])
$router->get('/', function (): void {
    echo '<h1>Công ty TNHH Verde Sana — Khung MVC PHP thuần đã sẵn sàng!</h1>';
    echo '<p>Kiểm tra kết nối MySQL tại <a href="' . e(BASE_URL) . '/health">/health</a></p>';
});

$router->get('/health', function (): void {
    header('Content-Type: application/json; charset=utf-8');
    try {
        $pdo = Database::getConnection();
        $version = $pdo->query('SELECT VERSION()')->fetchColumn();
        echo json_encode([
            'status'        => 'ok',
            'php_version'   => PHP_VERSION,
            'mysql_version' => $version,
        ], JSON_UNESCAPED_UNICODE);
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode([
            'status'  => 'error',
            'message' => $e->getMessage(),
        ], JSON_UNESCAPED_UNICODE);
    }
});

/* Route C5 — Hồ sơ thành viên. */
$router->get('/tai-khoan/ho-so', [ProfileController::class, 'index']);
$router->post('/tai-khoan/ho-so', [ProfileController::class, 'update']);
$router->post('/tai-khoan/ho-so/avatar', [ProfileController::class, 'uploadAvatar']);
$router->get('/tai-khoan/doi-mat-khau', [ProfileController::class, 'changePassword']);
$router->post('/tai-khoan/doi-mat-khau', [ProfileController::class, 'updatePassword']);

/* Route R4 — Tin tức, SEO, bình luận và đánh giá. */
$router->get('/tin-tuc', [NewsController::class, 'index']);
$router->get('/tin-tuc/{slug}', [NewsController::class, 'detail']);
$router->post('/tin-tuc/{slug}/binh-luan', [CommentController::class, 'storePost']);
$router->post('/san-pham/{slug}/danh-gia', [CommentController::class, 'storeProduct']);
$router->get('/sitemap.xml', [SeoController::class, 'sitemap']);

/* Route R4 — Khu vực quản trị; quyền Admin được xác minh trong từng action. */
$router->get('/admin/tin-tuc', [NewsAdminController::class, 'index']);
$router->get('/admin/tin-tuc/them', [NewsAdminController::class, 'create']);
$router->post('/admin/tin-tuc/tao', [NewsAdminController::class, 'store']);
$router->get('/admin/tin-tuc/{id}/sua', [NewsAdminController::class, 'edit']);
$router->post('/admin/tin-tuc/{id}/cap-nhat', [NewsAdminController::class, 'update']);
$router->post('/admin/tin-tuc/{id}/xoa', [NewsAdminController::class, 'delete']);
$router->get('/admin/binh-luan', [CommentAdminController::class, 'index']);
$router->post('/admin/binh-luan/{id}/trang-thai', [CommentAdminController::class, 'updateStatus']);
$router->post('/admin/binh-luan/{id}/xoa', [CommentAdminController::class, 'delete']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);