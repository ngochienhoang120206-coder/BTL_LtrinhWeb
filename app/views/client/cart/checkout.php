<?php
declare(strict_types=1);

$items = $cartSummary['items'] ?? [];
$itemCount = (int) ($cartSummary['item_count'] ?? 0);
$subtotal = (int) ($cartSummary['subtotal'] ?? 0);
$deliveryFee = (int) ($cartSummary['delivery_fee'] ?? 0);
$total = (int) ($cartSummary['total'] ?? 0);

$selectedSlot = old('delivery_slot', '12:00–15:00');
$selectedPayment = old('payment_method', 'cod');
?>
<div class="container cart-orders-container">
  <nav class="commerce-breadcrumb" aria-label="Đường dẫn">
    <a href="<?= e(url('/')) ?>">Trang chủ</a>
    <span aria-hidden="true">/</span>
    <a href="<?= e(url('/gio-hang')) ?>">Giỏ hàng</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">Thanh toán</span>
  </nav>

  <div class="commerce-page-heading">
    <div>
      <p class="commerce-eyebrow">Giao tươi trong ngày</p>
      <h1>Thanh toán</h1>
      <p class="commerce-lead">Điền thông tin nhận hàng để chúng tôi chuẩn bị đơn thật tươi ngon.</p>
    </div>
    <a class="commerce-back-link" href="<?= e(url('/gio-hang')) ?>">← Quay lại giỏ hàng</a>
  </div>

  <div class="checkout-layout">
    <!-- Cột trái: Biểu mẫu thông tin giao hàng -->
    <section class="commerce-card checkout-form-card" aria-labelledby="delivery-title">
      <div class="commerce-card__heading">
        <div>
          <h2 id="delivery-title">Thông tin người nhận</h2>
          <p>Các trường có dấu <span class="required-mark" aria-hidden="true">*</span> là bắt buộc.</p>
        </div>
        <span class="checkout-step"><span class="visually-hidden">Bước 1 trên 2</span>01 <span aria-hidden="true">/ 02</span></span>
      </div>

      <form id="checkoutForm" class="commerce-form" action="<?= e(url('/thanh-toan')) ?>" method="post" data-validate="true" novalidate>
        <?= csrf_field() ?>

        <div class="form-field">
          <label for="customerName">Họ và tên <span class="required-mark" aria-hidden="true">*</span></label>
          <input class="commerce-input" id="customerName" name="name" type="text" value="<?= e(old('name', (string) ($prefill['name'] ?? ''))) ?>" autocomplete="name" placeholder="Nguyễn Văn An" required minlength="2" maxlength="100" data-msg-required="Vui lòng nhập họ và tên người nhận.">
        </div>

        <div class="form-grid-two">
          <div class="form-field">
            <label for="customerPhone">Số điện thoại <span class="required-mark" aria-hidden="true">*</span></label>
            <input class="commerce-input" id="customerPhone" name="phone" type="tel" value="<?= e(old('phone', (string) ($prefill['phone'] ?? ''))) ?>" inputmode="tel" autocomplete="tel" placeholder="0901234567" data-rule="phone" required data-msg-required="Vui lòng nhập số điện thoại.">
          </div>
          <div class="form-field">
            <label for="customerEmail">Email <span class="required-mark" aria-hidden="true">*</span></label>
            <input class="commerce-input" id="customerEmail" name="email" type="email" value="<?= e(old('email', (string) ($prefill['email'] ?? ''))) ?>" autocomplete="email" placeholder="ban@example.com" required maxlength="150" data-msg-required="Vui lòng nhập email.">
          </div>
        </div>

        <div class="form-field">
          <label for="deliveryAddress">Địa chỉ giao hàng chi tiết <span class="required-mark" aria-hidden="true">*</span></label>
          <input class="commerce-input" id="deliveryAddress" name="address" type="text" value="<?= e(old('address', (string) ($prefill['address'] ?? ''))) ?>" autocomplete="address-line1" placeholder="Số nhà, tên đường, phường/xã, quận/huyện" required minlength="8" maxlength="500" data-msg-required="Vui lòng nhập địa chỉ giao hàng.">
        </div>

        <div class="form-field">
          <label for="deliverySlot">Khung giờ giao tươi <span class="required-mark" aria-hidden="true">*</span></label>
          <select class="commerce-input" id="deliverySlot" name="delivery_slot" required data-msg-required="Vui lòng chọn khung giờ giao hàng.">
            <option value="">Chọn khung giờ nhận hàng</option>
            <?php foreach ($deliverySlots as $slot): ?>
              <option value="<?= e($slot) ?>"<?= $selectedSlot === $slot ? ' selected' : '' ?>><?= e(str_replace('–', ' – ', $slot)) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-field">
          <label for="dietaryNote">Ghi chú ăn kiêng <span class="optional-note">(không bắt buộc)</span></label>
          <textarea class="commerce-input commerce-textarea" id="dietaryNote" name="dietary_note" rows="3" maxlength="500" placeholder="Ví dụ: để sốt riêng, không hành, dị ứng hạt..."><?= e(old('dietary_note')) ?></textarea>
        </div>

        <div class="form-field">
          <label for="paymentMethod">Phương thức thanh toán <span class="required-mark" aria-hidden="true">*</span></label>
          <select class="commerce-input" id="paymentMethod" name="payment_method" required data-msg-required="Vui lòng chọn phương thức thanh toán.">
            <option value="cod"<?= $selectedPayment === 'cod' ? ' selected' : '' ?>>Thanh toán khi nhận hàng (COD)</option>
            <option value="bank_transfer"<?= $selectedPayment === 'bank_transfer' ? ' selected' : '' ?>>Chuyển khoản ngân hàng</option>
          </select>
          <p class="field-help" id="paymentHelp">Thanh toán trực tiếp bằng tiền mặt hoặc quét QR cho nhân viên giao hàng.</p>
        </div>

        <button class="commerce-primary-button commerce-submit" type="submit">Đặt hàng (<?= e(format_vnd($total)) ?>)</button>
        <p class="form-privacy-note">Bằng việc đặt hàng, bạn đồng ý để Verde Sana sử dụng thông tin nhằm giao đơn hàng này.</p>
      </form>
    </section>

    <!-- Cột phải: Tóm tắt đơn hàng -->
    <aside class="commerce-card checkout-summary" aria-labelledby="checkout-summary-title">
      <div class="commerce-card__heading">
        <div>
          <h2 id="checkout-summary-title">Đơn hàng của bạn</h2>
          <p><?= $itemCount ?> phần ăn đã chọn</p>
        </div>
        <a class="commerce-text-link" href="<?= e(url('/gio-hang')) ?>">Chỉnh sửa</a>
      </div>

      <ul class="checkout-item-list">
        <?php foreach ($items as $item): ?>
          <li class="checkout-item">
            <div>
              <span class="checkout-item__name"><?= e((string) $item['name']) ?></span>
              <?php if (!empty($item['detail_text'])): ?>
                <span class="checkout-item__details"><?= e((string) $item['detail_text']) ?></span>
              <?php endif; ?>
            </div>
            <div style="text-align:right;">
              <span class="checkout-item__quantity">× <?= (int) $item['quantity'] ?></span><br>
              <span class="checkout-item__price"><?= e(format_vnd($item['line_total'])) ?></span>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>

      <div class="summary-row">
        <span>Tạm tính</span>
        <strong><?= e(format_vnd($subtotal)) ?></strong>
      </div>
      <div class="summary-row">
        <span>Phí giao hàng</span>
        <strong><?= $deliveryFee === 0 ? 'Miễn phí' : e(format_vnd($deliveryFee)) ?></strong>
      </div>
      <p class="delivery-hint">Miễn phí giao hàng cho đơn từ <?= e(format_vnd(FREE_SHIPPING_THRESHOLD)) ?>.</p>
      <div class="summary-row summary-row--total">
        <span>Tổng thanh toán</span>
        <strong><?= e(format_vnd($total)) ?></strong>
      </div>

      <p class="checkout-fresh-note"><span aria-hidden="true">✦</span> Món ăn được chuẩn bị tươi ngay sau khi xác nhận đơn.</p>
    </aside>
  </div>
</div>

<script>
(function () {
  'use strict';
  document.addEventListener('DOMContentLoaded', function () {
    const paymentSelect = document.getElementById('paymentMethod');
    const paymentHelp = document.getElementById('paymentHelp');

    function syncPaymentNote() {
      if (!paymentSelect || !paymentHelp) return;
      if (paymentSelect.value === 'bank_transfer') {
        paymentHelp.textContent = 'Chuyển khoản: Công ty TNHH Verde Sana — Vietcombank CN TP.HCM — STK 0071001234567 (Nội dung: SĐT + Mã đơn).';
      } else {
        paymentHelp.textContent = 'Thanh toán trực tiếp bằng tiền mặt hoặc quét QR cho nhân viên giao hàng.';
      }
    }

    if (paymentSelect) {
      paymentSelect.addEventListener('change', syncPaymentNote);
      syncPaymentNote();
    }
  });
})();
</script>