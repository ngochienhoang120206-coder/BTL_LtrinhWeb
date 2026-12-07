<?php
declare(strict_types=1);

$currentType = (string) ($filters['type'] ?? '');
$statusMeta = CommentModel::STATUS_META;
$hasFilter = ($filters['keyword'] ?? '') !== '' || ($filters['status'] ?? '') !== '';
$resetUrl = $currentType !== '' ? url('/admin/comments?type=' . $currentType) : url('/admin/comments');
?>
<div class="admin-page-head">
  <h1 class="admin-page-title">Bình luận & Đánh giá</h1>
  <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
    <span class="admin-badge admin-badge--warning">Chờ duyệt: <?= (int) ($statusSummary['pending'] ?? 0) ?></span>
    <span class="admin-badge admin-badge--success">Đang hiển thị: <?= (int) ($statusSummary['visible'] ?? 0) ?></span>
    <span class="admin-badge admin-badge--danger">Đã ẩn: <?= (int) ($statusSummary['hidden'] ?? 0) ?></span>
  </div>
</div>

<!-- 3 Tab phân loại: Tất cả / Đánh giá sản phẩm / Bình luận bài viết -->
<div class="admin-cmt-tabs" role="tablist" aria-label="Phân loại nội dung kiểm duyệt">
  <a
    href="<?= e(url('/admin/comments')) ?>"
    class="admin-cmt-tab<?= $currentType === '' ? ' is-active' : '' ?>"
    role="tab"
    aria-selected="<?= $currentType === '' ? 'true' : 'false' ?>"
  >
    Tất cả <span class="admin-cmt-tab__badge"><?= (int) ($tabCounts['all'] ?? 0) ?></span>
  </a>

  <a
    href="<?= e(url('/admin/comments?type=product')) ?>"
    class="admin-cmt-tab<?= $currentType === 'product' ? ' is-active' : '' ?>"
    role="tab"
    aria-selected="<?= $currentType === 'product' ? 'true' : 'false' ?>"
  >
    Đánh giá sản phẩm <span class="admin-cmt-tab__badge"><?= (int) ($tabCounts['product'] ?? 0) ?></span>
  </a>

  <a
    href="<?= e(url('/admin/comments?type=post')) ?>"
    class="admin-cmt-tab<?= $currentType === 'post' ? ' is-active' : '' ?>"
    role="tab"
    aria-selected="<?= $currentType === 'post' ? 'true' : 'false' ?>"
  >
    Bình luận bài viết <span class="admin-cmt-tab__badge"><?= (int) ($tabCounts['post'] ?? 0) ?></span>
  </a>
</div>

