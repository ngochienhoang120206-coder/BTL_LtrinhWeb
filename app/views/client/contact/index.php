<?php
declare(strict_types=1);

$phoneDisplay = (string) ($settings['phone'] ?? '028 3868 9999');
$phoneHref = preg_replace('/[^0-9+]/', '', $phoneDisplay) ?: '02838689999';
$emailDisplay = (string) ($settings['email'] ?? 'lienhe@verdesana.vn');
$addressDisplay = (string) ($settings['address'] ?? '268 Lý Thường Kiệt, Quận 10, TP. Hồ Chí Minh');
$hoursDisplay = (string) ($settings['opening_hours'] ?? '08:00 – 20:00 (Thứ Hai – Chủ Nhật)');

$defaultName = old('full_name', (string) ($prefillUser['name'] ?? ''));
$defaultEmail = old('email', (string) ($prefillUser['email'] ?? ''));
$defaultPhone = old('phone', (string) ($prefillUser['phone'] ?? ''));
$mapQuery = rawurlencode($addressDisplay);
?>
<!-- 1. Tiêu đề đầu trang -->
<section class="contact-hero">
  <div class="container">
    <span class="r1-eyebrow">Kết nối cùng Verde Sana</span>
    <h1 class="contact-hero__title">Liên hệ với chúng tôi</h1>
    <p class="contact-hero__desc">Verde Sana luôn sẵn sàng lắng nghe góp ý, câu hỏi và nhu cầu đặt món của bạn. Hãy gửi thông tin qua biểu mẫu liên hệ, chúng tôi sẽ tiếp nhận và phản hồi trong thời gian phù hợp.</p>
  </div>
</section>

<!-- 2. Thông tin liên hệ & Biểu mẫu gửi liên hệ -->
<section class="r1-section">
  <div class="container">
    <div class="contact-layout">
      <!-- Cột thông tin cửa hàng -->
      <div class="contact-info-card">
        <h2 class="r1-section-title">Thông tin liên hệ</h2>
        <p class="r1-section-desc">Ghé trực tiếp cửa hàng hoặc liên hệ qua hotline và email chính thức của <?= e($settings['company_name'] ?? 'Công ty TNHH Verde Sana') ?>.</p>

        <ul class="contact-info-list">
          <li class="contact-info-item">
            <span class="contact-info-item__label">Địa chỉ cửa hàng</span>
            <p class="contact-info-item__value"><?= e($addressDisplay) ?></p>
          </li>
          <li class="contact-info-item">
            <span class="contact-info-item__label">Hotline hỗ trợ</span>
            <p class="contact-info-item__value"><a href="tel:<?= e($phoneHref) ?>"><?= e($phoneDisplay) ?></a></p>
          </li>
          <li class="contact-info-item">
            <span class="contact-info-item__label">Email tiếp nhận</span>
            <p class="contact-info-item__value"><a href="mailto:<?= e($emailDisplay) ?>"><?= e($emailDisplay) ?></a></p>
          </li>
          <li class="contact-info-item">
            <span class="contact-info-item__label">Giờ mở cửa</span>
            <p class="contact-info-item__value"><?= e($hoursDisplay) ?></p>
          </li>
        </ul>
      </div>

      <!-- Cột biểu mẫu liên hệ -->
      <div id="contactFormBox" class="contact-form-card">
        <h2 class="r1-section-title">Gửi tin nhắn cho Verde Sana</h2>
        <p class="r1-section-desc">Các trường có dấu <span class="form-required">*</span> là thông tin bắt buộc.</p>

        <form id="contactForm" action="<?= e(url('/lien-he')) ?>" method="post" data-validate="true" style="margin-top: 20px;">
          <?= csrf_field() ?>

          <div class="r1-form-row">
            <div class="form-group">
              <label class="form-label" for="contactFullName">Họ và tên <span class="form-required">*</span></label>
              <input class="form-control" type="text" id="contactFullName" name="full_name" value="<?= e($defaultName) ?>" placeholder="Nhập họ và tên của bạn" required minlength="2" maxlength="100" data-msg-required="Vui lòng nhập họ và tên của bạn.">
            </div>

            <div class="form-group">
              <label class="form-label" for="contactEmail">Email <span class="form-required">*</span></label>
              <input class="form-control" type="email" id="contactEmail" name="email" value="<?= e($defaultEmail) ?>" placeholder="Nhập địa chỉ email" required maxlength="150" data-msg-required="Vui lòng nhập địa chỉ email.">
            </div>
          </div>

          <div class="r1-form-row">
            <div class="form-group">
              <label class="form-label" for="contactPhone">Số điện thoại <span class="form-required">*</span></label>
              <input class="form-control" type="tel" id="contactPhone" name="phone" value="<?= e($defaultPhone) ?>" placeholder="Nhập số điện thoại" required data-rule="phone" data-msg-required="Vui lòng nhập số điện thoại liên hệ.">
            </div>

            <div class="form-group">
              <label class="form-label" for="contactSubject">Chủ đề <span class="form-required">*</span></label>
              <input class="form-control" type="text" id="contactSubject" name="subject" value="<?= e(old('subject')) ?>" placeholder="Nhập chủ đề liên hệ" required minlength="3" maxlength="200" data-msg-required="Vui lòng nhập chủ đề liên hệ.">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="contactMessage">Nội dung <span class="form-required">*</span></label>
            <textarea class="form-control" id="contactMessage" name="message" rows="5" placeholder="Nhập nội dung cần gửi" required minlength="10" maxlength="2000" data-msg-required="Vui lòng nhập nội dung cần gửi."><?= e(old('message')) ?></textarea>
          </div>

          <button type="submit" class="btn btn--primary">Gửi liên hệ</button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- 3. Đặt tiệc / Đặt hàng doanh nghiệp -->
