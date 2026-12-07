<?php
declare(strict_types=1);

$catCss = 'product-category--' . (string) ($product['category_css'] ?? 'salad');
$mainImgUrl = asset((string) $product['image']);
$galleryImages = $product['detail_images'] ?? [];
$variants = $product['variants'] ?? [];
$hasVariants = count($variants) > 0;
$initialPrice = $hasVariants ? (int) ($variants[0]['price'] ?? $product['price']) : (int) $product['price'];
$initialVariantLabel = $hasVariants
    ? (string) ($variants[0]['label'] ?? '')
    : (string) ($product['serving'] ?? '');
$isLoggedIn = AuthMiddleware::check();

$fmtNum = static function ($v): string {
    if ($v === null || $v === '') {
        return '—';
    }
    return rtrim(rtrim(number_format((float) $v, 1, '.', ''), '0'), '.');
};
?>
<div class="container products-container product-detail-page">
  <nav class="products-breadcrumb" aria-label="Đường dẫn">
    <a href="<?= e(url('/')) ?>">Trang chủ</a>
    <span aria-hidden="true">/</span>
    <a href="<?= e(url('/san-pham')) ?>">Thực đơn</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page"><?= e((string) $product['name']) ?></span>
  </nav>

  <div class="product-detail-layout">
    <!-- Cột trái: Ảnh chính & Ảnh thu nhỏ -->
    <div class="product-gallery">
      <div class="product-gallery__main">
        <img id="detailMainImage" src="<?= e($mainImgUrl) ?>" alt="<?= e((string) $product['name']) ?>" width="720" height="560">
      </div>
      <div id="detailThumbnails" class="product-gallery__thumbs" role="group" aria-label="Ảnh sản phẩm">
        <button type="button" class="product-thumb is-active" data-gallery-image="<?= e($mainImgUrl) ?>" data-gallery-zoom="false" aria-label="Xem ảnh chính">
          <img src="<?= e($mainImgUrl) ?>" alt="" width="90" height="72">
        </button>

        <?php if (!empty($galleryImages)): ?>
          <?php foreach ($galleryImages as $idx => $gPath): ?>
            <?php $gUrl = asset((string) $gPath); ?>
            <button type="button" class="product-thumb" data-gallery-image="<?= e($gUrl) ?>" data-gallery-zoom="false" aria-label="Xem ảnh chi tiết <?= $idx + 1 ?>">
              <img src="<?= e($gUrl) ?>" alt="" width="90" height="72">
            </button>
          <?php endforeach; ?>
        <?php else: ?>
          <button type="button" class="product-thumb product-thumb--zoom" data-gallery-image="<?= e($mainImgUrl) ?>" data-gallery-zoom="true" aria-label="Xem ảnh cận cảnh">
            <img src="<?= e($mainImgUrl) ?>" alt="" width="90" height="72">
          </button>
        <?php endif; ?>
      </div>
    </div>

    <!-- Cột phải: Thông tin sản phẩm, Dinh dưỡng & Đặt hàng -->
    <div class="product-detail-copy">
      <span class="product-category <?= e($catCss) ?>"><?= e((string) ($product['category_name'] ?? 'Sản phẩm')) ?></span>
      <p class="products-eyebrow">Tươi mới mỗi ngày • Mã <?= e((string) $product['product_code']) ?></p>
      <h1><?= e((string) $product['name']) ?></h1>
      <p class="product-detail-description"><?= e((string) ($product['description'] ?? '')) ?></p>
      <?php if (!empty($product['long_description'])): ?>
        <p class="product-detail-description" style="margin-top: 10px;"><?= e((string) $product['long_description']) ?></p>
      <?php endif; ?>

      <?php if (!empty($product['ingredients_list'])): ?>
        <div class="detail-product-facts">
          <h2>Thành phần</h2>
          <ul>
            <?php foreach ($product['ingredients_list'] as $ing): ?>
              <li><?= e($ing) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if (!empty($product['sauce_list'])): ?>
        <div class="detail-product-facts">
          <h2>Tùy chọn Sauce</h2>
          <ul>
            <?php foreach ($product['sauce_list'] as $sauce): ?>
              <li><?= e($sauce) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <div class="detail-price-row">
        <strong id="detailPrice"><?= e(format_vnd($initialPrice)) ?></strong>
        <span>Giá bán niêm yết</span>
      </div>

      <?php if (!empty($product['serving'])): ?>
        <p class="detail-serving">Định lượng / khẩu phần: <strong><?= e((string) $product['serving']) ?></strong></p>
      <?php endif; ?>

      <form action="<?= e(url('/gio-hang/them')) ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="item_type" value="product">
        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
        <input type="hidden" id="detailVariantInput" name="variant_label" value="<?= e($initialVariantLabel) ?>">
        <input type="hidden" name="quantity" value="1">

        <?php if ($hasVariants): ?>
          <div class="detail-variant-row">
            <label for="productVariant">Dung tích / Phiên bản</label>
            <select id="productVariant">
              <?php foreach ($variants as $idx => $v): ?>
                <option
                  value="<?= $idx ?>"
                  data-label="<?= e((string) ($v['label'] ?? '')) ?>"
                  data-price="<?= (int) ($v['price'] ?? $product['price']) ?>"
                >
                  <?= e((string) ($v['label'] ?? '')) ?> — <?= e(format_vnd($v['price'] ?? $product['price'])) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        <?php endif; ?>

        <div class="detail-nutrition" role="group" aria-labelledby="nutrition-title">
          <h2 id="nutrition-title">Thông tin dinh dưỡng</h2>
          <p class="detail-nutrition-note">Số liệu dinh dưỡng là thông tin ước tính tham khảo theo định lượng chuẩn.</p>
          <dl>
            <div><dt>Năng lượng</dt><dd><?= $product['kcal'] !== null ? (int) $product['kcal'] . ' kcal' : '—' ?></dd></div>
            <div><dt>Protein</dt><dd><?= e($fmtNum($product['protein'])) ?><?= $product['protein'] !== null ? ' g' : '' ?></dd></div>
            <div><dt>Carb</dt><dd><?= e($fmtNum($product['carbs'])) ?><?= $product['carbs'] !== null ? ' g' : '' ?></dd></div>
            <div><dt>Fat</dt><dd><?= e($fmtNum($product['fat'])) ?><?= $product['fat'] !== null ? ' g' : '' ?></dd></div>
          </dl>
        </div>

        <button id="detailAddToCart" class="products-filter-button detail-add-button" type="submit">Thêm vào giỏ hàng</button>
      </form>
      <p class="detail-delivery-note">Chuẩn bị tươi trong ngày • Miễn phí giao hàng cho đơn từ <?= e(format_vnd(FREE_SHIPPING_THRESHOLD)) ?></p>
    </div>
  </div>

  <!-- ==================== ĐÁNH GIÁ SAO TỪ THÀNH VIÊN ==================== -->
  <section id="productReviewsSection" class="feedback-box feedback-box--spaced" aria-labelledby="reviewsTitle">
    <div class="feedback-box__head">
      <div>
        <h2 id="reviewsTitle" class="feedback-box__title">Đánh giá từ khách hàng (<?= (int) $reviewCount ?> đánh giá)</h2>
        <?php if ($reviewCount > 0): ?>
          <div class="feedback-rating-summary">
            <span class="feedback-stars-static" aria-hidden="true">★★★★★</span>
            <span>Trung bình <?= e(number_format((float) $reviewAverage, 1)) ?>/5 sao</span>
          </div>
        <?php else: ?>
          <p class="detail-nutrition-note" style="margin:6px 0 0;">Chưa có đánh giá nào được duyệt cho sản phẩm này.</p>
        <?php endif; ?>
      </div>
    </div>

    <?php if (!empty($reviews)): ?>
      <ul id="productReviewList" class="feedback-list">
        <?php foreach ($reviews as $rv): ?>
          <?php
            $score = max(1, min(5, (int) ($rv['rating'] ?? 5)));
            $starsStr = str_repeat('★', $score) . str_repeat('☆', 5 - $score);
            $rvAvatar = !empty($rv['user_avatar'])
                ? (string) $rv['user_avatar']
                : 'assets/images/avatars/avatar-default.png';
            $rvDateIso = !empty($rv['created_at']) ? date('Y-m-d', strtotime((string) $rv['created_at'])) : '';
            $rvDateText = !empty($rv['created_at']) ? date('d/m/Y', strtotime((string) $rv['created_at'])) : '';
          ?>
          <li class="feedback-item" data-rating="<?= $score ?>">
            <img class="feedback-item__avatar" src="<?= e(asset($rvAvatar)) ?>" alt="Ảnh đại diện <?= e((string) $rv['author_name']) ?>" width="44" height="44">
            <div class="feedback-item__body">
              <div class="feedback-item__meta">
                <strong class="feedback-item__author"><?= e((string) $rv['author_name']) ?></strong>
                <span class="feedback-item__stars" role="img" aria-label="<?= $score ?> trên 5 sao"><?= e($starsStr) ?></span>
                <time class="feedback-item__date" datetime="<?= e($rvDateIso) ?>"><?= e($rvDateText) ?></time>
              </div>
              <p class="feedback-item__text"><?= nl2br(e((string) $rv['content'])) ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <?php if ($isLoggedIn): ?>
      <form id="productReviewForm" class="feedback-form" action="<?= e(url('/san-pham/' . (string) $product['slug'] . '/danh-gia')) ?>" method="post" data-validate="true">
        <?= csrf_field() ?>
        <input type="hidden" id="reviewRatingValue" name="rating" value="5">

        <div class="feedback-form__field">
          <span class="feedback-star-label">Chọn mức đánh giá <span class="feedback-req">*</span></span>
          <div class="feedback-star-picker" role="group" aria-label="Chọn số sao đánh giá">
            <?php for ($s = 1; $s <= 5; $s++): ?>
              <button type="button" class="feedback-star-btn is-selected" data-star-value="<?= $s ?>" aria-label="<?= $s ?> sao" aria-pressed="<?= $s === 5 ? 'true' : 'false' ?>">★</button>
            <?php endfor; ?>
            <span id="reviewStarHint" class="feedback-star-hint">5/5 sao — Rất tuyệt vời</span>
          </div>
        </div>

        <div class="feedback-form__field">
          <label for="productReviewInput">Nhận xét của bạn <span class="feedback-req">*</span></label>
          <textarea id="productReviewInput" class="feedback-textarea" name="content" rows="3" placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm..." required minlength="5" maxlength="500" data-msg-required="Vui lòng nhập nội dung đánh giá."></textarea>
        </div>

        <button type="submit" class="btn btn--primary">Gửi đánh giá</button>
      </form>
    <?php else: ?>
      <div class="feedback-guest-prompt">
        <p>Vui lòng <a href="<?= e(url('/dang-nhap')) ?>">đăng nhập tài khoản thành viên</a> hoặc <a href="<?= e(url('/dang-ky')) ?>">đăng ký</a> để gửi đánh giá sao cho sản phẩm.</p>
      </div>
    <?php endif; ?>
  </section>

  <!-- ==================== SẢN PHẨM LIÊN QUAN ==================== -->
  <?php if (!empty($relatedProducts)): ?>
    <section class="related-products" aria-labelledby="related-title">
      <div class="section-heading">
        <div>
          <p class="products-eyebrow">Thử thêm vị mới</p>
          <h2 id="related-title">Sản phẩm liên quan</h2>
        </div>
      </div>

      <div class="product-grid product-grid--related">
        <?php foreach ($relatedProducts as $rel): ?>
          <?php
            $relUrl = url('/san-pham/' . (string) $rel['slug']);
            $relCss = 'product-category--' . (string) ($rel['category_css'] ?? 'salad');
          ?>
          <article class="product-card">
            <a class="product-card__image-link" href="<?= e($relUrl) ?>">
              <img class="product-card__image" src="<?= e(asset((string) $rel['image'])) ?>" alt="<?= e((string) $rel['name']) ?>" width="600" height="450" loading="lazy">
            </a>
            <div class="product-card__copy">
              <span class="product-category <?= e($relCss) ?>"><?= e((string) ($rel['category_name'] ?? 'Sản phẩm')) ?></span>
              <h3><a href="<?= e($relUrl) ?>"><?= e((string) $rel['name']) ?></a></h3>
              <p class="product-card__description"><?= e((string) ($rel['description'] ?? '')) ?></p>
              <div class="product-card__footer">
                <strong class="product-card__price"><?= e(format_vnd($rel['price'])) ?></strong>
                <a class="product-card__add" style="display:inline-flex;align-items:center;" href="<?= e($relUrl) ?>">Xem chi tiết</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</div>

