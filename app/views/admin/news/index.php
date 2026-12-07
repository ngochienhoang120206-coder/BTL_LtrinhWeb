<?php
declare(strict_types=1);

$defaultCoverUrl = asset('assets/images/news/news-01-lam-moi-bua-an-salad.jpg');
$hasFilter = ($filters['keyword'] ?? '') !== ''
    || ($filters['category'] ?? '') !== ''
    || ($filters['status'] ?? '') !== '';

// Chuẩn bị dữ liệu bài viết dạng JSON an toàn để nạp vào Form khi bấm "Sửa"
$postsPayload = [];
foreach ($posts as $p) {
    $pid = (int) $p['id'];
    $postsPayload[$pid] = [
        'id'               => $pid,
        'code'             => (string) ($p['post_code'] ?? ('#' . $pid)),
        'title'            => (string) ($p['title'] ?? ''),
        'slug'             => (string) ($p['slug'] ?? ''),
        'category'         => (string) ($p['category'] ?? ''),
        'summary'          => (string) ($p['summary'] ?? ''),
        'content'          => (string) ($p['content'] ?? ''),
        'status'           => (int) ($p['is_published'] ?? 1) === 1 ? 'published' : 'draft',
        'is_featured'      => (int) ($p['is_featured'] ?? 0) === 1,
        'cover_url'        => asset((string) ($p['cover_image'] ?: 'assets/images/news/news-01-lam-moi-bua-an-salad.jpg')),
        'meta_title'       => (string) ($p['meta_title'] ?? ''),
        'meta_description' => (string) ($p['meta_description'] ?? ''),
        'meta_keywords'    => (string) ($p['meta_keywords'] ?? ''),
    ];
}
?>
<div class="admin-page-head">
  <h1 class="admin-page-title">Tin tức & SEO</h1>
  <button id="newPostBtn" type="button" class="admin-btn admin-btn--primary">+ Thêm bài viết mới</button>
</div>

<!-- Bảng danh sách bài viết -->
<section class="admin-card" aria-labelledby="newsTableHeading">
  <div class="admin-card-head">
    <h2 id="newsTableHeading" class="admin-card-head__title">Danh sách bài viết</h2>
  </div>

  <div class="admin-toolbar">
    <form class="admin-filter-form" action="<?= e(url('/admin/news')) ?>" method="get">
      <input
        class="admin-input"
        type="search"
        name="keyword"
        value="<?= e($filters['keyword'] ?? '') ?>"
        placeholder="Tìm tiêu đề, mã bài, từ khóa SEO..."
        aria-label="Tìm tiêu đề hoặc từ khóa SEO"
      >
      <select class="admin-select" name="category" aria-label="Lọc theo chuyên mục">
        <option value="">Tất cả chuyên mục</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= e($cat) ?>"<?= ($filters['category'] ?? '') === $cat ? ' selected' : '' ?>>
            <?= e($cat) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <select class="admin-select" name="status" aria-label="Lọc theo trạng thái">
        <option value="">Tất cả trạng thái</option>
        <option value="published"<?= ($filters['status'] ?? '') === 'published' ? ' selected' : '' ?>>Đã đăng</option>
        <option value="draft"<?= ($filters['status'] ?? '') === 'draft' ? ' selected' : '' ?>>Bản nháp</option>
      </select>
      <button class="admin-btn admin-btn--primary" type="submit">Tìm kiếm</button>
      <?php if ($hasFilter): ?>
        <a class="admin-btn admin-btn--info" href="<?= e(url('/admin/news')) ?>">Đặt lại</a>
      <?php endif; ?>
    </form>
  </div>

  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th scope="col">Bài viết</th>
          <th scope="col">Chuyên mục</th>
          <th scope="col">Ngày đăng</th>
          <th scope="col">Trạng thái</th>
          <th scope="col">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($posts)): ?>
          <tr>
            <td colspan="5" class="admin-news-empty-cell">Không tìm thấy bài viết phù hợp với bộ lọc hiện tại.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($posts as $p): ?>
            <?php
              $pid = (int) $p['id'];
              $isPublished = (int) ($p['is_published'] ?? 1) === 1;
              $isFeatured = (int) ($p['is_featured'] ?? 0) === 1;
              $imgUrl = asset((string) ($p['cover_image'] ?: 'assets/images/news/news-01-lam-moi-bua-an-salad.jpg'));
              $dateText = !empty($p['created_at']) ? date('d/m/Y', strtotime((string) $p['created_at'])) : '—';
            ?>
            <tr>
              <td>
                <div class="admin-news-post-cell">
                  <img src="<?= e($imgUrl) ?>" alt="<?= e((string) $p['title']) ?>" width="56" height="38" loading="lazy">
                  <div>
                    <span class="admin-news-post-title">
                      <?= e((string) $p['title']) ?>
                      <?php if ($isFeatured): ?>
                        <span class="admin-badge admin-badge--info" style="margin-left:6px;">Nổi bật</span>
                      <?php endif; ?>
                    </span>
                    <span class="admin-news-post-slug">
                      <?= e((string) ($p['post_code'] ?? '')) ?> • /tin-tuc/<?= e((string) $p['slug']) ?>
                    </span>
                  </div>
                </div>
              </td>
              <td><?= e((string) $p['category']) ?></td>
              <td><?= e($dateText) ?></td>
              <td>
                <?php if ($isPublished): ?>
                  <span class="admin-badge admin-badge--success">Đã đăng</span>
                <?php else: ?>
                  <span class="admin-badge admin-badge--warning">Bản nháp</span>
                <?php endif; ?>
              </td>
              <td>
                <div class="admin-actions">
                  <?php if ($isPublished): ?>
                    <a
                      href="<?= e(url('/tin-tuc/' . (string) $p['slug'])) ?>"
                      class="admin-btn admin-btn--info admin-btn--sm"
                      target="_blank"
                      rel="noopener"
                    >Xem</a>
                  <?php endif; ?>

                  <button
                    type="button"
                    class="admin-btn admin-btn--info admin-btn--sm"
                    data-edit-post="<?= $pid ?>"
                  >Sửa</button>

                  <form action="<?= e(url('/admin/news/' . $pid . '/delete')) ?>" method="post" style="margin:0;">
                    <?= csrf_field() ?>
                    <button
                      type="submit"
                      class="admin-btn admin-btn--danger admin-btn--sm"
                      data-confirm="Bạn có chắc chắn muốn xóa bài viết '<?= e((string) $p['title']) ?>'?"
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

  <div class="admin-pagination-bar">
    <p class="admin-pagination-info"><?= e($paginator->summary('bài viết')) ?></p>
    <nav aria-label="Phân trang bài viết">
      <?= $paginator->render('/admin/news', $filters, 'admin') ?>
    </nav>
  </div>
