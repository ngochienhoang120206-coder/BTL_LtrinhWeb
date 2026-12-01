<?php
$currentCover = (string) ($post['cover_image'] ?? '');
$coverUrl = $currentCover !== '' ? BASE_URL . '/' . ltrim($currentCover, '/') : BASE_URL . '/assets/images/news/news-01-lam-moi-bua-an-salad.jpg';
?>
<main class="admin-content">
    <div class="admin-page-head">
        <div>
            <p class="c5r4-admin-eyebrow">R4 · Nội dung & SEO</p>
            <h1 class="admin-page-title"><?= $isEdit ? 'Chỉnh sửa bài viết' : 'Thêm bài viết mới' ?></h1>
        </div>
        <a class="admin-btn admin-btn--info" href="<?= e(BASE_URL) ?>/admin/tin-tuc">← Quay lại danh sách</a>
    </div>

    <?php if (!empty($flash)): ?>
        <div class="c5r4-alert c5r4-alert--<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <form class="c5r4-admin-form" action="<?= e($formAction) ?>" method="post" enctype="multipart/form-data" data-validate="true" data-r4-editor-form>
        <?= Csrf::field() ?>
        <div class="c5r4-admin-form__layout">
            <section class="admin-card c5r4-admin-form__main">
                <h2 class="c5r4-admin-section-title">Nội dung bài viết</h2>
                <div class="c5r4-field">
                    <label for="post-title">Tiêu đề bài viết <span aria-hidden="true">*</span></label>
                    <input class="admin-input" id="post-title" name="title" type="text" minlength="5" maxlength="255" value="<?= e($post['title'] ?? '') ?>" required>
                </div>
                <div class="c5r4-field">
                    <label for="post-slug">Slug URL</label>
                    <input class="admin-input" id="post-slug" name="slug" type="text" maxlength="280" value="<?= e($post['slug'] ?? '') ?>" placeholder="tu-dong-tao-tu-tieu-de">
                    <small>Chỉ dùng chữ thường không dấu, số và dấu gạch nối. Có thể để trống để hệ thống tự tạo.</small>
                </div>
                <div class="c5r4-field">
                    <label for="post-excerpt">Mô tả ngắn</label>
                    <textarea class="admin-input" id="post-excerpt" name="excerpt" rows="3" maxlength="500" placeholder="Tóm tắt nội dung để hiển thị trên danh sách tin tức... "><?= e($post['excerpt'] ?? '') ?></textarea>
                </div>
                <div class="c5r4-field">
                    <label for="post-content">Nội dung bài viết <span aria-hidden="true">*</span></label>
                    <div class="c5r4-editor" data-r4-editor>
                        <div class="c5r4-editor__toolbar" role="toolbar" aria-label="Định dạng nội dung">
                            <button type="button" data-r4-command="bold" aria-label="In đậm"><strong>B</strong></button>
                            <button type="button" data-r4-command="italic" aria-label="In nghiêng"><em>I</em></button>
                            <button type="button" data-r4-command="underline" aria-label="Gạch chân"><u>U</u></button>
                            <button type="button" data-r4-command="insertUnorderedList" aria-label="Danh sách gạch đầu dòng">• Danh sách</button>
                            <button type="button" data-r4-command="insertOrderedList" aria-label="Danh sách đánh số">1. Danh sách</button>
                            <button type="button" data-r4-block="h2">Tiêu đề</button>
                            <button type="button" data-r4-command="formatBlock" data-r4-value="blockquote">Trích dẫn</button>
                        </div>
                        <div class="c5r4-editor__surface" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Nội dung bài viết" data-r4-editor-surface><?= HtmlSanitizer::sanitize((string) ($post['content'] ?? '')) ?></div>
                        <textarea id="post-content" name="content" class="c5r4-editor__source" data-r4-editor-source tabindex="-1" aria-hidden="true"></textarea>
                    </div>
                    <small>Trình soạn thảo hỗ trợ định dạng cơ bản. HTML sẽ được lọc an toàn trước khi lưu.</small>
                </div>
            </section>

            <aside class="c5r4-admin-form__side">
                <section class="admin-card">
                    <h2 class="c5r4-admin-section-title">Xuất bản</h2>
                    <label class="c5r4-checkbox-row" for="post-published">
                        <input id="post-published" type="checkbox" name="is_published" value="1" <?= !empty($post['is_published']) ? 'checked' : '' ?>>
                        <span>Đăng bài viết công khai</span>
                    </label>
                    <div class="c5r4-field">
                        <label for="post-category">Danh mục <span aria-hidden="true">*</span></label>
                        <select class="admin-select" id="post-category" name="category" required>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= e($category) ?>" <?= ($post['category'] ?? '') === $category ? 'selected' : '' ?>><?= e($category) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="c5r4-field">
                        <label for="cover-image">Ảnh bìa</label>
                        <div class="c5r4-upload" data-upload-zone data-max-kb="5120">
                            <img class="c5r4-upload__preview c5r4-upload__preview--wide" src="<?= e($coverUrl) ?>" alt="Ảnh bìa bài viết hiện tại" data-upload-preview>
                            <input class="admin-input" id="cover-image" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp">
                            <small data-upload-meta>JPG, PNG hoặc WebP · tối đa 5 MB.</small>
                            <p class="c5r4-field-error" data-upload-error aria-live="polite"></p>
                        </div>
                    </div>
                    <button class="admin-btn admin-btn--primary c5r4-admin-submit" type="submit"><?= $isEdit ? 'Lưu thay đổi' : 'Tạo bài viết' ?></button>
                </section>

                <section class="admin-card c5r4-seo-card">
                    <h2 class="c5r4-admin-section-title">Tối ưu SEO</h2>
                    <div class="c5r4-field">
                        <label for="meta-title">Meta Title</label>
                        <input class="admin-input" id="meta-title" name="meta_title" type="text" maxlength="255" value="<?= e($post['meta_title'] ?? '') ?>" placeholder="Tiêu đề xuất hiện trên kết quả tìm kiếm">
                    </div>
                    <div class="c5r4-field">
                        <label for="meta-description">Meta Description</label>
                        <textarea class="admin-input" id="meta-description" name="meta_description" rows="3" maxlength="500" placeholder="Mô tả ngắn cho công cụ tìm kiếm..."><?= e($post['meta_description'] ?? '') ?></textarea>
                    </div>
                    <div class="c5r4-field">
                        <label for="meta-keywords">Meta Keywords</label>
                        <input class="admin-input" id="meta-keywords" name="meta_keywords" type="text" maxlength="255" value="<?= e($post['meta_keywords'] ?? '') ?>" placeholder="salad, eat clean, Verde Sana">
                    </div>
                </section>
            </aside>
        </div>
    </form>
</main>
