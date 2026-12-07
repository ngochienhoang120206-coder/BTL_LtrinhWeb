<?php
declare(strict_types=1);
$settings = SettingModel::getSettings();
?>
<div class="auth-shell auth-shell--register">
  <aside class="auth-banner" aria-label="Thông điệp thương hiệu Verde Sana">
    <div class="auth-banner__copy">
      <span class="auth-eyebrow">Thành viên Verde Sana</span>
      <h2 class="auth-banner__title">Bắt đầu hành trình ăn xanh cùng Verde Sana</h2>
      <p class="auth-banner__desc">Tạo tài khoản miễn phí để tự do phối hợp tô Salad theo khẩu vị riêng, đặt nước ép lạnh nguyên chất và quản lý đơn hàng thuận tiện.</p>
    </div>
    <p class="auth-banner__note"><?= e($settings['address']) ?> • <?= e($settings['opening_hours']) ?></p>
  </aside>

  <div class="auth-panel">
    <div class="auth-panel__inner">
      <div class="auth-heading">
        <span class="auth-eyebrow">Tài khoản mới</span>
        <h1 id="register-title">Tạo tài khoản</h1>
        <p>Đăng ký để cùng chúng tôi sống xanh mỗi ngày.</p>
      </div>

      <form class="auth-form" action="<?= e(url('/dang-ky')) ?>" method="post" data-validate="true" novalidate>
        <?= csrf_field() ?>

        <div class="auth-field">
          <label for="register-name">Họ và tên</label>
          <input class="auth-input" id="register-name" name="name" type="text" value="<?= e(old('name')) ?>" autocomplete="name" placeholder="Nguyễn Văn An" minlength="2" maxlength="100" required data-msg-required="Vui lòng nhập họ và tên.">
        </div>

        <div class="auth-field">
          <label for="register-email">Email</label>
          <input class="auth-input" id="register-email" name="email" type="email" value="<?= e(old('email')) ?>" autocomplete="email" placeholder="ban@example.com" maxlength="150" required data-msg-required="Vui lòng nhập email.">
        </div>

        <div class="auth-field">
          <label for="register-phone">Số điện thoại</label>
          <input class="auth-input" id="register-phone" name="phone" type="tel" value="<?= e(old('phone')) ?>" inputmode="tel" autocomplete="tel" placeholder="0901234567" data-rule="phone" required data-msg-required="Vui lòng nhập số điện thoại.">
        </div>

        <div class="auth-field">
          <label for="register-password">Mật khẩu</label>
          <input class="auth-input" id="register-password" name="password" type="password" autocomplete="new-password" placeholder="Tối thiểu 8 ký tự" minlength="8" maxlength="64" required data-msg-required="Vui lòng tạo mật khẩu.">
        </div>

        <div class="auth-field">
          <label for="register-confirm-password">Xác nhận mật khẩu</label>
          <input class="auth-input" id="register-confirm-password" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Nhập lại mật khẩu" minlength="8" maxlength="64" data-match="#register-password" required data-msg-required="Vui lòng xác nhận mật khẩu.">
        </div>

        <div class="auth-terms">
          <label class="auth-check" for="register-terms">
            <input id="register-terms" type="checkbox" name="terms" value="1" required aria-describedby="terms-error">
            <span>Tôi đồng ý với điều khoản sử dụng và chính sách bảo mật.</span>
          </label>
          <span class="form-error" id="terms-error" hidden>Vui lòng đồng ý với điều khoản để tiếp tục.</span>
        </div>

        <button class="auth-submit" type="submit">Tạo tài khoản</button>
      </form>

      <p class="auth-switch">Đã có tài khoản? <a href="<?= e(url('/dang-nhap')) ?>">Đăng nhập</a></p>
      <p class="auth-legal">Thông tin của bạn được sử dụng để hỗ trợ trải nghiệm thành viên Verde Sana.</p>
    </div>
  </div>
</div>

<script>
(function () {
  'use strict';
  document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.auth-form');
    const terms = document.getElementById('register-terms');
    const termsError = document.getElementById('terms-error');

    function updateTermsError() {
      if (!terms || !termsError) return;
      const hasError = !terms.checked;
      termsError.hidden = !hasError;
      terms.setAttribute('aria-invalid', String(hasError));
    }

    if (terms) {
      terms.addEventListener('change', updateTermsError);
    }

    if (form && terms) {
      form.addEventListener('submit', function (event) {
        if (!terms.checked) {
          event.preventDefault();
          updateTermsError();
          if (!form.querySelector('.is-invalid')) {
            terms.focus();
          }
        }
      });
    }
  });
})();
</script>