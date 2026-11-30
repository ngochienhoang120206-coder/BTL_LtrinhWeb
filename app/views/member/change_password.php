<main class="c5r4-page">
    <div class="c5r4-container c5r4-container--narrow">
        <header class="c5r4-page__heading">
            <p class="c5r4-eyebrow">Bảo mật tài khoản</p>
            <h1>Đổi mật khẩu</h1>
            <p>Vui lòng nhập mật khẩu hiện tại trước khi thiết lập mật khẩu mới.</p>
        </header>

        <?php if (!empty($flash)): ?>
            <div class="c5r4-alert c5r4-alert--<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <section class="c5r4-card">
            <form action="<?= e(BASE_URL) ?>/tai-khoan/doi-mat-khau" method="post" data-validate="true" class="c5r4-form">
                <?= Csrf::field() ?>
                <div class="c5r4-field c5r4-field--full">
                    <label for="current-password">Mật khẩu hiện tại <span aria-hidden="true">*</span></label>
                    <input id="current-password" name="current_password" type="password" required autocomplete="current-password">
                </div>
                <div class="c5r4-field c5r4-field--full">
                    <label for="new-password">Mật khẩu mới <span aria-hidden="true">*</span></label>
                    <input id="new-password" name="new_password" type="password" minlength="8" maxlength="72" required autocomplete="new-password" aria-describedby="password-help">
                    <small id="password-help">Sử dụng từ 8 đến 72 ký tự.</small>
                </div>
                <div class="c5r4-field c5r4-field--full">
                    <label for="confirm-password">Xác nhận mật khẩu mới <span aria-hidden="true">*</span></label>
                    <input id="confirm-password" name="confirm_password" type="password" minlength="8" maxlength="72" data-match="#new-password" required autocomplete="new-password">
                </div>
                <div class="c5r4-form__actions">
                    <button class="c5r4-button c5r4-button--primary" type="submit">Cập nhật mật khẩu</button>
                    <a class="c5r4-button c5r4-button--ghost" href="<?= e(BASE_URL) ?>/tai-khoan/ho-so">Quay lại hồ sơ</a>
                </div>
            </form>
        </section>
    </div>
</main>
