<?php
declare(strict_types=1);

$items = $cartSummary['items'] ?? [];
$itemCount = (int) ($cartSummary['item_count'] ?? 0);
$subtotal = (int) ($cartSummary['subtotal'] ?? 0);
$deliveryFee = (int) ($cartSummary['delivery_fee'] ?? 0);
$total = (int) ($cartSummary['total'] ?? 0);
$remainingForFree = max(0, FREE_SHIPPING_THRESHOLD - $subtotal);
?>
<div class="container cart-orders-container">
  <nav class="commerce-breadcrumb" aria-label="Đường dẫn">
    <a href="<?= e(url('/')) ?>">Trang chủ</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">Giỏ hàng</span>
  </nav>

  <div class="commerce-page-heading">
    <div>
      <p class="commerce-eyebrow">Món ngon đã chọn</p>
      <h1>Giỏ hàng của bạn</h1>
      <p class="commerce-lead">Kiểm tra món ăn và số lượng trước khi thanh toán.</p>
    </div>
    <?php if (!empty($items)): ?>
      <form action="<?= e(url('/gio-hang/xoa-tat-ca')) ?>" method="post" style="margin:0;">
        <?= csrf_field() ?>
        <button type="submit" class="cart-remove" onclick="return confirm('Bạn có chắc chắn muốn xóa toàn bộ món khỏi giỏ hàng?');">Xóa toàn bộ giỏ</button>
      </form>
    <?php endif; ?>
  </div>

  <div class="cart-layout">
    <!-- Bảng danh sách món trong giỏ -->
    <section class="commerce-card cart-items-card" aria-labelledby="cart-items-title">
      <div class="commerce-card__heading">
        <div>
          <h2 id="cart-items-title">Món trong giỏ</h2>
          <p><?= $itemCount > 0 ? ($itemCount . ' phần ăn đang chờ giao tươi') : 'Giỏ hàng hiện chưa có món nào' ?></p>
        </div>
      </div>

      <div class="commerce-table-wrap">
        <table class="commerce-table cart-table">
          <thead>
            <tr>
              <th scope="col">Sản phẩm</th>
              <th scope="col">Đơn giá</th>
              <th scope="col">Số lượng</th>
              <th scope="col">Tạm tính</th>
              <th scope="col"><span class="visually-hidden">Thao tác</span></th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($items)): ?>
              <tr>
                <td colspan="5" class="cart-empty-cell">
                  <strong>Giỏ hàng của bạn đang trống</strong>
                  <p style="margin: 8px 0 18px;">Hãy khám phá thực đơn Salad, Cold-Pressed Juice, Smoothie hoặc tự phối tô Salad theo sở thích.</p>
                  <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:10px;">
                    <a class="commerce-primary-button" href="<?= e(url('/san-pham')) ?>">Khám phá thực đơn</a>
                    <a class="btn btn--outline" href="<?= e(url('/tu-tron-salad')) ?>">Tự trộn Salad ngay</a>
                  </div>
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($items as $item): ?>
                <?php
                  $itemId = (int) $item['id'];
                  $qty = (int) $item['quantity'];
                  $img = !empty($item['image']) ? asset((string) $item['image']) : '';
                ?>
                <tr>
                  <td>
                    <div class="cart-product">
                      <?php if ($img !== ''): ?>
                        <img class="cart-product__image" src="<?= e($img) ?>" alt="<?= e((string) $item['name']) ?>" width="58" height="54">
                      <?php else: ?>
                        <span class="cart-product__placeholder" aria-hidden="true">🥗</span>
                      <?php endif; ?>
                      <div>
                        <span class="cart-product__name"><?= e((string) $item['name']) ?></span>
                        <?php if (!empty($item['detail_text'])): ?>
                          <span class="cart-product__details"><?= e((string) $item['detail_text']) ?></span>
                        <?php endif; ?>
                      </div>
                    </div>
                  </td>
                  <td class="cart-price"><?= e(format_vnd($item['unit_price'])) ?></td>
                  <td>
                    <div class="quantity-control" aria-label="Điều chỉnh số lượng <?= e((string) $item['name']) ?>">
                      <form action="<?= e(url('/gio-hang/cap-nhat')) ?>" method="post" style="margin:0;">
                        <?= csrf_field() ?>
                        <input type="hidden" name="item_id" value="<?= $itemId ?>">
                        <input type="hidden" name="quantity" value="<?= $qty - 1 ?>">
                        <button type="submit" aria-label="Giảm số lượng">−</button>
                      </form>
                      <output><?= $qty ?></output>
                      <form action="<?= e(url('/gio-hang/cap-nhat')) ?>" method="post" style="margin:0;">
                        <?= csrf_field() ?>
                        <input type="hidden" name="item_id" value="<?= $itemId ?>">
                        <input type="hidden" name="quantity" value="<?= $qty + 1 ?>">
                        <button type="submit" aria-label="Tăng số lượng">+</button>
                      </form>
                    </div>
                  </td>
                  <td class="cart-line-total"><?= e(format_vnd($item['line_total'])) ?></td>
                  <td>
                    <form action="<?= e(url('/gio-hang/xoa')) ?>" method="post" style="margin:0;">
                      <?= csrf_field() ?>
                      <input type="hidden" name="item_id" value="<?= $itemId ?>">
                      <button type="submit" class="cart-remove">Xóa</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

    <!-- Cột phải: Tóm tắt đơn hàng -->
    <aside class="commerce-card cart-summary" aria-labelledby="cart-summary-title">
      <h2 id="cart-summary-title">Tóm tắt đơn hàng</h2>

      <div class="summary-row">
        <span>Tạm tính</span>
        <strong><?= e(format_vnd($subtotal)) ?></strong>
      </div>

      <div class="summary-row">
        <span>Phí giao hàng</span>
        <strong><?= $subtotal > 0 && $deliveryFee === 0 ? 'Miễn phí' : e(format_vnd($deliveryFee)) ?></strong>
      </div>

      <p class="delivery-hint">
        <?php if ($subtotal === 0): ?>
          Miễn phí giao hàng cho đơn từ <?= e(format_vnd(FREE_SHIPPING_THRESHOLD)) ?>.
        <?php elseif ($remainingForFree > 0): ?>
          Mua thêm <?= e(format_vnd($remainingForFree)) ?> để được miễn phí giao hàng.
        <?php else: ?>
          Đơn hàng của bạn đã đủ điều kiện miễn phí giao hàng!
        <?php endif; ?>
      </p>

      <div class="summary-row summary-row--total">
        <span>Tổng thanh toán</span>
        <strong><?= e(format_vnd($total)) ?></strong>
      </div>

      <?php if (!empty($items)): ?>
        <a class="commerce-primary-button" href="<?= e(url('/thanh-toan')) ?>">Tiến hành thanh toán</a>
      <?php else: ?>
        <span class="commerce-primary-button" style="opacity:0.5;cursor:not-allowed;" aria-disabled="true">Tiến hành thanh toán</span>
      <?php endif; ?>

      <a class="commerce-secondary-link" href="<?= e(url('/san-pham')) ?>">Tiếp tục chọn món</a>
      <p class="cart-secure-note">Thanh toán khi nhận hàng hoặc chuyển khoản an toàn.</p>
    </aside>
  </div>
</div>