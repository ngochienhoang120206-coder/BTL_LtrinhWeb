<?php
declare(strict_types=1);
$settings = SettingModel::getSettings();
?>
<div class="auth-shell">
  <aside class="auth-banner" aria-label="Thông điệp thương hiệu Verde Sana">
    <div class="auth-banner__copy">
      <span class="auth-eyebrow"><?= e($settings['company_name']) ?></span>
      <h2 class="auth-banner__title"><?= e($settings['slogan']) ?></h2>
      <p class="auth-banner__desc">Đăng nhập để lưu công thức Build-Your-Own Salad yêu thích, đặt hàng nhanh hơn và tra cứu lịch sử đơn hàng mọi lúc.</p>
    </div>
    <p class="auth-banner__note">Build-Your-Own Salad • Cold-Pressed Juice • Smoothie • Detox</p>
  </aside>

  <div class="auth-panel">
    <div class="auth-panel__inner">
      <div class="auth-heading">
        <span class="auth-eyebrow">Chào mừng trở lại</span>
        <h1 id="login-title">Đăng nhập</h1>
        <p>Nhập thông tin tài khoản để tiếp tục.</p>
      </div>

      <form class="auth-form" action="<?= e(url('/dang-nhap')) ?>" method="post" data-validate="true" novalidate>
        <?= csrf_field() ?>

        <div class="auth-field">
          <label for="login-email">Email</label>
          <input class="auth-input" id="login-email" name="email" type="email" value="<?= e(old('email')) ?>" autocomplete="email" placeholder="ban@example.com" required data-msg-required="Vui lòng nhập email.">
        </div>

        <div class="auth-field">
          <label for="login-password">Mật khẩu</label>
          <div class="auth-password-wrap">
            <input class="auth-input" id="login-password" name="password" type="password" autocomplete="current-password" placeholder="Nhập mật khẩu" minlength="8" required data-msg-required="Vui lòng nhập mật khẩu.">
            <button class="auth-password-toggle" type="button" aria-label="Hiện mật khẩu" aria-pressed="false" aria-controls="login-password">Hiện</button>
          </div>
        </div>

        <div class="auth-form-options">
          <label class="auth-check">
            <input type="checkbox" name="remember" value="1"<?= old('remember') === '1' ? ' checked' : '' ?>>
            <span>Ghi nhớ đăng nhập</span>
          </label>
          <a class="auth-text-link" href="mailto:<?= e($settings['email']) ?>?subject=Qu%C3%AAn%20m%E1%BA%ADt%20kh%E1%BA%A9u">Quên mật khẩu?</a>
        </div>

        <button class="auth-submit" type="submit">Đăng nhập</button>
      </form>

      <p class="auth-switch">Chưa có tài khoản? <a href="<?= e(url('/dang-ky')) ?>">Đăng ký ngay</a></p>
      <p class="auth-legal">Bằng việc tiếp tục, bạn đồng ý với các điều khoản sử dụng của Verde Sana.</p>
    </div>
  </div>
</div>

<script>
(function () {
  'use strict';
  document.addEventListener('DOMContentLoaded', function () {
    const password = document.getElementById('login-password');
    const toggle = document.querySelector('.auth-password-toggle');
    if (password && toggle) {
      toggle.addEventListener('click', function () {
        const isVisible = password.type === 'text';
        password.type = isVisible ? 'password' : 'text';
        toggle.textContent = isVisible ? 'Hiện' : 'Ẩn';
        toggle.setAttribute('aria-label', isVisible ? 'Hiện mật khẩu' : 'Ẩn mật khẩu');
        toggle.setAttribute('aria-pressed', String(!isVisible));
      });
    }
  });
})();
</script>