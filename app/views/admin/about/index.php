<?php
declare(strict_types=1);

$aboutTitle = (string) ($about['title'] ?? 'Câu chuyện Verde Sana');
$aboutContent = (string) ($about['content'] ?? '');
$mainImage = (string) ($about['image'] ?? 'assets/images/about/about-01-nong-trai.jpg');
$galleryImages = is_array($about['gallery_images'] ?? null) ? $about['gallery_images'] : [];
$updatedText = !empty($about['updated_at'])
    ? date('d/m/Y H:i', strtotime((string) $about['updated_at']))
    : 'Chưa có cập nhật';
$currentUser = AuthMiddleware::user();
?>
<div class="admin-page-head">
  <h1 class="admin-page-title">Nội dung trang Giới thiệu</h1>
  <a href="<?= e(url('/gioi-thieu')) ?>" class="admin-btn admin-btn--ghost">Xem trang Giới thiệu</a>
</div>

<form id="aboutForm" action="<?= e(url('/admin/about')) ?>" method="post" enctype="multipart/form-data" data-validate="true">
  <?= csrf_field() ?>

  <div class="admin-layout-2col">
    <!-- Cột trái: Tiêu đề, WYSIWYG & Thư viện ảnh -->
    <div>
      <section class="admin-card" aria-labelledby="aboutMainTitle">
        <div class="admin-card-head">
          <h2 id="aboutMainTitle" class="admin-card-head__title">Thông tin hiển thị</h2>
        </div>

        <div class="admin-card__body admin-form-grid">
          <div class="admin-field is-full">
            <label class="admin-label" for="aboutTitleInput">Tiêu đề mục Câu chuyện thương hiệu <span class="req">*</span></label>
            <input
              class="admin-input"
              id="aboutTitleInput"
              name="title"
              type="text"
              required
              minlength="5"
              maxlength="255"
              value="<?= e($aboutTitle) ?>"
              data-msg-required="Vui lòng nhập tiêu đề trang Giới thiệu."
            >
          </div>

          <div class="admin-field is-full">
            <label class="admin-label" for="aboutSlugReadonly">Đường dẫn (Slug)</label>
            <input class="admin-input" id="aboutSlugReadonly" type="text" value="/gioi-thieu" readonly>
            <p class="admin-hint">URL công khai cố định cho trang Giới thiệu.</p>
          </div>

          <div class="admin-field is-full">
            <span class="admin-label" id="noiDungLabel">Nội dung chi tiết (WYSIWYG) <span class="req">*</span></span>
            <div class="mini-editor" data-mini-editor="noiDung" data-label="Nội dung chi tiết trang Giới thiệu"></div>
            <textarea
              class="mini-editor__source"
              id="noiDung"
              name="content"
              required
              minlength="30"
              aria-labelledby="noiDungLabel"
              placeholder="Viết câu chuyện thương hiệu, quy trình, công nghệ ép lạnh..."
              data-msg-required="Nội dung chi tiết không được để trống."
            ><?= e($aboutContent) ?></textarea>
            <p class="admin-hint">Hỗ trợ định dạng tiêu đề, in đậm, danh sách và trích dẫn. Nội dung HTML sẽ tự động được làm sạch chống XSS khi lưu.</p>
          </div>
        </div>
      </section>

      <!-- Quản lý thư viện ảnh thực tế -->
      <section class="admin-card" aria-labelledby="aboutImgTitle" style="margin-top: 20px;">
        <div class="admin-card-head">
          <h2 id="aboutImgTitle" class="admin-card-head__title">Thư viện ảnh thực tế</h2>
          <span id="galleryCountBadge" class="admin-badge admin-badge--info"><?= count($galleryImages) ?> ảnh đang dùng</span>
        </div>

        <div class="admin-card__body">
          <ul id="currentGalleryList" class="upload-previews" aria-label="Ảnh thư viện hiện tại">
            <?php foreach ($galleryImages as $imgPath): ?>
              <li class="upload-thumb" data-gallery-item>
                <input type="hidden" name="keep_gallery[]" value="<?= e((string) $imgPath) ?>">
                <img src="<?= e(asset((string) $imgPath)) ?>" alt="<?= e(basename((string) $imgPath)) ?>" width="320" height="220" loading="lazy">
                <span class="upload-thumb__name"><?= e(basename((string) $imgPath)) ?></span>
                <button
                  type="button"
                  class="upload-thumb__remove"
                  data-remove-gallery
                  aria-label="Xóa ảnh <?= e(basename((string) $imgPath)) ?>"
                >×</button>
              </li>
            <?php endforeach; ?>
          </ul>

          <div class="admin-field" style="margin-top: 16px;">
            <span class="admin-label">Tải thêm ảnh vào thư viện</span>
            <label class="upload-drop" for="galleryUploadsInput">
              <input class="upload-drop__input" id="galleryUploadsInput" type="file" name="gallery_uploads[]" accept="image/jpeg,image/png,image/webp" multiple>
              <span class="upload-drop__title">Kéo thả ảnh vào đây hoặc bấm để chọn nhiều tệp</span>
              <span class="upload-drop__hint">JPG, PNG, WEBP • tối đa 5 MB mỗi ảnh</span>
            </label>
            <ul id="aboutNewImages" class="upload-previews" aria-label="Ảnh sắp tải lên" style="margin-top: 12px;"></ul>
          </div>
        </div>
      </section>
    </div>

    <!-- Cột phải: Ảnh đại diện chính & Lưu thay đổi -->
    <div>
      <section class="admin-card" aria-labelledby="aboutMainImageTitle">
        <div class="admin-card-head">
          <h2 id="aboutMainImageTitle" class="admin-card-head__title">Ảnh đại diện chính</h2>
        </div>

        <div class="admin-card__body">
          <div style="margin-bottom: 14px;">
            <img
              id="aboutMainImgPreview"
              src="<?= e(asset($mainImage)) ?>"
              alt="Ảnh đại diện trang Giới thiệu"
              style="width: 100%; aspect-ratio: 4/3; object-fit: cover; border-radius: 10px; border: 1px solid var(--border-admin);"
            >
          </div>
          <div class="admin-field">
            <label class="admin-label" for="aboutMainImageInput">Đổi ảnh chính (tùy chọn)</label>
            <input class="admin-input" id="aboutMainImageInput" type="file" name="main_image" accept="image/jpeg,image/png,image/webp">
            <p class="admin-hint">Định dạng JPG, PNG, WEBP • tối đa 5 MB. Bỏ trống nếu giữ nguyên ảnh hiện tại.</p>
          </div>
        </div>
      </section>

      <section class="admin-card" aria-labelledby="aboutInfoTitle" style="margin-top: 20px;">
        <div class="admin-card-head">
          <h2 id="aboutInfoTitle" class="admin-card-head__title">Thông tin cập nhật</h2>
        </div>

        <div class="admin-card__body">
          <dl class="admin-meta-list">
            <dt>Mã trang</dt><dd>gioi-thieu</dd>
            <dt>Cập nhật lần cuối</dt><dd><?= e($updatedText) ?></dd>
            <dt>Người thao tác</dt><dd><?= e((string) ($currentUser['name'] ?? 'Quản trị viên')) ?></dd>
          </dl>
        </div>

        <div class="admin-form-actions">
          <button type="submit" class="admin-btn admin-btn--primary">Lưu thay đổi</button>
          <a href="<?= e(url('/admin/about')) ?>" class="admin-btn admin-btn--ghost">Hoàn tác</a>
        </div>
      </section>
    </div>
  </div>
