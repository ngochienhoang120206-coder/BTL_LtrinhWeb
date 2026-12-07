<?php
declare(strict_types=1);

$orderBadgeMap = [
    'pending'    => ['label' => 'Chờ xác nhận', 'cls' => 'admin-badge--warning'],
    'preparing'  => ['label' => 'Đang pha chế', 'cls' => 'admin-badge--info'],
    'delivering' => ['label' => 'Đang giao', 'cls' => 'admin-badge--info'],
    'completed'  => ['label' => 'Hoàn thành', 'cls' => 'admin-badge--success'],
    'cancelled'  => ['label' => 'Đã hủy', 'cls' => 'admin-badge--danger'],
];

$contactBadgeMap = [
    'unread'  => ['label' => 'Chưa đọc', 'cls' => 'admin-badge--warning'],
    'read'    => ['label' => 'Đã đọc', 'cls' => 'admin-badge--info'],
    'replied' => ['label' => 'Đã phản hồi', 'cls' => 'admin-badge--success'],
];

$pendingOrders = (int) ($stats['pending_orders'] ?? 0);
$unreadContacts = (int) ($stats['unread_contacts'] ?? 0);
$pendingComments = (int) ($stats['pending_comments'] ?? 0);
?>
<div class="admin-page-head">
  <h1 class="admin-page-title">Bảng điều khiển tổng quan</h1>
  <a href="<?= e(url('/admin/settings')) ?>" class="admin-btn admin-btn--primary">Cấu hình website</a>
</div>

<!-- Thông báo chào mừng & nhắc việc trực tiếp từ CSDL -->
<div class="admin-alert" role="status">
  <strong>Chào mừng đến với hệ thống quản trị Verde Sana.</strong>
  Hiện có <strong><?= $pendingOrders ?> đơn hàng chờ xác nhận</strong>,
  <strong><?= $unreadContacts ?> liên hệ chưa đọc</strong>
  và <strong><?= $pendingComments ?> bình luận / đánh giá chờ duyệt</strong>.
</div>

<!-- 4 Thẻ thống kê tổng quan chính -->
<section class="admin-stats-grid" aria-label="Thống kê tổng quan">
  <article class="admin-stat-card">
    <h2 class="admin-stat-card__label">Đơn chờ xác nhận / Tổng đơn</h2>
    <p class="admin-stat-card__value"><?= $pendingOrders ?> / <?= (int) ($stats['total_orders'] ?? 0) ?></p>
    <a class="admin-stat-card__meta" href="<?= e(url('/admin/orders')) ?>">Xem danh sách đơn hàng →</a>
  </article>

  <article class="admin-stat-card">
    <h2 class="admin-stat-card__label">Doanh thu hoàn thành</h2>
    <p class="admin-stat-card__value" style="font-size: 24px;"><?= e(format_vnd($stats['completed_revenue'] ?? 0)) ?></p>
    <a class="admin-stat-card__meta" href="<?= e(url('/admin/orders?status=completed')) ?>">Xem đơn hoàn thành →</a>
  </article>

  <article class="admin-stat-card">
    <h2 class="admin-stat-card__label">Sản phẩm & Nguyên liệu</h2>
    <p class="admin-stat-card__value"><?= (int) ($stats['active_products'] ?? 0) ?> / <?= (int) ($stats['total_products'] ?? 0) ?></p>
    <a class="admin-stat-card__meta" href="<?= e(url('/admin/products')) ?>"><?= (int) ($stats['total_ingredients'] ?? 0) ?> nguyên liệu Salad →</a>
  </article>

  <article class="admin-stat-card">
    <h2 class="admin-stat-card__label">Thành viên & Liên hệ mới</h2>
    <p class="admin-stat-card__value"><?= (int) ($stats['total_members'] ?? 0) ?></p>
    <a class="admin-stat-card__meta" href="<?= e(url('/admin/contacts?status=unread')) ?>"><?= $unreadContacts ?> liên hệ chưa đọc →</a>
  </article>
</section>

