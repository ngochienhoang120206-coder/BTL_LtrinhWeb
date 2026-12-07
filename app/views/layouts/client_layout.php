<?php
declare(strict_types=1);

$settings = $siteSettings ?? SettingModel::getSettings();
$companyName = (string) ($settings['company_name'] ?? 'Công ty TNHH Verde Sana');
$pageTitleText = !empty($pageTitle)
    ? $pageTitle . ' — ' . $companyName
    : $companyName;
$metaDesc = (string) ($metaDescription ?? ($settings['short_intro'] ?? ''));
$metaKeys = (string) ($metaKeywords ?? 'Verde Sana, salad tự trộn, nước ép lạnh, cold-pressed juice, smoothie, detox');
$canonical = (string) ($canonicalUrl ?? (BASE_URL . (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/')));
$ogTypeVal = (string) ($ogType ?? 'website');
$ogImageVal = !empty($ogImage)
    ? (str_starts_with((string) $ogImage, 'http') ? (string) $ogImage : asset((string) $ogImage))
    : asset('assets/images/banners/hero-01-tuoi-ngon.jpg');

$activeNav = (string) ($activeNav ?? '');
$extraCss = is_array($extraCss ?? null) ? $extraCss : [];
$extraJs = is_array($extraJs ?? null) ? $extraJs : [];
$currentUser = $currentUser ?? AuthMiddleware::user();

// Đếm số món trong giỏ hàng hiện tại từ MySQL
$cartCount = isset($cartBadgeCount)
    ? (int) $cartBadgeCount
    : (class_exists('CartModel') ? CartModel::getActiveBadgeCount() : 0);

$phoneHref = preg_replace('/[^0-9+]/', '', (string) ($settings['phone'] ?? '02838689999')) ?: '02838689999';
$logoPath = (string) ($settings['logo'] ?? 'assets/images/brand/logo-verdesana.png');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= e($metaDesc) ?>">
  <meta name="keywords" content="<?= e($metaKeys) ?>">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <link rel="canonical" href="<?= e($canonical) ?>">
  <meta property="og:type" content="<?= e($ogTypeVal) ?>">
  <meta property="og:title" content="<?= e($pageTitleText) ?>">
  <meta property="og:description" content="<?= e($metaDesc) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:image" content="<?= e($ogImageVal) ?>">
  <meta property="og:locale" content="vi_VN">
  <title><?= e($pageTitleText) ?></title>
  <link rel="icon" type="image/png" href="<?= e(asset('assets/images/brand/favicon.png')) ?>">

  <!-- Google Fonts chuẩn Tiếng Việt -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Lora:wght@600;700&display=swap" rel="stylesheet">

  <!-- CSS dùng chung & CSS từng phân hệ -->
  <link rel="stylesheet" href="<?= e(asset('assets/css/variables.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('assets/css/client.css')) ?>">
<?php foreach ($extraCss as $cssFile): ?>
  <link rel="stylesheet" href="<?= e(asset((string) $cssFile)) ?>">
<?php endforeach; ?>
  <style>
    .vs-flash {
      margin: 18px auto 0;
      padding: 13px 18px;
      border-radius: 10px;
      font-size: 14px;
      font-weight: 600;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }
    .vs-flash--success { background: #DCFCE7; color: #166534; border: 1px solid #86EFAC; }
    .vs-flash--error   { background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; }
    .vs-inline-form    { display: inline; margin: 0; }
    .vs-user-chip {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 12px;
      border: 1px solid var(--border-client);
      border-radius: 999px;
      background: var(--bg-client-soft);
      color: var(--text-heading);
      font-size: 13.5px;
      font-weight: 600;
    }
    .vs-user-chip img {
      width: 26px;
      height: 26px;
      border-radius: 50%;
      object-fit: cover;
    }
  </style>
</head>
<body>
  <!-- ==================== THANH THÔNG TIN NHANH ==================== -->
  <div class="top-bar">
    <div class="container top-bar__inner">
      <span><?= e($settings['slogan'] ?? 'Tươi xanh mỗi ngày – Trọn vị lành mạnh') ?></span>
      <span>Hotline: <a href="tel:<?= e($phoneHref) ?>"><?= e($settings['phone'] ?? '028 3868 9999') ?></a> | Giờ mở cửa: <?= e($settings['opening_hours'] ?? '08:00 – 20:00') ?></span>
    </div>
  </div>

  <!-- ==================== HEADER & MENU RESPONSIVE ==================== -->
  <header id="siteHeader" class="site-header">
    <div class="container header-inner">
      <a href="<?= e(url('/')) ?>" class="brand">
        <img src="<?= e(asset($logoPath)) ?>" alt="Logo <?= e($companyName) ?>" width="42" height="42">
        <span class="brand__text">
          <span class="brand__name">Verde Sana</span>
          <span class="brand__tagline">FRESH SALAD & COLD-PRESSED</span>
        </span>
      </a>

      <nav id="mainNav" class="main-nav" aria-label="Điều hướng chính">
        <ul class="main-nav__list">
          <li><a class="main-nav__link<?= $activeNav === 'home' ? ' is-active' : '' ?>" href="<?= e(url('/')) ?>"<?= $activeNav === 'home' ? ' aria-current="page"' : '' ?>>Trang chủ</a></li>
          <li><a class="main-nav__link<?= $activeNav === 'about' ? ' is-active' : '' ?>" href="<?= e(url('/gioi-thieu')) ?>"<?= $activeNav === 'about' ? ' aria-current="page"' : '' ?>>Giới thiệu</a></li>
          <li><a class="main-nav__link<?= $activeNav === 'products' ? ' is-active' : '' ?>" href="<?= e(url('/san-pham')) ?>"<?= $activeNav === 'products' ? ' aria-current="page"' : '' ?>>Thực đơn</a></li>
          <li><a class="main-nav__link main-nav__link--accent<?= $activeNav === 'salad-builder' ? ' is-active' : '' ?>" href="<?= e(url('/tu-tron-salad')) ?>"<?= $activeNav === 'salad-builder' ? ' aria-current="page"' : '' ?>>Tự trộn Salad & Bảng giá</a></li>
          <li><a class="main-nav__link<?= $activeNav === 'news' ? ' is-active' : '' ?>" href="<?= e(url('/tin-tuc')) ?>"<?= $activeNav === 'news' ? ' aria-current="page"' : '' ?>>Tin tức</a></li>
          <li><a class="main-nav__link<?= $activeNav === 'faq' ? ' is-active' : '' ?>" href="<?= e(url('/hoi-dap')) ?>"<?= $activeNav === 'faq' ? ' aria-current="page"' : '' ?>>Hỏi/đáp</a></li>
          <li><a class="main-nav__link<?= $activeNav === 'contact' ? ' is-active' : '' ?>" href="<?= e(url('/lien-he')) ?>"<?= $activeNav === 'contact' ? ' aria-current="page"' : '' ?>>Liên hệ</a></li>
        </ul>
      </nav>

      <div class="header-actions">
        <a href="<?= e(url('/gio-hang')) ?>" class="cart-btn" aria-label="Giỏ hàng của bạn">
          <span>Giỏ hàng</span>
          <span id="headerCartBadge" class="cart-btn__badge"><?= $cartCount ?></span>
        </a>

        <?php if ($currentUser !== null): ?>
          <a href="<?= e(url('/tai-khoan/ho-so')) ?>" class="vs-user-chip" title="Hồ sơ cá nhân">
            <img src="<?= e(asset($currentUser['avatar'] ?: 'assets/images/avatars/avatar-default.png')) ?>" alt="<?= e($currentUser['name']) ?>" width="26" height="26">
            <span><?= e($currentUser['name']) ?></span>
          </a>
          <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
            <a href="<?= e(url('/admin')) ?>" class="btn btn--outline">Quản trị</a>
          <?php endif; ?>
          <form class="vs-inline-form" action="<?= e(url('/dang-xuat')) ?>" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn--outline">Đăng xuất</button>
          </form>
        <?php else: ?>
          <a href="<?= e(url('/dang-nhap')) ?>" class="btn btn--outline">Đăng nhập</a>
          <a href="<?= e(url('/dang-ky')) ?>" class="btn btn--primary">Đăng ký</a>
        <?php endif; ?>

        <button id="mobileMenuToggle" class="mobile-toggle" type="button" aria-label="Mở menu điều hướng" aria-expanded="false">☰</button>
      </div>
    </div>
  </header>

  <!-- ==================== NỘI DUNG TRANG ==================== -->
  <main class="site-main">
    <?php if (!empty($flashSuccess)): ?>
      <div class="container">
        <div class="vs-flash vs-flash--success" role="status" aria-live="polite"><?= e($flashSuccess) ?></div>
      </div>
    <?php endif; ?>
    <?php if (!empty($flashError)): ?>
      <div class="container">
        <div class="vs-flash vs-flash--error" role="alert"><?= e($flashError) ?></div>
      </div>
    <?php endif; ?>

    <?= $content ?>
  </main>

  <!-- ==================== FOOTER DÙNG CHUNG ==================== -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <h2 class="footer-title"><?= e($companyName) ?></h2>
          <p class="footer-text"><?= e($settings['short_intro'] ?? '') ?></p>
          <p class="footer-text">Địa chỉ: <?= e($settings['address'] ?? '268 Lý Thường Kiệt, Quận 10, TP. Hồ Chí Minh') ?></p>
        </div>

        <div>
          <h2 class="footer-title">Khám phá</h2>
          <ul class="footer-links">
            <li><a href="<?= e(url('/gioi-thieu')) ?>">Về Verde Sana</a></li>
            <li><a href="<?= e(url('/san-pham')) ?>">Thực đơn Sản phẩm</a></li>
            <li><a href="<?= e(url('/tu-tron-salad')) ?>">Tự trộn Salad & Bảng giá</a></li>
            <li><a href="<?= e(url('/tin-tuc')) ?>">Kiến thức dinh dưỡng</a></li>
          </ul>
        </div>

        <div>
          <h2 class="footer-title">Hỗ trợ khách hàng</h2>
          <ul class="footer-links">
            <li><a href="<?= e(url('/hoi-dap')) ?>">Câu hỏi thường gặp (FAQ)</a></li>
            <li><a href="<?= e(url('/lien-he')) ?>">Liên hệ & Đặt tiệc doanh nghiệp</a></li>
            <li><a href="<?= e(url('/tai-khoan/ho-so')) ?>">Tài khoản thành viên</a></li>
            <li><a href="<?= e(url('/tai-khoan/don-hang')) ?>">Tra cứu lịch sử đơn hàng</a></li>
          </ul>
        </div>

        <div>
          <h2 class="footer-title">Liên hệ nhanh</h2>
          <p class="footer-text">Email: <?= e($settings['email'] ?? 'lienhe@verdesana.vn') ?></p>
          <p class="footer-text">Hotline: <?= e($settings['phone'] ?? '028 3868 9999') ?></p>
          <p class="footer-text">Giờ mở cửa: <?= e($settings['opening_hours'] ?? '08:00 – 20:00 (Thứ Hai – Chủ Nhật)') ?></p>
        </div>
      </div>

      <div class="footer-bottom">
        <div class="footer-bottom__inner">
          <span>© 2026 <?= e($companyName) ?>. Bảo lưu mọi quyền.</span>
          <span><?= e($settings['slogan'] ?? 'Tươi xanh mỗi ngày – Trọn vị lành mạnh') ?></span>
        </div>
      </div>
    </div>
  </footer>

  <!-- JS dùng chung & JS từng phân hệ -->
  <script src="<?= e(asset('assets/js/main.js')) ?>"></script>
  <script src="<?= e(asset('assets/js/validator.js')) ?>"></script>
<?php foreach ($extraJs as $jsFile): ?>
  <script src="<?= e(asset((string) $jsFile)) ?>"></script>
<?php endforeach; ?>
</body>
</html>