</form>

<script>
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    // 1. Xem trước ảnh chính khi chọn tệp mới
    const mainInput = document.getElementById('aboutMainImageInput');
    const mainPreview = document.getElementById('aboutMainImgPreview');
    if (mainInput && mainPreview) {
      mainInput.addEventListener('change', function () {
        const file = mainInput.files && mainInput.files[0];
        if (!file) return;
        mainPreview.src = URL.createObjectURL(file);
      });
    }

    // 2. Xóa từng ảnh khỏi danh sách giữ lại (lưu thực tế khi bấm "Lưu thay đổi")
    const galleryList = document.getElementById('currentGalleryList');
    const countBadge = document.getElementById('galleryCountBadge');

    function updateGalleryCount() {
      if (!galleryList || !countBadge) return;
      const count = galleryList.querySelectorAll('[data-gallery-item]').length;
      countBadge.textContent = count + ' ảnh đang dùng';
    }

    if (galleryList) {
      galleryList.addEventListener('click', function (event) {
        const btn = event.target.closest('[data-remove-gallery]');
        if (!btn) return;
        const item = btn.closest('[data-gallery-item]');
        if (!item) return;
        if (window.confirm('Gỡ ảnh này khỏi thư viện trang Giới thiệu? (Bấm "Lưu thay đổi" để áp dụng)')) {
          item.remove();
          updateGalleryCount();
        }
      });
    }

    // 3. Xem trước các ảnh mới sắp tải lên
    const multiInput = document.getElementById('galleryUploadsInput');
    const newPreviewList = document.getElementById('aboutNewImages');
    if (multiInput && newPreviewList) {
      multiInput.addEventListener('change', function () {
        newPreviewList.innerHTML = '';
        Array.from(multiInput.files || []).forEach(function (file) {
          const li = document.createElement('li');
          li.className = 'upload-thumb';
          const img = document.createElement('img');
          img.src = URL.createObjectURL(file);
          img.alt = file.name;
          const name = document.createElement('span');
          name.className = 'upload-thumb__name';
          name.textContent = file.name;
          li.appendChild(img);
          li.appendChild(name);
          newPreviewList.appendChild(li);
        });
      });
    }
  });
})();
</script>