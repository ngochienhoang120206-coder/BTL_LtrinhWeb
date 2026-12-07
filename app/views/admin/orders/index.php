<?php
declare(strict_types=1);

$isOrdersTab = ($activeTab ?? 'orders') !== 'carts';
$statusMeta = OrderModel::STATUS_META;
$paymentLabels = OrderModel::PAYMENT_LABELS;

$cartStatusMeta = [
    'active'    => ['label' => 'Đang mua', 'cls' => 'admin-badge--info'],
    'ordered'   => ['label' => 'Đã đặt hàng', 'cls' => 'admin-badge--success'],
    'abandoned' => ['label' => 'Bỏ quên', 'cls' => 'admin-badge--warning'],
];

$hasOrderFilter = ($orderFilters['keyword'] ?? '') !== '' || ($orderFilters['status'] ?? '') !== '';
$hasCartFilter = ($cartFilters['cart_keyword'] ?? '') !== '' || ($cartFilters['cart_status'] ?? '') !== '';
?>
<div class="admin-page-head">
  <div>
    <p class="orders-admin-eyebrow">Kinh doanh & Salad</p>
    <h1 class="admin-page-title">Giỏ hàng & Đơn hàng</h1>
    <p class="orders-admin-intro">Theo dõi đơn đặt món, cập nhật tiến độ xử lý và chăm sóc giỏ hàng khách trực tiếp trên hệ thống.</p>
  </div>
  <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
    <span class="admin-badge admin-badge--warning">Chờ xác nhận: <?= (int) ($orderStats['pending_orders'] ?? 0) ?></span>
    <span class="admin-badge admin-badge--info">Đang xử lý: <?= (int) ($orderStats['processing_orders'] ?? 0) ?></span>
    <span class="admin-badge admin-badge--success">Doanh thu hoàn thành: <?= e(format_vnd($orderStats['completed_revenue'] ?? 0)) ?></span>
  </div>
</div>

<!-- 2 Tab chuyển đổi: Đơn hàng & Giỏ hàng -->
<div class="orders-admin-tabs" role="tablist" aria-label="Quản lý giao dịch">
  <button
    class="orders-admin-tab<?= $isOrdersTab ? ' is-active' : '' ?>"
    id="ordersTab"
    type="button"
    role="tab"
    aria-selected="<?= $isOrdersTab ? 'true' : 'false' ?>"
    aria-controls="ordersPanel"
    data-admin-tab="orders"
  >
    Đơn hàng <span class="tab-count"><?= (int) $orderPaginator->total ?></span>
  </button>

  <button
    class="orders-admin-tab<?= !$isOrdersTab ? ' is-active' : '' ?>"
    id="cartsTab"
    type="button"
    role="tab"
    aria-selected="<?= !$isOrdersTab ? 'true' : 'false' ?>"
    aria-controls="cartsPanel"
    data-admin-tab="carts"
  >
    Giỏ hàng <span class="tab-count"><?= (int) $cartPaginator->total ?></span>
  </button>
</div>

<!-- ==================== TAB 1: DANH SÁCH ĐƠN HÀNG ==================== -->
<section
  class="admin-card orders-admin-panel"
  id="ordersPanel"
  role="tabpanel"
  aria-labelledby="ordersTab"
  data-admin-panel="orders"
  <?= $isOrdersTab ? '' : 'hidden' ?>
