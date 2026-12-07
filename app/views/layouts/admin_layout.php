<?php
declare(strict_types=1);

$pageTitleText = !empty($pageTitle)
    ? $pageTitle . ' — Verde Sana Admin'
    : 'Quản trị — Verde Sana Admin';
$breadcrumbLabel = (string) ($breadcrumb ?? $pageTitle ?? 'Bảng điều khiển');
$activeMenu = (string) ($activeMenu ?? 'dashboard');
$extraCss = is_array($extraCss ?? null) ? $extraCss : [];
$extraJs = is_array($extraJs ?? null) ? $extraJs : [];
$currentUser = $currentUser ?? AuthMiddleware::user();

$adminName = (string) ($currentUser['name'] ?? 'Quản trị viên');
$nameParts = preg_split('/\s+/u', trim($adminName)) ?: ['AD'];
$initials = mb_strtoupper(
    mb_substr($nameParts[0] ?? 'A', 0, 1, 'UTF-8')
    . mb_substr($nameParts[count($nameParts) - 1] ?? 'D', 0, 1, 'UTF-8'),
    'UTF-8'
);
$publicLink = (string) ($publicPreviewUrl ?? url('/'));
$publicLinkLabel = (string) ($publicPreviewLabel ?? 'Xem trang khách');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <title><?= e($pageTitleText) ?></title>
  <link rel="icon" type="image/png" href="<?= e(asset('assets/images/brand/favicon.png')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('assets/vendor/tailadmin/css/style.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('assets/css/variables.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('assets/css/admin-custom.css')) ?>">
<?php foreach ($extraCss as $cssFile): ?>
  <link rel="stylesheet" href="<?= e(asset((string) $cssFile)) ?>">