<!-- Lối tắt quản trị nhanh -->
<section class="admin-section-box" aria-label="Lối tắt quản trị nhanh">
  <h2 class="admin-section-box__title">Lối tắt quản trị nhanh</h2>
  <div class="admin-quick-links">
    <a href="<?= e(url('/admin/products')) ?>" class="admin-btn admin-btn--primary">Sản phẩm & Bảng giá</a>
    <a href="<?= e(url('/admin/orders')) ?>" class="admin-btn admin-btn--info">Giỏ hàng & Đơn hàng</a>
    <a href="<?= e(url('/admin/users')) ?>" class="admin-btn admin-btn--info">Quản lý người dùng</a>
    <a href="<?= e(url('/admin/contacts')) ?>" class="admin-btn admin-btn--warning">Liên hệ khách hàng (<?= $unreadContacts ?>)</a>
    <a href="<?= e(url('/admin/news')) ?>" class="admin-btn admin-btn--info">Tin tức & SEO (<?= (int) ($stats['published_posts'] ?? 0) ?> bài)</a>
    <a href="<?= e(url('/admin/comments')) ?>" class="admin-btn admin-btn--warning">Duyệt bình luận (<?= $pendingComments ?>)</a>
    <a href="<?= e(url('/admin/about')) ?>" class="admin-btn admin-btn--info">Trang Giới thiệu</a>
    <a href="<?= e(url('/admin/faqs')) ?>" class="admin-btn admin-btn--info">Câu hỏi FAQ</a>
  </div>
</section>

<!-- Bảng đơn hàng gần đây -->
<section class="admin-card" aria-label="Đơn hàng gần đây" style="margin-bottom: 20px;">
  <div class="admin-card-head">
    <h2 class="admin-card-head__title">Đơn hàng gần đây</h2>
    <a href="<?= e(url('/admin/orders')) ?>" class="admin-btn admin-btn--info admin-btn--sm">Xem tất cả</a>
  </div>

  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th scope="col">Mã đơn</th>
          <th scope="col">Khách hàng</th>
          <th scope="col">Ngày đặt</th>
          <th scope="col">Tổng tiền</th>
          <th scope="col">Trạng thái</th>
          <th scope="col">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($recentOrders)): ?>
          <tr>
            <td colspan="6" style="text-align:center;padding:24px;color:var(--text-muted);">Chưa có đơn hàng nào trên hệ thống.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($recentOrders as $order): ?>
            <?php
              $stKey = (string) ($order['status'] ?? 'pending');
              $badge = $orderBadgeMap[$stKey] ?? $orderBadgeMap['pending'];
              $dateStr = !empty($order['created_at']) ? date('d/m/Y H:i', strtotime((string) $order['created_at'])) : '—';
            ?>
            <tr>
              <td><strong><?= e((string) $order['order_code']) ?></strong></td>
              <td>
                <strong><?= e((string) $order['customer_name']) ?></strong>
                <div style="font-size:12px;color:var(--text-muted);"><?= e((string) ($order['customer_phone'] ?? '')) ?></div>
              </td>
              <td><?= e($dateStr) ?></td>
              <td><strong><?= e(format_vnd($order['total'])) ?></strong></td>
              <td><span class="admin-badge <?= e($badge['cls']) ?>"><?= e($badge['label']) ?></span></td>
              <td>
                <div class="admin-actions">
                  <a href="<?= e(url('/admin/orders?keyword=' . rawurlencode((string) $order['order_code']))) ?>" class="admin-btn admin-btn--info admin-btn--sm">Chi tiết</a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<!-- Bảng liên hệ khách hàng gần đây -->
<section class="admin-card" aria-label="Liên hệ khách hàng gần đây">
  <div class="admin-card-head">
    <h2 class="admin-card-head__title">Liên hệ khách hàng gần đây</h2>
    <a href="<?= e(url('/admin/contacts')) ?>" class="admin-btn admin-btn--info admin-btn--sm">Quản lý liên hệ</a>
  </div>

  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th scope="col">Mã</th>
          <th scope="col">Người gửi</th>
          <th scope="col">Chủ đề</th>
          <th scope="col">Ngày gửi</th>
          <th scope="col">Trạng thái</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($recentContacts)): ?>
          <tr>
            <td colspan="5" style="text-align:center;padding:24px;color:var(--text-muted);">Chưa có yêu cầu liên hệ nào.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($recentContacts as $c): ?>
            <?php
              $cstKey = (string) ($c['status'] ?? 'unread');
              $cBadge = $contactBadgeMap[$cstKey] ?? $contactBadgeMap['unread'];
              $cDate = !empty($c['created_at']) ? date('d/m/Y', strtotime((string) $c['created_at'])) : '—';
            ?>
            <tr>
              <td><strong><?= e((string) $c['contact_code']) ?></strong></td>
              <td><?= e((string) $c['name']) ?></td>
              <td><?= e((string) $c['subject']) ?></td>
              <td><?= e($cDate) ?></td>
              <td><span class="admin-badge <?= e($cBadge['cls']) ?>"><?= e($cBadge['label']) ?></span></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>