<?php
declare(strict_types=1);

$logoPath = (string) ($settings['logo'] ?? 'assets/images/brand/logo-verdesana.png');
$logoFileName = basename($logoPath);
$totalBanners = count($banners);
$nextSortOrder = $totalBanners + 1;
$defaultBannerPreview = asset('assets/images/banners/hero-01-tuoi-ngon.jpg');
?>
<div class="admin-page-head">
  <h1 class="admin-page-title">Quản lý nội dung Trang chủ & Cấu hình</h1>
  <button id="addNewBannerBtn" type="button" class="admin-btn admin-btn--primary">+ Thêm Banner mới</button>
</div>

<div class="r1-admin-stack">
  <!-- KHỐI 1: THÔNG TIN CHUNG & LOGO CÔNG TY -->
  <section class="admin-card" aria-label="Thông tin chung và logo công ty">
    <div class="admin-card-head">
      <h2 class="admin-card-head__title">Thông tin chung & Logo công ty</h2>
    </div>

    <div class="r1-admin-form-body">
      <form id="settingsGeneralForm" action="<?= e(url('/admin/settings')) ?>" method="post" enctype="multipart/form-data" data-validate="true">
        <?= csrf_field() ?>

        <div class="r1-admin-grid-2">
          <div class="r1-admin-field">
            <label class="r1-admin-label" for="companyName">Tên công ty / thương hiệu <span class="form-required">*</span></label>
            <input class="r1-admin-input" type="text" id="companyName" name="company_name" value="<?= e((string) ($settings['company_name'] ?? '')) ?>" required maxlength="150" data-msg-required="Vui lòng nhập tên công ty.">
          </div>

          <div class="r1-admin-field">
            <label class="r1-admin-label" for="companySlogan">Slogan <span class="form-required">*</span></label>
            <input class="r1-admin-input" type="text" id="companySlogan" name="slogan" value="<?= e((string) ($settings['slogan'] ?? '')) ?>" required maxlength="255" data-msg-required="Vui lòng nhập Slogan thương hiệu.">
          </div>

          <div class="r1-admin-field">
            <label class="r1-admin-label" for="companyPhone">Hotline <span class="form-required">*</span></label>
            <input class="r1-admin-input" type="tel" id="companyPhone" name="phone" value="<?= e((string) ($settings['phone'] ?? '')) ?>" required minlength="8" maxlength="30" data-msg-required="Vui lòng nhập số điện thoại Hotline.">
          </div>

          <div class="r1-admin-field">
            <label class="r1-admin-label" for="companyEmail">Email liên hệ <span class="form-required">*</span></label>
            <input class="r1-admin-input" type="email" id="companyEmail" name="email" value="<?= e((string) ($settings['email'] ?? '')) ?>" required maxlength="150" data-msg-required="Vui lòng nhập email liên hệ.">
          </div>

          <div class="r1-admin-field">
            <label class="r1-admin-label" for="companyAddress">Địa chỉ cửa hàng <span class="form-required">*</span></label>
            <input class="r1-admin-input" type="text" id="companyAddress" name="address" value="<?= e((string) ($settings['address'] ?? '')) ?>" required maxlength="500" data-msg-required="Vui lòng nhập địa chỉ cửa hàng.">
          </div>

          <div class="r1-admin-field">
            <label class="r1-admin-label" for="companyHours">Giờ mở cửa <span class="form-required">*</span></label>
            <input class="r1-admin-input" type="text" id="companyHours" name="opening_hours" value="<?= e((string) ($settings['opening_hours'] ?? '')) ?>" required maxlength="150" data-msg-required="Vui lòng nhập giờ mở cửa.">
          </div>
        </div>

        <div class="r1-admin-field">
          <label class="r1-admin-label" for="companyIntro">Giới thiệu ngắn <span class="form-required">*</span></label>
          <textarea class="r1-admin-textarea" id="companyIntro" name="short_intro" rows="3" required minlength="20" maxlength="1000" data-msg-required="Vui lòng nhập mô tả giới thiệu ngắn."><?= e((string) ($settings['short_intro'] ?? '')) ?></textarea>
        </div>

        <div class="r1-admin-field">
          <label class="r1-admin-label" for="companyLogoFile">Logo công ty (Upload trực tiếp lên máy chủ)</label>
          <div class="r1-dropzone" data-upload-zone="true" data-max-mb="1">
            <input class="r1-dropzone__input" type="file" id="companyLogoFile" name="logo_file" accept="image/png,image/jpeg,image/webp,image/svg+xml">
            <div class="r1-dropzone__preview">
              <img src="<?= e(asset($logoPath)) ?>" alt="Logo hiện tại của <?= e((string) ($settings['company_name'] ?? 'Verde Sana')) ?>" width="96" height="96" data-upload-preview="true">
            </div>
            <p class="r1-dropzone__hint">Kéo thả tệp logo vào đây hoặc bấm để chọn ảnh (PNG, SVG, JPG, WebP)</p>
            <p class="r1-dropzone__meta" data-upload-meta="true">Tệp hiện tại: <?= e($logoFileName) ?> • Tối đa 1 MB</p>
            <p class="r1-dropzone__error" data-upload-error="true"></p>
          </div>
        </div>

        <div class="r1-admin-form-actions">
          <button type="submit" class="admin-btn admin-btn--primary">Lưu cấu hình website</button>
          <button type="reset" class="admin-btn admin-btn--info">Khôi phục dữ liệu ban đầu</button>
        </div>
      </form>
    </div>
  </section>

  <!-- KHỐI 2: DANH SÁCH BANNER CAROUSEL -->
  <section class="admin-card" aria-label="Quản lý danh sách Banner Carousel">
    <div class="admin-card-head">
      <h2 class="admin-card-head__title">Quản lý Banner Carousel (<?= $totalBanners ?> Banner)</h2>
      <span class="admin-badge admin-badge--success">Đang hiển thị: <?= (int) $activeBannerCount ?>/<?= $totalBanners ?></span>
    </div>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Thứ tự</th>
            <th>Hình ảnh</th>
            <th>Tiêu đề Banner</th>
            <th>Mô tả ngắn</th>
            <th>Nút bấm (CTA)</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($banners)): ?>
            <tr>
              <td colspan="7" class="r1-empty-row">Chưa có Banner nào. Hãy thêm Banner mới ở biểu mẫu bên dưới.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($banners as $b): ?>
              <?php
                $bid = (int) $b['id'];
                $isActive = (int) ($b['is_active'] ?? 1) === 1;
                $imgUrl = asset((string) $b['image']);
              ?>
              <tr>
                <td><strong><?= (int) $b['sort_order'] ?></strong></td>
                <td>
                  <img class="r1-banner-thumb" src="<?= e($imgUrl) ?>" alt="Ảnh Banner <?= e((string) $b['title']) ?>" width="96" height="54" loading="lazy">
                </td>
                <td><strong><?= e((string) $b['title']) ?></strong></td>
                <td><?= e((string) ($b['description'] ?? '')) ?></td>
                <td>
                  <?= e((string) $b['cta_label']) ?>
                  <br><small style="color:var(--text-muted);"><?= e((string) $b['cta_url']) ?></small>
                </td>
                <td>
                  <?php if ($isActive): ?>
                    <span class="admin-badge admin-badge--success">Hiển thị</span>
                  <?php else: ?>
                    <span class="admin-badge admin-badge--warning">Tạm ẩn</span>
                  <?php endif; ?>
                </td>
                <td>
                  <div class="admin-actions">
                    <button
                      type="button"
                      class="admin-btn admin-btn--info admin-btn--sm"
                      data-edit-banner="true"
                      data-id="<?= $bid ?>"
                      data-order="<?= (int) $b['sort_order'] ?>"
                      data-title="<?= e((string) $b['title']) ?>"
                      data-desc="<?= e((string) ($b['description'] ?? '')) ?>"
                      data-cta="<?= e((string) $b['cta_label']) ?>"
                      data-url="<?= e((string) $b['cta_url']) ?>"
                      data-active="<?= $isActive ? '1' : '0' ?>"
                      data-img="<?= e($imgUrl) ?>"
                    >Sửa</button>

                    <form action="<?= e(url('/admin/settings/banners/' . $bid . '/delete')) ?>" method="post" style="margin:0;">
                      <?= csrf_field() ?>
                      <button
                        type="submit"
                        class="admin-btn admin-btn--danger admin-btn--sm"
                        data-confirm="Bạn có chắc chắn muốn xóa Banner '<?= e((string) $b['title']) ?>'?"
                      >Xóa</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- KHỐI 3: FORM THÊM / SỬA BANNER CAROUSEL -->
  <section id="bannerFormCard" class="admin-card" aria-label="Biểu mẫu thêm hoặc sửa Banner Carousel">
    <div class="admin-card-head">
      <h2 id="bannerFormHeading" class="admin-card-head__title">Thêm Banner Carousel mới</h2>
    </div>

    <div class="r1-admin-form-body">
      <form id="bannerForm" action="<?= e(url('/admin/settings/banners/store')) ?>" method="post" enctype="multipart/form-data" data-validate="true">
        <?= csrf_field() ?>

        <div class="r1-admin-grid-2">
          <div class="r1-admin-field">
            <label class="r1-admin-label" for="bannerTitle">Tiêu đề Banner <span class="form-required">*</span></label>
            <input class="r1-admin-input" type="text" id="bannerTitle" name="title" placeholder="Nhập tiêu đề chính" required maxlength="200" data-msg-required="Vui lòng nhập tiêu đề Banner.">
          </div>

          <div class="r1-admin-field">
            <label class="r1-admin-label" for="bannerCta">Chữ trên nút (CTA) <span class="form-required">*</span></label>
            <input class="r1-admin-input" type="text" id="bannerCta" name="cta_label" placeholder="Ví dụ: Khám phá thực đơn" required maxlength="80" data-msg-required="Vui lòng nhập chữ hiển thị trên nút bấm.">
          </div>

          <div class="r1-admin-field">
            <label class="r1-admin-label" for="bannerUrl">Đường dẫn liên kết <span class="form-required">*</span></label>
            <input class="r1-admin-input" type="text" id="bannerUrl" name="cta_url" placeholder="Ví dụ: /san-pham hoặc /tu-tron-salad" required maxlength="255" data-msg-required="Vui lòng nhập đường dẫn liên kết.">
          </div>

          <div class="r1-admin-grid-2">
            <div class="r1-admin-field">
              <label class="r1-admin-label" for="bannerOrder">Thứ tự hiển thị <span class="form-required">*</span></label>
              <input class="r1-admin-input" type="number" id="bannerOrder" name="sort_order" min="1" max="50" value="<?= (int) $nextSortOrder ?>" required data-msg-required="Vui lòng nhập thứ tự hiển thị.">
            </div>

            <div class="r1-admin-field">
              <label class="r1-admin-label" for="bannerStatus">Trạng thái</label>
              <select class="r1-admin-select" id="bannerStatus" name="is_active">
                <option value="1">Hiển thị</option>
                <option value="0">Tạm ẩn</option>
              </select>
            </div>
          </div>
        </div>

        <div class="r1-admin-field">
          <label class="r1-admin-label" for="bannerDesc">Mô tả ngắn <span class="form-required">*</span></label>
          <textarea class="r1-admin-textarea" id="bannerDesc" name="description" rows="2" placeholder="Nhập mô tả ngắn hiển thị trên slider" required maxlength="500" data-msg-required="Vui lòng nhập mô tả ngắn cho Banner."></textarea>
        </div>

        <div class="r1-admin-field">
          <label class="r1-admin-label" for="bannerImageFile">Hình ảnh Banner <span id="bannerImgRequiredNote" class="form-required">*</span></label>
          <div class="r1-dropzone" data-upload-zone="true" data-max-mb="5">
            <input class="r1-dropzone__input" type="file" id="bannerImageFile" name="banner_image" accept="image/jpeg,image/png,image/webp">
            <div class="r1-dropzone__preview">
              <img id="bannerPreviewImg" src="<?= e($defaultBannerPreview) ?>" alt="Xem trước ảnh Banner Carousel" width="220" height="110" data-upload-preview="true">
            </div>
            <p class="r1-dropzone__hint">Kéo thả ảnh Banner vào đây hoặc bấm để chọn tệp (JPG, PNG, WebP)</p>
            <p id="bannerImageMeta" class="r1-dropzone__meta" data-upload-meta="true">Tỷ lệ đề xuất: 16:7 • Tối đa 5 MB (bắt buộc khi thêm mới, để trống khi sửa nếu giữ ảnh cũ)</p>
            <p class="r1-dropzone__error" data-upload-error="true"></p>
          </div>
        </div>

        <div class="r1-admin-form-actions">
          <button id="bannerSubmitBtn" type="submit" class="admin-btn admin-btn--primary">Thêm Banner mới</button>
          <button id="bannerResetBtn" type="button" class="admin-btn admin-btn--info">Làm mới biểu mẫu</button>
        </div>
      </form>
    </div>
  </section>