<?php endforeach; ?>
  <style>
    .admin-flash {
      margin: 0 0 18px;
      padding: 12px 16px;
      border-radius: 10px;
      font-size: 13.5px;
      font-weight: 600;
    }
    .admin-flash--success { background: #DCFCE7; color: #166534; border: 1px solid #BBF7D0; }
    .admin-flash--error   { background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; }
    .admin-logout-btn {
      display: block;
      width: 100%;
      padding: 10px 14px;
      border: 0;
      background: transparent;
      text-align: left;
      font-family: inherit;
      font-size: 13.5px;
      color: #B91C1C;
      cursor: pointer;
    }
    .admin-logout-btn:hover { background: #FEF2F2; }
  </style>
</head>
<body class="admin-body">
  <div id="adminOverlay" class="admin-overlay" aria-hidden="true"></div>

  <div class="admin-wrapper">
    <!-- ==================== SIDEBAR QUẢN TRỊ ==================== -->
    <aside id="adminSidebar" class="admin-sidebar" aria-label="Menu quản trị">
      <div class="admin-sidebar__brand">
        <a href="<?= e(url('/admin')) ?>" class="admin-sidebar__logo">
          <img src="<?= e(asset('assets/images/brand/logo-verdesana.svg')) ?>" alt="Logo Verde Sana" width="32" height="32">
          <span>Verde Sana Admin</span>
        </a>
        <button id="adminSidebarClose" class="admin-sidebar__close" type="button" aria-label="Đóng menu">×</button>
      </div>

      <nav class="admin-nav" aria-label="Điều hướng quản trị">
        <p class="admin-nav__group">Tổng quan</p>
        <ul class="admin-nav__list">
          <li><a class="admin-nav__link<?= $activeMenu === 'dashboard' ? ' is-active' : '' ?>" href="<?= e(url('/admin')) ?>"<?= $activeMenu === 'dashboard' ? ' aria-current="page"' : '' ?>><span>Bảng điều khiển</span></a></li>
        </ul>

        <p class="admin-nav__group">Hệ thống & Liên hệ</p>
        <ul class="admin-nav__list">
          <li><a class="admin-nav__link<?= $activeMenu === 'settings' ? ' is-active' : '' ?>" href="<?= e(url('/admin/settings')) ?>"<?= $activeMenu === 'settings' ? ' aria-current="page"' : '' ?>><span>Cấu hình & Trang chủ</span></a></li>
          <li><a class="admin-nav__link<?= $activeMenu === 'contacts' ? ' is-active' : '' ?>" href="<?= e(url('/admin/contacts')) ?>"<?= $activeMenu === 'contacts' ? ' aria-current="page"' : '' ?>><span>Liên hệ khách hàng</span></a></li>
        </ul>

        <p class="admin-nav__group">Người dùng & Nội dung</p>
        <ul class="admin-nav__list">
          <li><a class="admin-nav__link<?= $activeMenu === 'users' ? ' is-active' : '' ?>" href="<?= e(url('/admin/users')) ?>"<?= $activeMenu === 'users' ? ' aria-current="page"' : '' ?>><span>Quản lý người dùng</span></a></li>
          <li><a class="admin-nav__link<?= $activeMenu === 'about' ? ' is-active' : '' ?>" href="<?= e(url('/admin/about')) ?>"<?= $activeMenu === 'about' ? ' aria-current="page"' : '' ?>><span>Trang Giới thiệu</span></a></li>
          <li><a class="admin-nav__link<?= $activeMenu === 'faqs' ? ' is-active' : '' ?>" href="<?= e(url('/admin/faqs')) ?>"<?= $activeMenu === 'faqs' ? ' aria-current="page"' : '' ?>><span>Câu hỏi Hỏi/đáp (FAQ)</span></a></li>
        </ul>

        <p class="admin-nav__group">Kinh doanh & Salad</p>
        <ul class="admin-nav__list">
          <li><a class="admin-nav__link<?= $activeMenu === 'products' ? ' is-active' : '' ?>" href="<?= e(url('/admin/products')) ?>"<?= $activeMenu === 'products' ? ' aria-current="page"' : '' ?>><span>Sản phẩm & Bảng giá</span></a></li>
          <li><a class="admin-nav__link<?= $activeMenu === 'orders' ? ' is-active' : '' ?>" href="<?= e(url('/admin/orders')) ?>"<?= $activeMenu === 'orders' ? ' aria-current="page"' : '' ?>><span>Giỏ hàng & Đơn hàng</span></a></li>
        </ul>

        <p class="admin-nav__group">Tin tức & Cộng đồng</p>
        <ul class="admin-nav__list">
          <li><a class="admin-nav__link<?= $activeMenu === 'news' ? ' is-active' : '' ?>" href="<?= e(url('/admin/news')) ?>"<?= $activeMenu === 'news' ? ' aria-current="page"' : '' ?>><span>Tin tức & SEO</span></a></li>
          <li><a class="admin-nav__link<?= $activeMenu === 'comments' ? ' is-active' : '' ?>" href="<?= e(url('/admin/comments')) ?>"<?= $activeMenu === 'comments' ? ' aria-current="page"' : '' ?>><span>Bình luận & Đánh giá</span></a></li>
        </ul>
      </nav>
    </aside>

    <!-- ==================== VÙNG NỘI DUNG CHÍNH ==================== -->
    <div class="admin-main">
      <header class="admin-topbar">
        <div class="admin-topbar__left">
          <button id="adminMenuToggle" class="admin-menu-toggle" type="button" aria-label="Mở menu quản trị" aria-expanded="false">☰</button>
          <p class="admin-breadcrumb">Quản trị / <strong><?= e($breadcrumbLabel) ?></strong></p>
        </div>

        <div class="admin-topbar__right">
          <a href="<?= e($publicLink) ?>" class="admin-btn admin-btn--info admin-btn--sm"><?= e($publicLinkLabel) ?></a>
          <div class="admin-user-menu">
            <button id="adminUserTrigger" class="admin-user-trigger" type="button" aria-expanded="false">
              <span class="admin-user-avatar"><?= e($initials) ?></span>
              <span><?= e($adminName) ?></span>
            </button>
            <div id="adminUserDropdown" class="admin-user-dropdown">
              <a href="<?= e(url('/tai-khoan/ho-so')) ?>">Hồ sơ cá nhân</a>
              <form action="<?= e(url('/dang-xuat')) ?>" method="post" style="margin:0;">
                <?= csrf_field() ?>
                <button type="submit" class="admin-logout-btn">Đăng xuất</button>
              </form>
            </div>
          </div>
        </div>
      </header>

      <main class="admin-content">
        <?php if (!empty($flashSuccess)): ?>
          <div class="admin-flash admin-flash--success" role="status" aria-live="polite"><?= e($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if (!empty($flashError)): ?>
          <div class="admin-flash admin-flash--error" role="alert"><?= e($flashError) ?></div>
        <?php endif; ?>

        <?= $content ?>
      </main>
    </div>
  </div>

  <!-- JS dùng chung & JS từng phân hệ -->
  <script src="<?= e(asset('assets/js/admin.js')) ?>"></script>
  <script src="<?= e(asset('assets/js/validator.js')) ?>"></script>
<?php foreach ($extraJs as $jsFile): ?>
  <script src="<?= e(asset((string) $jsFile)) ?>"></script>
<?php endforeach; ?>
</body>
</html>