<script>
(function () {
  'use strict';

  const formatVnd = function (amount) {
    return new Intl.NumberFormat('vi-VN').format(amount) + '₫';
  };

  document.addEventListener('DOMContentLoaded', function () {
    // 1. Chuyển ảnh thư viện & chế độ zoom cận cảnh
    const mainImg = document.getElementById('detailMainImage');
    const thumbs = document.querySelectorAll('#detailThumbnails .product-thumb');
    thumbs.forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (!mainImg) return;
        const src = btn.getAttribute('data-gallery-image');
        const zoom = btn.getAttribute('data-gallery-zoom') === 'true';
        if (src) mainImg.src = src;
        mainImg.classList.toggle('is-zoomed', zoom);
        thumbs.forEach(function (t) { t.classList.toggle('is-active', t === btn); });
      });
    });

    // 2. Đổi dung tích / phiên bản cập nhật giá tức thì
    const variantSelect = document.getElementById('productVariant');
    const priceEl = document.getElementById('detailPrice');
    const variantInput = document.getElementById('detailVariantInput');
    if (variantSelect && priceEl) {
      variantSelect.addEventListener('change', function () {
        const opt = variantSelect.options[variantSelect.selectedIndex];
        if (!opt) return;
        const price = parseInt(opt.getAttribute('data-price') || '0', 10);
        const label = opt.getAttribute('data-label') || '';
        if (price > 0) priceEl.textContent = formatVnd(price);
        if (variantInput) variantInput.value = label;
      });
    }

    // 3. Bộ chọn sao đánh giá (cho thành viên đã đăng nhập)
    const starBtns = document.querySelectorAll('.feedback-star-btn');
    const ratingInput = document.getElementById('reviewRatingValue');
    const starHint = document.getElementById('reviewStarHint');
    const hints = {
      1: '1/5 sao — Chưa hài lòng',
      2: '2/5 sao — Cần cải thiện',
      3: '3/5 sao — Ổn',
      4: '4/5 sao — Hài lòng',
      5: '5/5 sao — Rất tuyệt vời'
    };

    starBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        const val = parseInt(btn.getAttribute('data-star-value') || '5', 10);
        if (ratingInput) ratingInput.value = String(val);
        starBtns.forEach(function (b) {
          const bVal = parseInt(b.getAttribute('data-star-value') || '0', 10);
          b.classList.toggle('is-selected', bVal <= val);
          b.setAttribute('aria-pressed', String(bVal === val));
        });
        if (starHint) starHint.textContent = hints[val] || (val + '/5 sao');
      });
    });
  });
})();
</script>