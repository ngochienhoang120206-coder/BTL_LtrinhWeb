<?php
declare(strict_types=1);

$avatarPath = !empty($user['avatar']) ? (string) $user['avatar'] : 'assets/images/avatars/avatar-default.png';
$avatarUrl = asset($avatarPath);
?>
<div class="container member-container">
  <nav class="member-breadcrumb" aria-label="Đường dẫn">
    <a href="<?= e(url('/')) ?>">Trang chủ</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">Hồ sơ cá nhân</span>
  </nav>

  <div class="member-page-head">
    <div>
      <p class="member-eyebrow">Khu vực thành viên</p>
      <h1>Hồ sơ cá nhân</h1>
      <p class="member-lead">Cập nhật thông tin cá nhân, ảnh đại diện và địa chỉ giao hàng mặc định.</p>
    </div>
    <a href="<?= e(url('/san-pham')) ?>" class="btn btn--outline">Khám phá thực đơn</a>
  </div>

  <div class="member-layout">
    <!-- Cột trái: Sidebar tài khoản -->
    <aside class="member-card member-sidebar" aria-label="Điều hướng tài khoản thành viên">
      <div class="member-profile-summary">
        <img id="sidebarAvatarImg" class="member-avatar-thumb" src="<?= e($avatarUrl) ?>" alt="Ảnh đại diện thành viên <?= e($user['name']) ?>" width="52" height="52">
        <div>
          <span id="sidebarMemberName" class="member-profile-summary__name"><?= e($user['name']) ?></span>
          <span id="sidebarMemberEmail" class="member-profile-summary__email"><?= e($user['email']) ?></span>
        </div>
      </div>

      <nav class="member-nav" aria-label="Các mục tài khoản">
        <a class="member-nav__link is-current" href="<?= e(url('/tai-khoan/ho-so')) ?>" aria-current="page">Hồ sơ cá nhân</a>
        <a class="member-nav__link" href="<?= e(url('/tai-khoan/don-hang')) ?>">Lịch sử đơn hàng</a>
        <a class="member-nav__link" href="<?= e(url('/tai-khoan/doi-mat-khau')) ?>">Đổi mật khẩu</a>
        <form action="<?= e(url('/dang-xuat')) ?>" method="post" style="margin:0;">
          <?= csrf_field() ?>
          <button type="submit" class="member-nav__link member-nav__link--danger" style="width:100%;border:0;background:transparent;text-align:left;cursor:pointer;font-family:inherit;">Đăng xuất</button>
        </form>
      </nav>
    </aside>

    <!-- Cột phải: Upload Avatar & Form cập nhật thông tin -->
    <div class="member-stack">
      <!-- Khối 1: Kéo-thả Upload Avatar -->
      <section class="member-card" aria-labelledby="avatarSectionTitle">
        <div class="member-card__head">
          <div>
            <h2 id="avatarSectionTitle" class="member-card__title">Ảnh đại diện</h2>
            <p class="member-card__desc">Hỗ trợ kéo thả ảnh JPG, PNG hoặc WEBP với dung lượng tối đa 5 MB.</p>
          </div>
        </div>

        <div class="member-card__body">
          <form id="avatarUploadForm" action="<?= e(url('/tai-khoan/ho-so/avatar')) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="member-avatar-panel">
              <div class="member-avatar-showcase">
                <img id="mainAvatarPreview" class="member-avatar-large" src="<?= e($avatarUrl) ?>" alt="Ảnh đại diện hiện tại của <?= e($user['name']) ?>" width="120" height="120">
                <button id="chooseAvatarBtn" type="button" class="btn btn--outline">Thay đổi ảnh đại diện</button>
              </div>

              <div>
                <label class="member-label" for="avatarFileInput">Tải lên ảnh đại diện mới</label>
                <div id="avatarDropzone" class="member-dropzone" data-upload-zone="true" data-max-mb="5" data-upload-sync="#mainAvatarPreview, #sidebarAvatarImg">
                  <input class="member-dropzone__input" type="file" id="avatarFileInput" name="avatar" accept="image/jpeg,image/png,image/webp">
                  <div class="member-dropzone__preview">
                    <img src="<?= e($avatarUrl) ?>" alt="Xem trước ảnh đại diện" width="72" height="72" data-upload-preview="true">
                  </div>
                  <p class="member-dropzone__title">Kéo thả ảnh vào khung này hoặc bấm để chọn tệp</p>
                  <p class="member-dropzone__meta" data-upload-meta="true">Định dạng: JPG, PNG, WEBP • Dung lượng tối đa 5 MB</p>
                  <p class="member-dropzone__error" role="alert" data-upload-error="true"></p>
                </div>

                <div class="member-avatar-actions">
                  <button type="submit" class="btn btn--primary">Lưu ảnh đại diện</button>
                  <button type="submit" name="reset_default" value="1" class="btn btn--outline" formnovalidate>Dùng ảnh mặc định</button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </section>

      <!-- Khối 2: Biểu mẫu thông tin cá nhân & Địa chỉ mặc định -->
      <section id="thong-tin" class="member-card" aria-labelledby="profileFormTitle">
        <div class="member-card__head">
          <div>
            <h2 id="profileFormTitle" class="member-card__title">Thông tin cá nhân & Địa chỉ mặc định</h2>
            <p class="member-card__desc">Mã thành viên: <strong><?= e($user['user_code']) ?></strong> • Các trường có dấu <span class="member-required">*</span> là bắt buộc.</p>
          </div>
        </div>

        <div class="member-card__body">
          <form id="profileForm" action="<?= e(url('/tai-khoan/ho-so')) ?>" method="post" data-validate="true">
            <?= csrf_field() ?>
            <div class="member-form-grid">
              <div class="member-field">
                <label class="member-label" for="profileFullName">Họ và tên <span class="member-required">*</span></label>
                <input class="member-input" type="text" id="profileFullName" name="name" value="<?= e(old('name', (string) $user['name'])) ?>" placeholder="Nhập họ và tên" required minlength="2" maxlength="100" autocomplete="name" data-msg-required="Vui lòng nhập họ và tên.">
              </div>

              <div class="member-field">
                <label class="member-label" for="profileEmail">Email <span class="member-required">*</span></label>
                <input class="member-input" type="email" id="profileEmail" name="email" value="<?= e(old('email', (string) $user['email'])) ?>" placeholder="Nhập địa chỉ email" required maxlength="150" autocomplete="email" data-msg-required="Vui lòng nhập địa chỉ email.">
              </div>

              <div class="member-field">
                <label class="member-label" for="profilePhone">Số điện thoại <span class="member-required">*</span></label>
                <input class="member-input" type="tel" id="profilePhone" name="phone" value="<?= e(old('phone', (string) ($user['phone'] ?? ''))) ?>" placeholder="Nhập số điện thoại (10 chữ số)" required data-rule="phone" autocomplete="tel" data-msg-required="Vui lòng nhập số điện thoại.">
              </div>

              <div class="member-field">
                <label class="member-label" for="profileCity">Tỉnh / Thành phố <span class="member-required">*</span></label>
                <input class="member-input" type="text" id="profileCity" name="address_city" value="<?= e(old('address_city', (string) ($user['address_city'] ?? 'TP. Hồ Chí Minh'))) ?>" placeholder="Nhập tỉnh hoặc thành phố" required maxlength="100" data-msg-required="Vui lòng nhập tỉnh/thành phố.">
              </div>

              <div class="member-field">
                <label class="member-label" for="profileWard">Phường / Xã / Quận</label>
                <input class="member-input" type="text" id="profileWard" name="address_ward" value="<?= e(old('address_ward', (string) ($user['address_ward'] ?? ''))) ?>" placeholder="Ví dụ: Phường Cầu Ông Lãnh, Quận 1" maxlength="100">
              </div>

              <div class="member-field">
                <label class="member-label" for="profileStreet">Số nhà, tên đường <span class="member-required">*</span></label>
                <input class="member-input" type="text" id="profileStreet" name="address_street" value="<?= e(old('address_street', (string) ($user['address_street'] ?? ''))) ?>" placeholder="Ví dụ: 45 Trần Hưng Đạo" required minlength="4" maxlength="150" autocomplete="address-line1" data-msg-required="Vui lòng nhập số nhà, tên đường giao hàng mặc định.">
              </div>
            </div>
            <p class="member-hint">Địa chỉ này sẽ được tự động điền sẵn ở bước Thanh toán đơn hàng.</p>

            <div class="member-form-actions">
              <button type="submit" class="btn btn--primary">Cập nhật hồ sơ</button>
              <button type="reset" class="btn btn--outline">Khôi phục thông tin</button>
            </div>
          </form>
        </div>
      </section>
    </div>
  </div>
</div>

<script>
(function () {
  'use strict';
  document.addEventListener('DOMContentLoaded', function () {
    const chooseAvatarBtn = document.getElementById('chooseAvatarBtn');
    const avatarInput = document.getElementById('avatarFileInput');
    if (chooseAvatarBtn && avatarInput) {
      chooseAvatarBtn.addEventListener('click', function () {
        avatarInput.click();
      });
    }
  });
})();
</script>