<section class="admin-card" aria-labelledby="cmtTableTitle">
  <div class="admin-card-head">
    <h2 id="cmtTableTitle" class="admin-card-head__title">Danh sách kiểm duyệt</h2>
  </div>

  <div class="admin-toolbar">
    <form class="admin-filter-form" action="<?= e(url('/admin/comments')) ?>" method="get">
      <?php if ($currentType !== ''): ?>
        <input type="hidden" name="type" value="<?= e($currentType) ?>">
      <?php endif; ?>
      <input
        class="admin-input"
        type="search"
        name="keyword"
        value="<?= e($filters['keyword'] ?? '') ?>"
        placeholder="Tìm người gửi, sản phẩm, bài viết, nội dung..."
        aria-label="Tìm người gửi hoặc nội dung"
      >
      <select class="admin-select" name="status" aria-label="Lọc theo trạng thái kiểm duyệt">
        <option value="">Tất cả trạng thái</option>
        <option value="pending"<?= ($filters['status'] ?? '') === 'pending' ? ' selected' : '' ?>>Chờ duyệt</option>
        <option value="visible"<?= ($filters['status'] ?? '') === 'visible' ? ' selected' : '' ?>>Đang hiển thị</option>
        <option value="hidden"<?= ($filters['status'] ?? '') === 'hidden' ? ' selected' : '' ?>>Đã ẩn</option>
      </select>
      <button class="admin-btn admin-btn--primary" type="submit">Tìm kiếm</button>
      <?php if ($hasFilter): ?>
        <a class="admin-btn admin-btn--info" href="<?= e($resetUrl) ?>">Đặt lại</a>
      <?php endif; ?>
    </form>
  </div>

  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th scope="col">Người gửi</th>
          <th scope="col">Bài viết / Sản phẩm</th>
          <th scope="col">Nội dung</th>
          <th scope="col">Trạng thái</th>
          <th scope="col">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($comments)): ?>
          <tr>
            <td colspan="5" class="admin-cmt-empty">Không có bình luận hoặc đánh giá nào phù hợp với bộ lọc hiện tại.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($comments as $cm): ?>
            <?php
              $cid = (int) $cm['id'];
              $isProduct = !empty($cm['product_id']);
              $stKey = (string) ($cm['status'] ?? 'pending');
              $st = $statusMeta[$stKey] ?? $statusMeta['pending'];
              $avatarUrl = asset(!empty($cm['user_avatar']) ? (string) $cm['user_avatar'] : 'assets/images/avatars/avatar-default.png');
              $createdText = !empty($cm['created_at']) ? date('d/m/Y H:i', strtotime((string) $cm['created_at'])) : '—';

              if ($isProduct) {
                  $targetLabel = (string) ($cm['product_name'] ?: ('Sản phẩm #' . $cm['product_id']));
                  $targetUrl = !empty($cm['product_slug']) ? url('/san-pham/' . (string) $cm['product_slug']) : '';
                  $score = max(1, min(5, (int) ($cm['rating'] ?? 5)));
                  $starsStr = str_repeat('★', $score) . str_repeat('☆', 5 - $score);
              } else {
                  $targetLabel = (string) ($cm['post_title'] ?: ('Bài viết #' . $cm['post_id']));
                  $targetUrl = !empty($cm['post_slug']) ? url('/tin-tuc/' . (string) $cm['post_slug']) : '';
                  $score = 0;
                  $starsStr = '';
              }
            ?>
            <tr>
              <td>
                <div class="admin-cmt-user">
                  <img src="<?= e($avatarUrl) ?>" alt="Ảnh đại diện <?= e((string) $cm['author_name']) ?>" width="36" height="36" loading="lazy">
                  <div>
                    <span class="admin-cmt-user__name"><?= e((string) $cm['author_name']) ?></span>
                    <span class="admin-cmt-user__date"><?= e($createdText) ?></span>
                  </div>
                </div>
              </td>
              <td>
                <span class="admin-badge admin-badge--info" style="margin-bottom:4px;">
                  <?= $isProduct ? 'Đánh giá SP' : 'Bình luận bài' ?>
                </span>
                <?php if ($targetUrl !== ''): ?>
                  <a class="admin-cmt-target" href="<?= e($targetUrl) ?>" target="_blank" rel="noopener"><?= e($targetLabel) ?></a>
                <?php else: ?>
                  <span class="admin-cmt-target"><?= e($targetLabel) ?></span>
                <?php endif; ?>
                <?php if ($isProduct): ?>
                  <span class="admin-cmt-stars" role="img" aria-label="<?= $score ?> trên 5 sao"><?= e($starsStr) ?> (<?= $score ?>/5)</span>
                <?php endif; ?>
              </td>
              <td>
                <div class="admin-cmt-content"><?= nl2br(e((string) $cm['content'])) ?></div>
              </td>
              <td>
                <span class="admin-badge <?= e($st['cls']) ?>"><?= e($st['label']) ?></span>
              </td>
              <td>
                <div class="admin-actions">
                  <form action="<?= e(url('/admin/comments/' . $cid . '/status')) ?>" method="post" style="margin:0;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="status" value="visible">
                    <input type="hidden" name="return_type" value="<?= e($currentType) ?>">
                    <button
                      type="submit"
                      class="admin-btn admin-btn--success admin-btn--sm"
                      <?= $stKey === 'visible' ? 'disabled' : '' ?>
                    >Duyệt</button>
                  </form>

                  <form action="<?= e(url('/admin/comments/' . $cid . '/status')) ?>" method="post" style="margin:0;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="status" value="hidden">
                    <input type="hidden" name="return_type" value="<?= e($currentType) ?>">
                    <button
                      type="submit"
                      class="admin-btn admin-btn--warning admin-btn--sm"
                      <?= $stKey === 'hidden' ? 'disabled' : '' ?>
                    >Ẩn</button>
                  </form>

                  <form action="<?= e(url('/admin/comments/' . $cid . '/delete')) ?>" method="post" style="margin:0;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="return_type" value="<?= e($currentType) ?>">
                    <button
                      type="submit"
                      class="admin-btn admin-btn--danger admin-btn--sm"
                      data-confirm="Bạn có chắc chắn muốn xóa vĩnh viễn phản hồi của <?= e((string) $cm['author_name']) ?>?"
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
    <p class="admin-pagination-info"><?= e($paginator->summary('mục')) ?></p>
    <nav aria-label="Phân trang kiểm duyệt">
      <?= $paginator->render('/admin/comments', $filters, 'admin') ?>
    </nav>
  </div>
</section>