>
  <h2 class="visually-hidden">Danh sách đơn hàng</h2>

  <div class="admin-toolbar">
    <form class="admin-filter-form" action="<?= e(url('/admin/orders')) ?>" method="get">
      <input type="hidden" name="tab" value="orders">
      <label class="visually-hidden" for="adminOrderSearch">Tìm kiếm đơn hàng</label>
      <input
        class="admin-input"
        id="adminOrderSearch"
        name="keyword"
        type="search"
        value="<?= e($orderFilters['keyword'] ?? '') ?>"
        placeholder="Mã đơn, họ tên, SĐT, email..."
      >
      <label class="visually-hidden" for="adminOrderStatusFilter">Lọc đơn hàng theo trạng thái</label>
      <select class="admin-select" id="adminOrderStatusFilter" name="status">
        <option value="">Tất cả trạng thái</option>
        <?php foreach ($statusMeta as $stKey => $stInfo): ?>
          <option value="<?= e($stKey) ?>"<?= ($orderFilters['status'] ?? '') === $stKey ? ' selected' : '' ?>>
            <?= e($stInfo['label']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <button class="admin-btn admin-btn--primary" type="submit">Lọc đơn hàng</button>
      <?php if ($hasOrderFilter): ?>
        <a class="admin-btn admin-btn--info" href="<?= e(url('/admin/orders')) ?>">Đặt lại</a>
      <?php endif; ?>
    </form>
  </div>

  <div class="admin-table-wrap">
    <table class="admin-table orders-admin-table">
      <caption class="visually-hidden">Danh sách đơn hàng khách hàng</caption>
      <thead>
        <tr>
          <th scope="col">Mã đơn / Ngày đặt</th>
          <th scope="col">Khách hàng</th>
          <th scope="col">Món trong đơn</th>
          <th scope="col">Tổng tiền</th>
          <th scope="col">Trạng thái</th>
          <th scope="col">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($orders)): ?>
          <tr>
            <td colspan="6" class="orders-admin-empty">Không tìm thấy đơn hàng nào phù hợp với điều kiện lọc.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($orders as $order): ?>
            <?php
              $oid = (int) $order['id'];
              $stKey = (string) ($order['status'] ?? 'pending');
              $st = $statusMeta[$stKey] ?? $statusMeta['pending'];
              $createdText = !empty($order['created_at']) ? date('d/m/Y H:i', strtotime((string) $order['created_at'])) : '—';
              $payLabel = $paymentLabels[(string) ($order['payment_method'] ?? 'cod')] ?? 'COD';
            ?>
            <tr>
              <td>
                <strong><?= e((string) $order['order_code']) ?></strong>
                <span class="admin-order-date"><?= e($createdText) ?></span>
              </td>
              <td>
                <strong><?= e((string) $order['customer_name']) ?></strong>
                <span class="admin-order-date"><?= e((string) $order['customer_phone']) ?></span>
              </td>
              <td>
                <div class="admin-order-items-summary"><?= e((string) ($order['items_summary'] ?: '—')) ?></div>
              </td>
              <td class="order-total"><?= e(format_vnd($order['total'])) ?></td>
              <td>
                <span class="order-status <?= e($st['css']) ?>"><?= e($st['label']) ?></span>
              </td>
              <td>
                <div class="admin-actions" style="flex-wrap:nowrap;">
                  <form action="<?= e(url('/admin/orders/' . $oid . '/status')) ?>" method="post" style="display:inline-flex;gap:6px;align-items:center;margin:0;">
                    <?= csrf_field() ?>
                    <select class="admin-select" name="status" aria-label="Cập nhật trạng thái đơn <?= e((string) $order['order_code']) ?>">
                      <?php foreach ($statusMeta as $optKey => $optInfo): ?>
                        <option value="<?= e($optKey) ?>"<?= $stKey === $optKey ? ' selected' : '' ?>>
                          <?= e($optInfo['label']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="admin-btn admin-btn--primary admin-btn--sm">Lưu</button>
                  </form>

                  <button
                    type="button"
                    class="admin-inline-action"
                    data-toggle-admin-row="admin-order-detail-<?= $oid ?>"
                    aria-expanded="false"
                  >Chi tiết</button>
                </div>
              </td>
            </tr>

            <!-- Dòng chi tiết mở rộng cho đơn hàng -->
            <tr id="admin-order-detail-<?= $oid ?>" class="orders-admin-row-detail" hidden>
              <td colspan="6">
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px;">
                  <div>
                    <p style="margin:0 0 6px;"><strong>Email:</strong> <?= e((string) ($order['customer_email'] ?: 'Không có')) ?></p>
                    <p style="margin:0 0 6px;"><strong>Địa chỉ giao:</strong> <?= e((string) $order['customer_address']) ?></p>
                    <p style="margin:0 0 6px;"><strong>Khung giờ giao:</strong> <?= e((string) ($order['delivery_slot'] ?: 'Trong ngày')) ?></p>
                    <p style="margin:0 0 6px;"><strong>Thanh toán:</strong> <?= e($payLabel) ?></p>
                    <?php if (!empty($order['dietary_note'])): ?>
                      <p style="margin:0;"><strong>Ghi chú ăn kiêng:</strong> <?= e((string) $order['dietary_note']) ?></p>
                    <?php endif; ?>
                  </div>

                  <div>
                    <strong>Chi tiết các món (<?= count($order['items']) ?> dòng):</strong>
                    <div class="admin-order-items" style="margin-top:6px;">
                      <?php foreach ($order['items'] as $it): ?>
                        <div>
                          <strong><?= e((string) $it['name']) ?></strong> × <?= (int) $it['quantity'] ?>
                          — <?= e(format_vnd((int) $it['unit_price'] * (int) $it['quantity'])) ?>
                          <?php if (!empty($it['detail_text'])): ?>
                            <br><span><?= e((string) $it['detail_text']) ?></span>
                          <?php endif; ?>
                        </div>
                      <?php endforeach; ?>
                    </div>
                    <p style="margin:8px 0 0;">
                      Tạm tính: <strong><?= e(format_vnd($order['subtotal'])) ?></strong> •
                      Phí giao: <strong><?= (int) $order['delivery_fee'] === 0 ? 'Miễn phí' : e(format_vnd($order['delivery_fee'])) ?></strong> •
                      Tổng cộng: <strong><?= e(format_vnd($order['total'])) ?></strong>
                    </p>
                  </div>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="admin-pagination-bar">
    <p class="admin-pagination-info"><?= e($orderPaginator->summary('đơn hàng')) ?></p>
    <nav aria-label="Phân trang danh sách đơn hàng">
      <?= $orderPaginator->render('/admin/orders', array_merge($orderFilters, ['tab' => 'orders']), 'admin') ?>
    </nav>
  </div>
</section>

<!-- ==================== TAB 2: DANH SÁCH GIỎ HÀNG ==================== -->
<section
  class="admin-card orders-admin-panel"
  id="cartsPanel"
  role="tabpanel"
  aria-labelledby="cartsTab"
  data-admin-panel="carts"
  <?= !$isOrdersTab ? '' : 'hidden' ?>
>
  <h2 class="visually-hidden">Danh sách giỏ hàng</h2>

  <div class="admin-toolbar">
    <form class="admin-filter-form" action="<?= e(url('/admin/orders')) ?>" method="get">
      <input type="hidden" name="tab" value="carts">
      <label class="visually-hidden" for="adminCartSearch">Tìm kiếm giỏ hàng</label>
      <input
        class="admin-input"
        id="adminCartSearch"
        name="cart_keyword"
        type="search"
        value="<?= e($cartFilters['cart_keyword'] ?? '') ?>"
        placeholder="Mã giỏ, khách hàng, email..."
      >
      <label class="visually-hidden" for="adminCartStatusFilter">Lọc giỏ hàng theo trạng thái</label>
      <select class="admin-select" id="adminCartStatusFilter" name="cart_status">
        <option value="">Tất cả trạng thái</option>
        <option value="active"<?= ($cartFilters['cart_status'] ?? '') === 'active' ? ' selected' : '' ?>>Đang mua</option>
        <option value="ordered"<?= ($cartFilters['cart_status'] ?? '') === 'ordered' ? ' selected' : '' ?>>Đã đặt hàng</option>
        <option value="abandoned"<?= ($cartFilters['cart_status'] ?? '') === 'abandoned' ? ' selected' : '' ?>>Bỏ quên</option>
      </select>
      <button class="admin-btn admin-btn--primary" type="submit">Lọc giỏ hàng</button>
      <?php if ($hasCartFilter): ?>
        <a class="admin-btn admin-btn--info" href="<?= e(url('/admin/orders?tab=carts')) ?>">Đặt lại</a>
      <?php endif; ?>
    </form>
  </div>

  <div class="admin-table-wrap">
    <table class="admin-table orders-admin-table">
      <caption class="visually-hidden">Danh sách giỏ hàng khách hàng</caption>
      <thead>
        <tr>
          <th scope="col">Mã giỏ / Khách hàng</th>
          <th scope="col">Món trong giỏ</th>
          <th scope="col">Giá trị giỏ</th>
          <th scope="col">Cập nhật gần nhất</th>
          <th scope="col">Trạng thái</th>
          <th scope="col">Cập nhật</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($carts)): ?>
          <tr>
            <td colspan="6" class="orders-admin-empty">Không tìm thấy giỏ hàng nào phù hợp với điều kiện lọc.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($carts as $cart): ?>
            <?php
              $cid = (int) $cart['id'];
              $cstKey = (string) ($cart['status'] ?? 'active');
              $cst = $cartStatusMeta[$cstKey] ?? $cartStatusMeta['active'];
              $updatedText = !empty($cart['updated_at']) ? date('d/m/Y H:i', strtotime((string) $cart['updated_at'])) : '—';
              $customerTitle = !empty($cart['user_name'])
                  ? (string) $cart['user_name']
                  : 'Khách vãng lai';
              $customerSub = !empty($cart['user_email'])
                  ? (string) $cart['user_email']
                  : ('Phiên: ' . mb_substr((string) ($cart['session_id'] ?? ''), 0, 14) . '...');
            ?>
            <tr>
              <td>
                <strong><?= e((string) $cart['cart_code']) ?></strong> — <?= e($customerTitle) ?>
                <span class="admin-order-date"><?= e($customerSub) ?></span>
              </td>
              <td>
                <?php if (empty($cart['items'])): ?>
                  <span style="color:var(--text-muted);">Giỏ trống</span>
                <?php else: ?>
                  <div class="admin-order-items">
                    <?php foreach ($cart['items'] as $ci): ?>
                      <div>
                        <strong><?= e((string) $ci['name']) ?></strong> × <?= (int) $ci['quantity'] ?>
                        <?php if (!empty($ci['detail_text'])): ?>
                          <span>(<?= e((string) $ci['detail_text']) ?>)</span>
                        <?php endif; ?>
                      </div>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </td>
              <td class="order-total">
                <?= e(format_vnd($cart['subtotal'])) ?>
                <span class="admin-order-date"><?= (int) $cart['total_qty'] ?> món</span>
              </td>
              <td><?= e($updatedText) ?></td>
              <td><span class="admin-badge <?= e($cst['cls']) ?>"><?= e($cst['label']) ?></span></td>
              <td>
                <form action="<?= e(url('/admin/carts/' . $cid . '/status')) ?>" method="post" style="display:inline-flex;gap:6px;align-items:center;margin:0;">
                  <?= csrf_field() ?>
                  <select class="admin-select" name="status" aria-label="Cập nhật trạng thái giỏ <?= e((string) $cart['cart_code']) ?>">
                    <?php foreach ($cartStatusMeta as $cKey => $cInfo): ?>
                      <option value="<?= e($cKey) ?>"<?= $cstKey === $cKey ? ' selected' : '' ?>>
                        <?= e($cInfo['label']) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                  <button type="submit" class="admin-btn admin-btn--info admin-btn--sm">Lưu</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="admin-pagination-bar">
    <p class="admin-pagination-info"><?= e($cartPaginator->summary('giỏ hàng')) ?></p>
    <nav aria-label="Phân trang danh sách giỏ hàng">
      <?= $cartPaginator->render('/admin/orders', array_merge($cartFilters, ['tab' => 'carts']), 'admin') ?>
    </nav>
  </div>
</section>

<script>
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    // 1. Chuyển đổi 2 Tab Đơn hàng / Giỏ hàng
    const tabs = document.querySelectorAll('[data-admin-tab]');
    const panels = document.querySelectorAll('[data-admin-panel]');

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        const target = tab.getAttribute('data-admin-tab');
        tabs.forEach(function (t) {
          const active = t.getAttribute('data-admin-tab') === target;
          t.classList.toggle('is-active', active);
          t.setAttribute('aria-selected', String(active));
        });
        panels.forEach(function (panel) {
          panel.hidden = panel.getAttribute('data-admin-panel') !== target;
        });
      });
    });

    // 2. Mở rộng / Thu gọn dòng chi tiết đơn hàng
    document.querySelectorAll('[data-toggle-admin-row]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const rowId = btn.getAttribute('data-toggle-admin-row');
        const row = rowId ? document.getElementById(rowId) : null;
        if (!row) return;
        const willOpen = row.hidden;
        row.hidden = !willOpen;
        btn.setAttribute('aria-expanded', String(willOpen));
        btn.textContent = willOpen ? 'Thu gọn' : 'Chi tiết';
      });
    });
  });
})();
</script>