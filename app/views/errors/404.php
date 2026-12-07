<?php
declare(strict_types=1);

$pageTitle = 'Không tìm thấy trang (404)';
$metaDescription = 'Trang bạn tìm kiếm không tồn tại trên hệ thống Công ty TNHH Verde Sana.';
$activeNav = '';
$requestedPath = $path ?? ($_SERVER['REQUEST_URI'] ?? '/');

ob_start();
?>
<section class="container" style="padding: 72px 16px; text-align: center; max-width: 640px;">
  <p style="margin: 0 0 8px; color: var(--color-primary); font-weight: 700; letter-spacing: 0.1em;">LỖI 404</p>
  <h1 style="margin: 0 0 12px; font-size: clamp(28px, 4vw, 40px);">Không tìm thấy trang bạn yêu cầu</h1>
  <p style="margin: 0 0 24px; color: var(--text-muted);">
    Đường dẫn <code><?= e($requestedPath) ?></code> không tồn tại hoặc đã được chuyển sang địa chỉ mới.
  </p>
  <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 12px;">
    <a href="<?= e(url('/')) ?>" class="btn btn--primary">Về trang chủ</a>
    <a href="<?= e(url('/san-pham')) ?>" class="btn btn--outline">Xem thực đơn</a>
  </div>
</section>
<?php
$content = (string) ob_get_clean();
require VIEW_PATH . '/layouts/client_layout.php';