<?php
$avatarPath = (string) ($profile['avatar'] ?? '');
if ($avatarPath === '' || strpos($avatarPath, 'uploads/') !== 0) {
    $avatarPath = 'assets/images/avatars/avatar-default.png';
}
$avatarUrl = BASE_URL . '/' . ltrim($avatarPath, '/');
?>
<main class="c5r4-page">
    <div class="c5r4-container">
        <header class="c5r4-page__heading">
            <p class="c5r4-eyebrow">Tài khoản thành viên</p>
            <h1>Hồ sơ cá nhân</h1>
            <p>Cập nhật thông tin liên hệ và địa chỉ giao hàng mặc định của bạn.</p>
        </header>

        <?php if (!empty($flash)): ?>
            <div class="c5r4-alert c5r4-alert--<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <div class="c5r4-profile-grid">
            <section class="c5r4-card c5r4-profile-card" aria-labelledby="avatar-heading">
                <h2 id="avatar-heading">Ảnh đại diện</h2>
                <img class="c5r4-avatar" src="<?= e($avatarUrl) ?>" alt="Ảnh đại diện của <?= e($profile['name']) ?>" width="144" height="144">
                <form action="<?= e(BASE_URL) ?>/tai-khoan/ho-so/avatar" method="post" enctype="multipart/form-data" data-validate="true">
                    <?= Csrf::field() ?>
                    <div class="c5r4-upload" data-upload-zone data-max-kb="2048" data-upload-allowed="image/jpeg,image/png,image/webp">
                        <label for="avatar">Chọn ảnh mới (JPG, PNG hoặc WebP)</label>
                        <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" required>
                        <img class="c5r4-upload__preview" src="<?= e($avatarUrl) ?>" alt="Xem trước ảnh đại diện" data-upload-preview width="112" height="112">
                        <p class="c5r4-upload__meta" data-upload-meta>Ảnh tối đa 2 MB.</p>
                        <p class="c5r4-field-error" data-upload-error aria-live="polite"></p>
                    </div>
                    <button class="c5r4-button c5r4-button--primary" type="submit">Cập nhật ảnh đại diện</button>
                </form>
            </section>

            <section class="c5r4-card" aria-labelledby="profile-heading">
                <div class="c5r4-card__heading">
                    <div>
                        <h2 id="profile-heading">Thông tin thành viên</h2>
                        <p>Các trường có dấu * là bắt buộc.</p>
                    </div>
                    <a class="c5r4-text-link" href="<?= e(BASE_URL) ?>/tai-khoan/doi-mat-khau">Đổi mật khẩu</a>
                </div>

                <form action="<?= e(BASE_URL) ?>/tai-khoan/ho-so" method="post" data-validate="true" class="c5r4-form">
                    <?= Csrf::field() ?>
                    <div class="c5r4-field">
                        <label for="profile-name">Họ và tên <span aria-hidden="true">*</span></label>
                        <input id="profile-name" name="name" type="text" minlength="2" maxlength="100" value="<?= e($profile['name']) ?>" required autocomplete="name">
                    </div>
                    <div class="c5r4-field">
                        <label for="profile-email">Email</label>
                        <input id="profile-email" type="email" value="<?= e($profile['email']) ?>" readonly aria-describedby="email-note">
                        <small id="email-note">Email đăng nhập hiện không thể thay đổi tại đây.</small>
                    </div>
                    <div class="c5r4-field">
                        <label for="profile-phone">Số điện thoại <span aria-hidden="true">*</span></label>
                        <input id="profile-phone" name="phone" type="tel" value="<?= e($profile['phone'] ?? '') ?>" maxlength="13" data-rule="phone" required autocomplete="tel" placeholder="0901234567">
                    </div>
                    <div class="c5r4-field c5r4-field--full">
                        <label for="profile-address">Địa chỉ giao hàng mặc định</label>
                        <textarea id="profile-address" name="address" rows="3" maxlength="500" autocomplete="street-address" placeholder="Nhập số nhà, đường, phường/xã, quận/huyện..."><?= e($profile['address'] ?? '') ?></textarea>
                    </div>
                    <div class="c5r4-form__actions">
                        <button class="c5r4-button c5r4-button--primary" type="submit">Lưu thay đổi</button>
                        <a class="c5r4-button c5r4-button--ghost" href="<?= e(BASE_URL) ?>/">Quay lại trang chủ</a>
                    </div>
                </form>
            </section>
        </div>
    </div>
</main>