</section>

<!-- Form Thêm / Sửa bài viết & Thẻ Meta SEO -->
<section id="newsEditorSection" class="admin-news-editor" aria-labelledby="newsEditorTitle">
  <form id="adminNewsForm" action="<?= e(url('/admin/news/store')) ?>" method="post" enctype="multipart/form-data" data-validate="true">
    <?= csrf_field() ?>

    <div class="admin-news-grid">
      <!-- Cột trái: Nội dung chính & WYSIWYG -->
      <div class="admin-card">
        <div class="admin-card-head">
          <h2 id="newsEditorTitle" class="admin-card-head__title">Thêm bài viết mới</h2>
          <button id="cancelNewsEditBtn" type="button" class="admin-btn admin-btn--info admin-btn--sm" hidden>Hủy chỉnh sửa</button>
        </div>

        <div class="admin-news-card-body">
          <div class="admin-news-fields">
            <div class="admin-news-field is-full">
              <label class="admin-news-label" for="newsTitleInput">Tiêu đề bài viết <span class="req">*</span></label>
              <input id="newsTitleInput" class="admin-input" type="text" name="title" placeholder="Nhập tiêu đề bài viết" required minlength="5" maxlength="160" data-msg-required="Vui lòng nhập tiêu đề bài viết.">
            </div>

            <div class="admin-news-field">
              <label class="admin-news-label" for="newsSlugInput">Đường dẫn thân thiện (Slug) <span class="req">*</span></label>
              <input id="newsSlugInput" class="admin-input" type="text" name="slug" placeholder="vi-du-bai-viet-moi" required minlength="3" maxlength="160" data-msg-required="Vui lòng nhập đường dẫn slug.">
            </div>

            <div class="admin-news-field">
              <label class="admin-news-label" for="newsCategoryInput">Chuyên mục <span class="req">*</span></label>
              <select id="newsCategoryInput" class="admin-select" name="category" required data-msg-required="Vui lòng chọn chuyên mục.">
                <option value="">-- Chọn chuyên mục --</option>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="admin-news-field is-full">
              <label class="admin-news-label" for="newsSummaryInput">Mô tả ngắn <span class="req">*</span></label>
              <textarea id="newsSummaryInput" class="admin-news-textarea" name="summary" rows="2" placeholder="Nhập mô tả ngắn hiển thị trên danh sách bài viết" required minlength="10" maxlength="300" data-msg-required="Vui lòng nhập mô tả ngắn."></textarea>
            </div>

            <div class="admin-news-field is-full">
              <label class="admin-news-label" for="newsContentInput">Nội dung bài viết (WYSIWYG) <span class="req">*</span></label>
              <div class="mini-editor" data-mini-editor="newsContentInput" data-label="Nội dung bài viết"></div>
              <textarea id="newsContentInput" class="mini-editor__source" name="content" placeholder="Nhập nội dung chi tiết bài viết..." required data-msg-required="Vui lòng nhập nội dung bài viết."></textarea>
            </div>
          </div>
        </div>
      </div>

      <!-- Cột phải: Ảnh bìa & 3 trường Meta SEO -->
      <div class="admin-card">
        <div class="admin-card-head">
          <h2 class="admin-card-head__title">Ảnh bìa & Cấu hình SEO</h2>
        </div>

        <div class="admin-news-card-body">
          <div class="admin-news-field admin-news-field--spaced">
            <label class="admin-news-label" for="newsCoverFile">Ảnh bìa bài viết</label>
            <div id="newsCoverDropzone" class="news-dropzone" data-upload-zone="true" data-max-mb="3">
              <input id="newsCoverFile" class="news-dropzone__input" type="file" name="cover_image" accept="image/jpeg,image/png,image/webp">
              <img id="newsCoverPreview" class="news-dropzone__preview" src="<?= e($defaultCoverUrl) ?>" alt="Xem trước ảnh bìa bài viết" width="260" height="162" data-upload-preview="true">
              <p class="news-dropzone__title">Kéo thả ảnh bìa hoặc bấm chọn tệp</p>
              <p class="news-dropzone__meta" data-upload-meta="true">JPG, PNG, WEBP • Tối đa 3 MB (để trống nếu giữ ảnh cũ / dùng ảnh mặc định)</p>
              <p class="news-dropzone__error" role="alert" data-upload-error="true"></p>
            </div>
          </div>

          <div class="admin-news-field admin-news-field--spaced">
            <label class="admin-news-label" for="newsStatusInput">Trạng thái xuất bản</label>
            <select id="newsStatusInput" class="admin-select" name="status">
              <option value="published">Đã đăng</option>
              <option value="draft">Bản nháp</option>
            </select>
          </div>

          <div class="admin-news-field admin-news-field--spaced">
            <label style="display:inline-flex;align-items:center;gap:8px;font-size:13.5px;font-weight:600;cursor:pointer;">
              <input id="newsFeaturedInput" type="checkbox" name="is_featured" value="1">
              <span>Đánh dấu bài viết nổi bật</span>
            </label>
          </div>

          <div class="admin-news-field admin-news-field--spaced">
            <label class="admin-news-label" for="seoTitleInput">Meta Title (Tiêu đề SEO) <span class="req">*</span></label>
            <input id="seoTitleInput" class="admin-input" type="text" name="meta_title" placeholder="Nhập SEO title (tối đa 70 ký tự)" required maxlength="70" data-msg-required="Vui lòng nhập Meta Title.">
            <span id="seoTitleCount" class="admin-news-counter">0 / 70 ký tự</span>
          </div>

          <div class="admin-news-field admin-news-field--spaced">
            <label class="admin-news-label" for="seoDescInput">Meta Description (Mô tả SEO) <span class="req">*</span></label>
            <textarea id="seoDescInput" class="admin-news-textarea" name="meta_description" rows="3" placeholder="Nhập SEO description (tối đa 160 ký tự)" required maxlength="160" data-msg-required="Vui lòng nhập Meta Description."></textarea>
            <span id="seoDescCount" class="admin-news-counter">0 / 160 ký tự</span>
          </div>

          <div class="admin-news-field admin-news-field--spaced">
            <label class="admin-news-label" for="seoKeywordsInput">Meta Keywords (Từ khóa SEO) <span class="req">*</span></label>
            <input id="seoKeywordsInput" class="admin-input" type="text" name="meta_keywords" placeholder="Verde Sana, Salad, Eat Clean" required maxlength="200" data-msg-required="Vui lòng nhập từ khóa SEO.">
          </div>

          <div class="admin-news-form-actions">
            <button id="newsSubmitBtn" type="submit" class="admin-btn admin-btn--primary admin-news-submit">Lưu bài viết</button>
            <button id="resetNewsFormBtn" type="button" class="admin-btn admin-btn--info">Làm mới</button>
          </div>
        </div>
      </div>
    </div>
  </form>