<section class="r1-section r1-section--soft">
  <div class="container">
    <div class="catering-box">
      <div class="catering-box__body">
        <span class="r1-eyebrow">Dịch vụ doanh nghiệp</span>
        <h2 class="r1-section-title">Đặt món cho nhóm hoặc doanh nghiệp</h2>
        <p class="r1-section-desc">Bạn cần chuẩn bị Salad hoặc thức uống cho buổi họp, sự kiện hay nhóm làm việc? Hãy gửi số lượng dự kiến, thời gian và yêu cầu để Verde Sana có thể tiếp nhận thông tin.</p>
        <div style="margin-top: 8px;">
          <button id="cateringPrefillBtn" type="button" class="btn btn--accent">Gửi yêu cầu đặt tiệc</button>
        </div>
      </div>
      <div class="catering-box__media">
        <img src="<?= e(asset('assets/images/banners/contact-catering.jpg')) ?>" alt="Dịch vụ đặt tiệc Salad và nước ép lạnh cho nhóm và doanh nghiệp của Verde Sana" width="800" height="520" loading="lazy">
      </div>
    </div>
  </div>
</section>

<!-- 4. Bản đồ nhúng -->
<section class="r1-section">
  <div class="container">
    <div class="r1-section-head">
      <div>
        <span class="r1-eyebrow">Vị trí cửa hàng</span>
        <h2 class="r1-section-title">Bản đồ chỉ đường đến Verde Sana</h2>
        <p class="r1-section-desc"><?= e($addressDisplay) ?> — Mở cửa <?= e($hoursDisplay) ?>.</p>
      </div>
    </div>

    <div class="contact-map-frame">
      <iframe
        title="Bản đồ vị trí <?= e($settings['company_name'] ?? 'Công ty TNHH Verde Sana') ?>"
        src="https://www.google.com/maps?q=<?= e($mapQuery) ?>&output=embed"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        allowfullscreen>
      </iframe>
    </div>
  </div>
</section>

<script>
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    const cateringBtn = document.getElementById('cateringPrefillBtn');
    const subjectInput = document.getElementById('contactSubject');
    const messageInput = document.getElementById('contactMessage');

    if (cateringBtn && subjectInput && messageInput) {
      cateringBtn.addEventListener('click', function () {
        subjectInput.value = 'Yêu cầu đặt tiệc nhóm / doanh nghiệp';
        if (messageInput.value.trim() === '') {
          messageInput.value = 'Số lượng phần dự kiến: ...\nThời gian giao hàng: ...\nYêu cầu món ăn / thức uống: ';
        }
        const formBox = document.getElementById('contactFormBox');
        if (formBox) {
          formBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        subjectInput.focus();
      });
    }
  });
})();
</script>