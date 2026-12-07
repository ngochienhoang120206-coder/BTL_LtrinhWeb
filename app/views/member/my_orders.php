<?php
declare(strict_types=1);

$avatarPath = !empty($user['avatar']) ? (string) $user['avatar'] : 'assets/images/avatars/avatar-default.png';
$avatarUrl = asset($avatarPath);
$statusMeta = OrderModel::STATUS_META;
$paymentLabels = OrderModel::PAYMENT_LABELS;
$queryParams = $selectedStatus !== '' ? ['status' => $selectedStatus] : [];
?>
<div class="container cart-orders-container">
  <nav class="commerce-breadcrumb" aria-label="Đường dẫn">
    <a href="<?= e(url('/')) ?>">Trang chủ</a>
    <span aria-hidden="true">/</span>
    <a href="<?= e(url('/tai-khoan/ho-so')) ?>">Tài khoản</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">Đơn hàng của tôi</span>
  </nav>

  <div class="commerce-page-heading">
    <div>
      <p class="commerce-eyebrow">Khu vực thành viên</p>
      <h1>Xin chào, <?= e((string) $user['name']) ?>!</h1>
      <p class="commerce-lead">Theo dõi trạng thái đơn hàng và những món ngon bạn đã đặt tại Verde Sana.</p>
    </div>
    <a class="commerce-primary-button heading-action" href="<?= e(url('/san-pham')) ?>">Khám phá thực đơn</a>
  </div>

  <div class="member-layout">
    <!-- Sidebar tài khoản thành viên -->
    <aside class="commerce-card member-sidebar" aria-label="Điều hướng tài khoản">
      <div class="member-profile">
        <img src="<?= e($avatarUrl) ?>" alt="Ảnh đại diện <?= e((string) $user['name']) ?>" width="46" height="46" style="width:46px;height:46px;border-radius:50%;object-fit:cover;flex:0 0 46px;">
        <div>
          <strong><?= e((string) $user['name']) ?></strong>
          <span><?= e((string) $user['email']) ?></span>
        </div>
      </div>

      <nav class="member-nav" aria-label="Các mục tài khoản">
        <a href="<?= e(url('/tai-khoan/ho-so')) ?>">Hồ sơ cá nhân</a>
        <a class="is-current" href="<?= e(url('/tai-khoan/don-hang')) ?>" aria-current="page">Lịch sử đơn hàng</a>
        <a href="<?= e(url('/tai-khoan/doi-mat-khau')) ?>">Đổi mật khẩu</a>
        <form action="<?= e(url('/dang-xuat')) ?>" method="post" style="margin:0;">
          <?= csrf_field() ?>
          <button type="submit" style="width:100%;padding:10px 12px;border:0;border-radius:8px;background:transparent;color:#b91c1c;font-family:inherit;font-size:12px;font-weight:600;text-align:left;cursor:pointer;">Đăng xuất</button>
        </form>
      </nav>
    </aside>

    <!-- Bảng lịch sử đơn hàng -->
    <section class="commerce-card member-orders-card" aria-labelledby="member-orders-title">
      <div class="commerce-card__heading member-orders-heading">
        <div>
          <h2 id="member-orders-title">Lịch sử đơn hàng</h2>
          <p><?= e($paginator->summary('đơn hàng')) ?></p>
        </div>

        <form class="member-order-filter" action="<?= e(url('/tai-khoan/don-hang')) ?>" method="get">
          <label for="memberOrderStatus" class="visually-hidden">Lọc đơn hàng theo trạng thái</label>
          <select id="memberOrderStatus" name="status" class="commerce-input" onchange="this.form.submit()">
            <option value="">Tất cả trạng thái</option>
            <?php foreach ($statusMeta as $stKey => $stInfo): ?>
              <option value="<?= e($stKey) ?>"<?= $selectedStatus === $stKey ? ' selected' : '' ?>><?= e($stInfo['label']) ?></option>
            <?php endforeach; ?>
          </select>
        </form>
      </div>

      <div class="commerce-table-wrap">
        <table class="commerce-table orders-table">
          <caption class="visually-hidden">Lịch sử đơn hàng thành viên</caption>
          <thead>
            <tr>
              <th scope="col">Mã đơn / Ngày đặt</th>
              <th scope="col">Món ăn</th>
              <th scope="col">Tổng tiền</th>
              <th scope="col">Trạng thái</th>
              <th scope="col">Chi tiết</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($orders)): ?>
              <tr>
                <td colspan="5" class="member-empty-state">
                  <p style="margin:0 0 12px;">Bạn chưa có đơn hàng nào<?= $selectedStatus !== '' ? ' ở trạng thái này' : '' ?>.</p>
                  <a class="commerce-text-link" href="<?= e(url('/san-pham')) ?>">Đặt món đầu tiên ngay →</a>
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($orders as $order): ?>
                <?php
                  $oid = (int) $order['id'];
                  $stKey = (string) ($order['status'] ?? 'pending');
                  $st = $statusMeta[$stKey] ?? $statusMeta['pending'];
                  $orderDate = !empty($order['created_at']) ? date('d/m/Y · H:i', strtotime((string) $order['created_at'])) : '—';
                  $payLabel = $paymentLabels[(string) ($order['payment_method'] ?? 'cod')] ?? 'COD';
                ?>
                <tr>
                  <td>
                    <div class="order-reference">
                      <strong><?= e((string) $order['order_code']) ?></strong>
                      <span><?= e($orderDate) ?></span>
                    </div>
                  </td>
                  <td>
                    <div class="order-items-summary"><?= e((string) ($order['items_summary'] ?: '—')) ?></div>
                  </td>
                  <td class="order-total"><?= e(format_vnd($order['total'])) ?></td>
                  <td>
                    <span class="order-status <?= e($st['css']) ?>"><?= e($st['label']) ?></span>
                  </td>
                  <td>
                    <button
                      type="button"
                      class="order-detail-button"
                      data-toggle-order-detail="order-detail-<?= $oid ?>"
                      aria-expanded="false"
                    >Xem chi tiết</button>
                  </td>
                </tr>

                <!-- Dòng chi tiết mở rộng -->
                <tr id="order-detail-<?= $oid ?>" class="order-detail-row" hidden>
                  <td colspan="5">
                    <div class="order-detail-content">
                      <p style="margin:0 0 6px;">
                        <strong>Người nhận:</strong> <?= e((string) $order['customer_name']) ?> •
                        <strong>SĐT:</strong> <?= e((string) $order['customer_phone']) ?> •
                        <strong>Khung giờ giao:</strong> <?= e((string) ($order['delivery_slot'] ?: 'Trong ngày')) ?>
                      </p>
                      <p style="margin:0 0 6px;">
                        <strong>Địa chỉ giao hàng:</strong> <?= e((string) $order['customer_address']) ?>
                      </p>
                      <p style="margin:0 0 8px;">
                        <strong>Thanh toán:</strong> <?= e($payLabel) ?>
                        <?php if (!empty($order['dietary_note'])): ?>
                          • <strong>Ghi chú ăn kiêng:</strong> <?= e((string) $order['dietary_note']) ?>
                        <?php endif; ?>
                      </p>

                      <strong>Danh sách món đã đặt:</strong>
                      <ul style="margin:6px 0 8px 18px;padding:0;">
                        <?php foreach ($order['items'] as $it): ?>
                          <li>
                            <strong><?= e((string) $it['name']) ?></strong> × <?= (int) $it['quantity'] ?>
                            (<?= e(format_vnd((int) $it['unit_price'] * (int) $it['quantity'])) ?>)
                            <?php if (!empty($it['detail_text'])): ?>
                              — <span><?= e((string) $it['detail_text']) ?></span>
                            <?php endif; ?>
                          </li>
                        <?php endforeach; ?>
                      </ul>

                      <p style="margin:0;">
                        Tạm tính: <strong><?= e(format_vnd($order['subtotal'])) ?></strong> •
                        Phí giao hàng: <strong><?= (int) $order['delivery_fee'] === 0 ? 'Miễn phí' : e(format_vnd($order['delivery_fee'])) ?></strong> •
                        Tổng cộng: <strong><?= e(format_vnd($order['total'])) ?></strong>
                      </p>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?php if ($paginator->totalPages > 1): ?>
        <div class="commerce-pagination">
          <p class="pagination-info"><?= e($paginator->summary('đơn hàng')) ?></p>
          <nav aria-label="Phân trang đơn hàng">
            <ul class="page-list">
              <li>
                <?php if ($paginator->currentPage <= 1): ?>
                  <button type="button" disabled>‹</button>
                <?php else: ?>
                  <a class="order-detail-button" href="<?= e($paginator->pageUrl($paginator->currentPage - 1, '/tai-khoan/don-hang', $queryParams)) ?>">‹</a>
                <?php endif; ?>
              </li>
              <?php for ($p = 1; $p <= $paginator->totalPages; $p++): ?>
                <li>
                  <a
                    class="order-detail-button"
                    style="<?= $p === $paginator->currentPage ? 'background:var(--color-primary);color:#fff;border-color:var(--color-primary);' : '' ?>"
                    href="<?= e($paginator->pageUrl($p, '/tai-khoan/don-hang', $queryParams)) ?>"
                    <?= $p === $paginator->currentPage ? 'aria-current="page"' : '' ?>
                  ><?= $p ?></a>
                </li>
              <?php endfor; ?>
              <li>
                <?php if ($paginator->currentPage >= $paginator->totalPages): ?>
                  <button type="button" disabled>›</button>
                <?php else: ?>
                  <a class="order-detail-button" href="<?= e($paginator->pageUrl($paginator->currentPage + 1, '/tai-khoan/don-hang', $queryParams)) ?>">›</a>
                <?php endif; ?>
              </li>
            </ul>
          </nav>
        </div>
      <?php endif; ?>
    </section>
  </div>
</div>

<script>
(function () {
  'use strict';
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-toggle-order-detail]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const targetId = btn.getAttribute('data-toggle-order-detail');
        const row = targetId ? document.getElementById(targetId) : null;
        if (!row) return;
        const willOpen = row.hidden;
        row.hidden = !willOpen;
        btn.setAttribute('aria-expanded', String(willOpen));
        btn.textContent = willOpen ? 'Thu gọn' : 'Xem chi tiết';
      });
    });
  });
})();
</script>