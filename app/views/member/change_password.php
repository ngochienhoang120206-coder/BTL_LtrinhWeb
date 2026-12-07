<?php
declare(strict_types=1);

$avatarPath = !empty($user['avatar']) ? (string) $user['avatar'] : 'assets/images/avatars/avatar-default.png';
$avatarUrl = asset($avatarPath);
?>
<div class="container member-container">
  <nav class="member-breadcrumb" aria-label="Đường dẫn">
    <a href="<?= e(url('/')) ?>">Trang chủ</a>
    <span aria-hidden="true">/</span>
    <a href="<?= e(url('/tai-khoan/ho-so')) ?>">Hồ sơ cá nhân</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">Đổi mật khẩu</span>
  </nav>

  <div class="member-page-head">
    <div>
      <p class="member-eyebrow">Bảo mật tài khoản</p>
      <h1>Đổi mật khẩu</h1>
      <p class="member-lead">Cập nhật mật khẩu để bảo vệ tài khoản và lịch sử đơn hàng của bạn.</p>
    </div>
    <a href="<?= e(url('/tai-khoan/ho-so')) ?>" class="btn btn--outline">Quay lại hồ sơ</a>
  </div>

  <div class="member-layout">
    <!-- Cột trái: Sidebar tài khoản -->
    <aside class="member-card member-sidebar" aria-label="Điều hướng tài khoản thành viên">
      <div class="member-profile-summary">
        <img class="member-avatar-thumb" src="<?= e($avatarUrl) ?>" alt="Ảnh đại diện thành viên <?= e($user['name']) ?>" width="52" height="52">
        <div>
          <span class="member-profile-summary__name"><?= e($user['name']) ?></span>
          <span class="member-profile-summary__email"><?= e($user['email']) ?></span>
        </div>
      </div>

      <nav class="member-nav" aria-label="Các mục tài khoản">
        <a class="member-nav__link" href="<?= e(url('/tai-khoan/ho-so')) ?>">Hồ sơ cá nhân</a>
        <a class="member-nav__link" href="<?= e(url('/tai-khoan/don-hang')) ?>">Lịch sử đơn hàng</a>
        <a class="member-nav__link is-current" href="<?= e(url('/tai-khoan/doi-mat-khau')) ?>" aria-current="page">Đổi mật khẩu</a>
        <form action="<?= e(url('/dang-xuat')) ?>" method="post" style="margin:0;">
          <?= csrf_field() ?>
          <button type="submit" class="member-nav__link member-nav__link--danger" style="width:100%;border:0;background:transparent;text-align:left;cursor:pointer;font-family:inherit;">Đăng xuất</button>
        </form>
      </nav>
    </aside>

    <!-- Cột phải: Biểu mẫu Đổi mật khẩu -->
    <section class="member-card" aria-labelledby="changePasswordTitle">
      <div class="member-card__head">
        <div>
          <h2 id="changePasswordTitle" class="member-card__title">Thiết lập mật khẩu mới</h2>
          <p class="member-card__desc">Mật khẩu mới cần có tối thiểu 8 ký tự để đảm bảo an toàn.</p>
        </div>
      </div>

      <div class="member-card__body">
        <form id="changePasswordForm" action="<?= e(url('/tai-khoan/doi-mat-khau')) ?>" method="post" data-validate="true">
          <?= csrf_field() ?>

          <div class="member-field">
            <label class="member-label" for="currentPassword">Mật khẩu hiện tại <span class="member-required">*</span></label>
            <div class="member-pass-wrap">
              <input class="member-input" type="password" id="currentPassword" name="current_password" placeholder="Nhập mật khẩu hiện tại" required autocomplete="current-password" data-msg-required="Vui lòng nhập mật khẩu hiện tại.">
              <button class="member-pass-toggle" type="button" data-toggle-pass="currentPassword" aria-label="Hiện mật khẩu hiện tại" aria-pressed="false" aria-controls="currentPassword">Hiện</button>
            </div>
          </div>

          <div class="member-field">
            <label class="member-label" for="newPassword">Mật khẩu mới <span class="member-required">*</span></label>
            <div class="member-pass-wrap">
              <input class="member-input" type="password" id="newPassword" name="new_password" placeholder="Nhập mật khẩu mới (tối thiểu 8 ký tự)" required minlength="8" maxlength="64" autocomplete="new-password" data-msg-required="Vui lòng nhập mật khẩu mới.">
              <button class="member-pass-toggle" type="button" data-toggle-pass="newPassword" aria-label="Hiện mật khẩu mới" aria-pressed="false" aria-controls="newPassword">Hiện</button>
            </div>
          </div>

          <div class="member-field">
            <label class="member-label" for="confirmNewPassword">Xác nhận mật khẩu mới <span class="member-required">*</span></label>
            <div class="member-pass-wrap">
              <input class="member-input" type="password" id="confirmNewPassword" name="confirm_password" placeholder="Nhập lại mật khẩu mới" required minlength="8" maxlength="64" data-match="#newPassword" autocomplete="new-password" data-msg-required="Vui lòng nhập lại mật khẩu mới.">
              <button class="member-pass-toggle" type="button" data-toggle-pass="confirmNewPassword" aria-label="Hiện xác nhận mật khẩu mới" aria-pressed="false" aria-controls="confirmNewPassword">Hiện</button>
            </div>
          </div>

          <div class="member-form-actions">
            <button type="submit" class="btn btn--primary">Cập nhật mật khẩu</button>
            <button id="resetPasswordFormBtn" type="reset" class="btn btn--outline">Nhập lại</button>
          </div>
        </form>

        <div class="member-security-tips">
          <h3 class="member-security-tips__title">Gợi ý đặt mật khẩu an toàn</h3>
          <ul>
            <li>Sử dụng tối thiểu 8 ký tự, kết hợp chữ hoa, chữ thường và chữ số.</li>
            <li>Tránh dùng ngày sinh, số điện thoại hoặc mật khẩu trùng với các dịch vụ khác.</li>
            <li>Nên thay đổi mật khẩu định kỳ nếu bạn đăng nhập trên thiết bị dùng chung.</li>
          </ul>
        </div>
      </div>
    </section>
  </div>
</div>

<script>
(function () {
  'use strict';
  document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('changePasswordForm');
    const resetBtn = document.getElementById('resetPasswordFormBtn');

    document.querySelectorAll('[data-toggle-pass]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const targetId = btn.getAttribute('data-toggle-pass');
        const input = targetId ? document.getElementById(targetId) : null;
        if (!input) return;
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        btn.textContent = isHidden ? 'Ẩn' : 'Hiện';
        btn.setAttribute('aria-pressed', String(isHidden));
      });
    });

    if (resetBtn && form) {
      resetBtn.addEventListener('click', function () {
        document.querySelectorAll('[data-toggle-pass]').forEach(function (btn) {
          const input = document.getElementById(btn.getAttribute('data-toggle-pass'));
          if (input) input.type = 'password';
          btn.textContent = 'Hiện';
          btn.setAttribute('aria-pressed', 'false');
        });
        form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
        form.querySelectorAll('.form-error').forEach(function (el) { el.remove(); });
      });
    }
  });
})();
</script>