</div>

<script>
(function () {
  'use strict';

  const storeUrl = <?= json_encode(url('/admin/settings/banners/store'), JSON_UNESCAPED_SLASHES) ?>;
  const updateBaseUrl = <?= json_encode(url('/admin/settings/banners/'), JSON_UNESCAPED_SLASHES) ?>;
  const defaultPreview = <?= json_encode($defaultBannerPreview, JSON_UNESCAPED_SLASHES) ?>;
  const defaultOrder = <?= (int) $nextSortOrder ?>;

  document.addEventListener('DOMContentLoaded', function () {
    const bannerForm = document.getElementById('bannerForm');
    const bannerHeading = document.getElementById('bannerFormHeading');
    const bannerSubmitBtn = document.getElementById('bannerSubmitBtn');
    const bannerPreview = document.getElementById('bannerPreviewImg');
    const bannerFileInput = document.getElementById('bannerImageFile');
    const bannerImgReq = document.getElementById('bannerImgRequiredNote');
    const bannerCard = document.getElementById('bannerFormCard');

    function switchToCreateMode() {
      bannerForm.action = storeUrl;
      bannerForm.reset();
      document.getElementById('bannerOrder').value = String(defaultOrder);
      document.getElementById('bannerStatus').value = '1';
      if (bannerPreview) bannerPreview.src = defaultPreview;
      if (bannerFileInput) bannerFileInput.value = '';
      if (bannerHeading) bannerHeading.textContent = 'Thêm Banner Carousel mới';
      if (bannerSubmitBtn) bannerSubmitBtn.textContent = 'Thêm Banner mới';
      if (bannerImgReq) bannerImgReq.hidden = false;
    }

    document.querySelectorAll('[data-edit-banner]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const d = btn.dataset;
        bannerForm.action = updateBaseUrl + d.id + '/update';
        document.getElementById('bannerOrder').value = d.order || '1';
        document.getElementById('bannerTitle').value = d.title || '';
        document.getElementById('bannerDesc').value = d.desc || '';
        document.getElementById('bannerCta').value = d.cta || '';
        document.getElementById('bannerUrl').value = d.url || '';
        document.getElementById('bannerStatus').value = d.active || '1';
        if (bannerPreview && d.img) bannerPreview.src = d.img;
        if (bannerFileInput) bannerFileInput.value = '';
        if (bannerHeading) bannerHeading.textContent = 'Chỉnh sửa Banner: ' + (d.title || '');
        if (bannerSubmitBtn) bannerSubmitBtn.textContent = 'Lưu cập nhật Banner';
        if (bannerImgReq) bannerImgReq.hidden = true;
        if (bannerCard) bannerCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    });

    const addNewBtn = document.getElementById('addNewBannerBtn');
    if (addNewBtn) {
      addNewBtn.addEventListener('click', function () {
        switchToCreateMode();
        if (bannerCard) bannerCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
        document.getElementById('bannerTitle').focus();
      });
    }

    const resetBtn = document.getElementById('bannerResetBtn');
    if (resetBtn) {
      resetBtn.addEventListener('click', switchToCreateMode);
    }
  });
})();
</script>