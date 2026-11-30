<main class="admin-content">
    <div class="admin-page-head">
        <div>
            <p class="c5r4-admin-eyebrow">R4 · Nội dung & SEO</p>
            <h1 class="admin-page-title">Quản lý tin tức</h1>
        </div>
        <a class="admin-btn admin-btn--primary" href="<?= e(BASE_URL) ?>/admin/tin-tuc/them">+ Thêm bài viết</a>
    </div>

    <?php if (!empty($flash)): ?>
        <div class="c5r4-alert c5r4-alert--<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <section class="admin-card" aria-label="Danh sách bài viết">
        <div class="admin-toolbar">
            <form class="admin-filter-form" action="<?= e(BASE_URL) ?>/admin/tin-tuc" method="get" data-validate="true">
                <label class="c5r4-visually-hidden" for="post-keyword">Tìm bài viết</label>
                <input class="admin-input" id="post-keyword" type="search" name="keyword" value="<?= e($keyword) ?>" placeholder="Tìm theo tiêu đề, slug hoặc danh mục...">
                <label class="c5r4-visually-hidden" for="post-status">Trạng thái</label>
                <select class="admin-select" id="post-status" name="status">
                    <option value="">Tất cả trạng thái</option>
                    <option value="published" <?= $selectedStatus === 'published' ? 'selected' : '' ?>>Đã đăng</option>
                    <option value="draft" <?= $selectedStatus === 'draft' ? 'selected' : '' ?>>Bản nháp</option>
                </select>
                <button class="admin-btn admin-btn--primary" type="submit">Lọc bài viết</button>
                <a class="admin-btn admin-btn--info" href="<?= e(BASE_URL) ?>/admin/tin-tuc">Đặt lại</a>
            </form>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th scope="col">Bài viết</th>
                        <th scope="col">Danh mục</th>
                        <th scope="col">Bình luận</th>
                        <th scope="col">Cập nhật</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($posts === []): ?>
                        <tr><td colspan="6" class="c5r4-table-empty">Chưa có bài viết phù hợp.</td></tr>
                    <?php else: ?>
                        <?php foreach ($posts as $post): ?>
                            <tr>
                                <td>
                                    <strong><?= e($post['title']) ?></strong>
                                    <small class="c5r4-table-subtitle">/tin-tuc/<?= e($post['slug']) ?></small>
                                </td>
                                <td><?= e($post['category']) ?></td>
                                <td><?= (int) $post['comment_count'] ?></td>
                                <td><?= e(date('d/m/Y', strtotime((string) ($post['updated_at'] ?: $post['created_at'])))) ?></td>
                                <td>
                                    <?php if ((int) $post['is_published'] === 1): ?>
                                        <span class="admin-badge admin-badge--success">Đã đăng</span>
                                    <?php else: ?>
                                        <span class="admin-badge admin-badge--warning">Bản nháp</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="admin-actions">
                                        <a class="admin-btn admin-btn--info admin-btn--sm" href="<?= e(BASE_URL) ?>/admin/tin-tuc/<?= (int) $post['id'] ?>/sua">Sửa</a>
                                        <?php if ((int) $post['is_published'] === 1): ?>
                                            <a class="admin-btn admin-btn--secondary admin-btn--sm" href="<?= e(BASE_URL) ?>/tin-tuc/<?= rawurlencode((string) $post['slug']) ?>" target="_blank" rel="noopener">Xem</a>
                                        <?php endif; ?>
                                        <form action="<?= e(BASE_URL) ?>/admin/tin-tuc/<?= (int) $post['id'] ?>/xoa" method="post" data-confirm="Bạn có chắc chắn muốn xóa bài viết này không?">
                                            <?= Csrf::field() ?>
                                            <button class="admin-btn admin-btn--danger admin-btn--sm" type="submit">Xóa</button>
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
            <p class="admin-pagination-info">Tổng cộng <?= (int) $total ?> bài viết · Trang <?= (int) $page ?>/<?= (int) $totalPages ?></p>
            <?php if ($totalPages > 1): ?>
                <nav aria-label="Phân trang bài viết">
                    <ul class="admin-pagination">
                        <?php for ($number = 1; $number <= $totalPages; $number++): ?>
                            <?php $query = http_build_query(['keyword' => $keyword, 'status' => $selectedStatus, 'page' => $number]); ?>
                            <li><a class="admin-pagination__link <?= $number === $page ? 'is-active' : '' ?>" href="<?= e(BASE_URL) ?>/admin/tin-tuc?<?= e($query) ?>" <?= $number === $page ? 'aria-current="page"' : '' ?>><?= $number ?></a></li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </section>
</main>
