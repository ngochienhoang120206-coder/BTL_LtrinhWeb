<main class="admin-content">
    <div class="admin-page-head">
        <div>
            <p class="c5r4-admin-eyebrow">R4 · Cộng đồng</p>
            <h1 class="admin-page-title">Quản lý bình luận & đánh giá</h1>
        </div>
    </div>

    <?php if (!empty($flash)): ?>
        <div class="c5r4-alert c5r4-alert--<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <section class="admin-card" aria-label="Danh sách bình luận và đánh giá">
        <div class="admin-toolbar">
            <form class="admin-filter-form" action="<?= e(BASE_URL) ?>/admin/binh-luan" method="get" data-validate="true">
                <label class="c5r4-visually-hidden" for="comment-keyword">Tìm bình luận</label>
                <input class="admin-input" id="comment-keyword" type="search" name="keyword" value="<?= e($keyword) ?>" placeholder="Tìm nội dung, người gửi hoặc bài viết...">
                <label class="c5r4-visually-hidden" for="comment-status">Trạng thái</label>
                <select class="admin-select" id="comment-status" name="status">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending" <?= $selectedStatus === 'pending' ? 'selected' : '' ?>>Chờ duyệt</option>
                    <option value="visible" <?= $selectedStatus === 'visible' ? 'selected' : '' ?>>Đã duyệt</option>
                    <option value="hidden" <?= $selectedStatus === 'hidden' ? 'selected' : '' ?>>Đã ẩn</option>
                </select>
                <label class="c5r4-visually-hidden" for="comment-type">Loại nội dung</label>
                <select class="admin-select" id="comment-type" name="type">
                    <option value="">Tất cả nội dung</option>
                    <option value="post" <?= $selectedType === 'post' ? 'selected' : '' ?>>Bài viết</option>
                    <option value="product" <?= $selectedType === 'product' ? 'selected' : '' ?>>Sản phẩm</option>
                </select>
                <button class="admin-btn admin-btn--primary" type="submit">Lọc</button>
                <a class="admin-btn admin-btn--info" href="<?= e(BASE_URL) ?>/admin/binh-luan">Đặt lại</a>
            </form>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th scope="col">Người gửi</th>
                        <th scope="col">Nội dung</th>
                        <th scope="col">Đối tượng</th>
                        <th scope="col">Đánh giá</th>
                        <th scope="col">Ngày gửi</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($comments === []): ?>
                        <tr><td colspan="7" class="c5r4-table-empty">Không có bình luận hoặc đánh giá phù hợp.</td></tr>
                    <?php else: ?>
                        <?php foreach ($comments as $comment): ?>
                            <tr>
                                <td><strong><?= e($comment['author_name'] ?: 'Tài khoản đã xóa') ?></strong><small class="c5r4-table-subtitle"><?= e($comment['author_email'] ?? '') ?></small></td>
                                <td class="c5r4-comment-cell"><?= e($comment['content']) ?></td>
                                <td><span class="c5r4-type-label"><?= e($comment['target_type']) ?></span><small class="c5r4-table-subtitle"><?= e($comment['target_title'] ?? 'Nội dung đã xóa') ?></small></td>
                                <td><?= $comment['rating'] !== null ? '<span class="c5r4-stars" aria-label="' . (int) $comment['rating'] . ' trên 5 sao">' . str_repeat('★', (int) $comment['rating']) . str_repeat('☆', 5 - (int) $comment['rating']) . '</span>' : '—' ?></td>
                                <td><?= e(date('d/m/Y H:i', strtotime((string) $comment['created_at']))) ?></td>
                                <td>
                                    <?php if ($comment['status'] === 'pending'): ?><span class="admin-badge admin-badge--warning">Chờ duyệt</span>
                                    <?php elseif ($comment['status'] === 'visible'): ?><span class="admin-badge admin-badge--success">Đã duyệt</span>
                                    <?php else: ?><span class="admin-badge admin-badge--danger">Đã ẩn</span><?php endif; ?>
                                </td>
                                <td>
                                    <div class="c5r4-moderation-actions">
                                        <form action="<?= e(BASE_URL) ?>/admin/binh-luan/<?= (int) $comment['id'] ?>/trang-thai" method="post">
                                            <?= Csrf::field() ?>
                                            <input type="hidden" name="status" value="visible">
                                            <button class="admin-btn admin-btn--primary admin-btn--sm" type="submit">Duyệt</button>
                                        </form>
                                        <form action="<?= e(BASE_URL) ?>/admin/binh-luan/<?= (int) $comment['id'] ?>/trang-thai" method="post">
                                            <?= Csrf::field() ?>
                                            <input type="hidden" name="status" value="hidden">
                                            <button class="admin-btn admin-btn--info admin-btn--sm" type="submit">Ẩn</button>
                                        </form>
                                        <form action="<?= e(BASE_URL) ?>/admin/binh-luan/<?= (int) $comment['id'] ?>/xoa" method="post" data-confirm="Bạn có chắc chắn muốn xóa bình luận này không?">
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
            <p class="admin-pagination-info">Tổng cộng <?= (int) $total ?> bình luận/đánh giá · Trang <?= (int) $page ?>/<?= (int) $totalPages ?></p>
            <?php if ($totalPages > 1): ?>
                <nav aria-label="Phân trang bình luận">
                    <ul class="admin-pagination">
                        <?php for ($number = 1; $number <= $totalPages; $number++): ?>
                            <?php $query = http_build_query(['keyword' => $keyword, 'status' => $selectedStatus, 'type' => $selectedType, 'page' => $number]); ?>
                            <li><a class="admin-pagination__link <?= $number === $page ? 'is-active' : '' ?>" href="<?= e(BASE_URL) ?>/admin/binh-luan?<?= e($query) ?>" <?= $number === $page ? 'aria-current="page"' : '' ?>><?= $number ?></a></li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </section>
</main>