</section>

<script>
(function () {
  'use strict';

  const storeUrl = <?= json_encode(url('/admin/news/store'), JSON_UNESCAPED_SLASHES) ?>;
  const updateBaseUrl = <?= json_encode(url('/admin/news/'), JSON_UNESCAPED_SLASHES) ?>;
  const defaultCover = <?= json_encode($defaultCoverUrl, JSON_UNESCAPED_SLASHES) ?>;
  const postsData = <?= json_encode($postsPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

  function toSlug(str) {
    return String(str || '')
      .toLocaleLowerCase('vi')
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .replace(/đ/g, 'd')
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/^-|-$/g, '');
  }

  document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('adminNewsForm');
    const editorTitle = document.getElementById('newsEditorTitle');
    const cancelBtn = document.getElementById('cancelNewsEditBtn');
    const submitBtn = document.getElementById('newsSubmitBtn');
    const titleInput = document.getElementById('newsTitleInput');
    const slugInput = document.getElementById('newsSlugInput');
    const categoryInput = document.getElementById('newsCategoryInput');
    const summaryInput = document.getElementById('newsSummaryInput');
    const contentSource = document.getElementById('newsContentInput');
    const statusInput = document.getElementById('newsStatusInput');
    const featuredInput = document.getElementById('newsFeaturedInput');
    const coverInput = document.getElementById('newsCoverFile');
    const coverPreview = document.getElementById('newsCoverPreview');
    const seoTitleInput = document.getElementById('seoTitleInput');
    const seoDescInput = document.getElementById('seoDescInput');
    const seoKeywordsInput = document.getElementById('seoKeywordsInput');
    const seoTitleCount = document.getElementById('seoTitleCount');
    const seoDescCount = document.getElementById('seoDescCount');
    const editorSection = document.getElementById('newsEditorSection');

    let editingId = null;

    function updateCounters() {
      if (seoTitleCount) seoTitleCount.textContent = seoTitleInput.value.length + ' / 70 ký tự';
      if (seoDescCount) seoDescCount.textContent = seoDescInput.value.length + ' / 160 ký tự';
    }

    function syncEditor(html) {
      contentSource.value = html || '';
      const area = document.querySelector('.mini-editor__area');
      if (area) area.innerHTML = html || '';
    }

    function switchToCreate() {
      editingId = null;
      form.action = storeUrl;
      form.reset();
      statusInput.value = 'published';
      featuredInput.checked = false;
      if (coverInput) coverInput.value = '';
      if (coverPreview) coverPreview.src = defaultCover;
      syncEditor('');
      editorTitle.textContent = 'Thêm bài viết mới';
      submitBtn.textContent = 'Lưu bài viết';
      cancelBtn.hidden = true;
      form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
      form.querySelectorAll('.form-error').forEach(function (el) { el.remove(); });
      updateCounters();
    }

    titleInput.addEventListener('input', function () {
      if (editingId === null) {
        slugInput.value = toSlug(titleInput.value);
      }
    });

    seoTitleInput.addEventListener('input', updateCounters);
    seoDescInput.addEventListener('input', updateCounters);

    document.querySelectorAll('[data-edit-post]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const id = btn.getAttribute('data-edit-post');
        const post = id ? postsData[id] : null;
        if (!post) return;

        editingId = post.id;
        form.action = updateBaseUrl + post.id + '/update';
        titleInput.value = post.title;
        slugInput.value = post.slug;
        categoryInput.value = post.category;
        summaryInput.value = post.summary;
        statusInput.value = post.status;
        featuredInput.checked = Boolean(post.is_featured);
        if (coverInput) coverInput.value = '';
        if (coverPreview) coverPreview.src = post.cover_url;
        seoTitleInput.value = post.meta_title;
        seoDescInput.value = post.meta_description;
        seoKeywordsInput.value = post.meta_keywords;
        syncEditor(post.content);

        editorTitle.textContent = 'Chỉnh sửa bài viết (' + post.code + ')';
        submitBtn.textContent = 'Lưu cập nhật bài viết';
        cancelBtn.hidden = false;
        updateCounters();

        if (editorSection) editorSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    });

    const newBtn = document.getElementById('newPostBtn');
    if (newBtn) {
      newBtn.addEventListener('click', function () {
        switchToCreate();
        if (editorSection) editorSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        titleInput.focus();
      });
    }

    if (cancelBtn) cancelBtn.addEventListener('click', switchToCreate);
    const resetBtn = document.getElementById('resetNewsFormBtn');
    if (resetBtn) resetBtn.addEventListener('click', switchToCreate);

    updateCounters();
  });
})();
</script>