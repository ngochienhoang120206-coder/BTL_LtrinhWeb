<?php
declare(strict_types=1);

$hasFilter = ($filters['keyword'] ?? '') !== ''
    || ($filters['category'] ?? '') !== ''
    || ($filters['price'] ?? '') !== ''
    || ($filters['goal'] ?? '') !== '';
?>
<div class="container products-container catalog-page">
  <nav class="products-breadcrumb" aria-label="Đường dẫn">
    <a href="<?= e(url('/')) ?>">Trang chủ</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">Thực đơn</span>
  </nav>

  <div class="products-hero">
    <div>
      <p class="products-eyebrow">Ăn lành, sống xanh</p>
      <h1>Thực đơn tươi mỗi ngày</h1>
      <p>Khám phá các lựa chọn Salad tươi, Cold-Pressed Juice, Smoothie và Detox với thông tin thành phần, năng lượng và giá bán minh bạch.</p>
    </div>
    <a class="products-builder-link" href="<?= e(url('/tu-tron-salad')) ?>">Tự phối tô Salad của bạn <span aria-hidden="true">→</span></a>
  </div>

  <section class="catalog-section" aria-labelledby="catalog-title">
    <div class="catalog-heading">
      <div>
        <p class="products-eyebrow">Chọn theo khẩu vị</p>
        <h2 id="catalog-title">Món được yêu thích</h2>
      </div>
      <p class="catalog-result-count" aria-live="polite"><?= e($paginator->summary('sản phẩm')) ?></p>
    </div>

    <form id="catalogFilters" class="catalog-filters" action="<?= e(url('/san-pham')) ?>" method="get">
      <label class="catalog-search">
        <span>Tìm món ăn</span>
        <input
          id="catalogSearch"
          type="search"
          name="keyword"
          value="<?= e($filters['keyword'] ?? '') ?>"
          placeholder="Tên món, nguyên liệu..."
          autocomplete="off"
        >
      </label>

      <label>
        <span>Danh mục</span>
        <select id="catalogCategory" name="category">
          <option value="">Tất cả danh mục</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= e((string) $cat['slug']) ?>"<?= ($filters['category'] ?? '') === (string) $cat['slug'] ? ' selected' : '' ?>>
              <?= e((string) $cat['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>

      <label>
        <span>Mức giá</span>
        <select id="catalogPrice" name="price">
          <option value="">Mọi mức giá</option>
          <option value="under-80000"<?= ($filters['price'] ?? '') === 'under-80000' ? ' selected' : '' ?>>Dưới 80.000₫</option>
          <option value="80000-150000"<?= ($filters['price'] ?? '') === '80000-150000' ? ' selected' : '' ?>>80.000₫ – 150.000₫</option>
          <option value="over-150000"<?= ($filters['price'] ?? '') === 'over-150000' ? ' selected' : '' ?>>Trên 150.000₫</option>
        </select>
      </label>

      <label>
        <span>Mục tiêu sức khỏe</span>
        <select id="catalogGoal" name="goal">
          <option value="">Tất cả mục tiêu</option>
          <option value="light"<?= ($filters['goal'] ?? '') === 'light' ? ' selected' : '' ?>>Bữa ăn nhẹ</option>
          <option value="protein"<?= ($filters['goal'] ?? '') === 'protein' ? ' selected' : '' ?>>Giàu đạm</option>
          <option value="energy"<?= ($filters['goal'] ?? '') === 'energy' ? ' selected' : '' ?>>Bổ sung năng lượng</option>
          <option value="detox"<?= ($filters['goal'] ?? '') === 'detox' ? ' selected' : '' ?>>Thanh lọc</option>
        </select>
      </label>

      <button class="products-filter-button" type="submit">Lọc thực đơn</button>
      <a class="products-reset-button" href="<?= e(url('/san-pham')) ?>" style="display:inline-flex;align-items:center;justify-content:center;<?= $hasFilter ? '' : 'opacity:0.75;' ?>">Xóa lọc</a>
    </form>

    <?php if (empty($products)): ?>
      <div class="detail-reviews" style="justify-content:center;text-align:center;">
        <div>
          <h2>Không tìm thấy món phù hợp</h2>
          <p>Hãy thử đổi từ khóa, chọn lại danh mục hoặc <a href="<?= e(url('/san-pham')) ?>" style="color:var(--color-primary);font-weight:700;">xem toàn bộ thực đơn</a>.</p>
        </div>
      </div>
    <?php else: ?>
      <div id="productGrid" class="product-grid" aria-live="polite">
        <?php foreach ($products as $item): ?>
          <?php
            $detailUrl = url('/san-pham/' . (string) $item['slug']);
            $catCss = 'product-category--' . (string) ($item['category_css'] ?? 'salad');
            $firstVariantLabel = !empty($item['variants'][0]['label'])
                ? (string) $item['variants'][0]['label']
                : (string) ($item['serving'] ?? '');
            $nutritionParts = [];
            if ($item['kcal'] !== null) {
                $nutritionParts[] = (int) $item['kcal'] . ' kcal';
            }
            if ($item['protein'] !== null) {
                $nutritionParts[] = 'Protein ' . rtrim(rtrim((string) $item['protein'], '0'), '.') . 'g';
            }
            if (!empty($item['serving'])) {
                $nutritionParts[] = (string) $item['serving'];
            }
          ?>
          <article class="product-card">
            <a class="product-card__image-link" href="<?= e($detailUrl) ?>">
              <img
                class="product-card__image"
                src="<?= e(asset((string) $item['image'])) ?>"
                alt="<?= e((string) $item['name']) ?>"
                width="600"
                height="450"
                loading="lazy"
              >
            </a>

            <div class="product-card__copy">
              <span class="product-category <?= e($catCss) ?>"><?= e((string) ($item['category_name'] ?? 'Sản phẩm')) ?></span>
              <h3><a href="<?= e($detailUrl) ?>"><?= e((string) $item['name']) ?></a></h3>
              <p class="product-card__description"><?= e((string) ($item['description'] ?? '')) ?></p>
              <?php if (!empty($nutritionParts)): ?>
                <p class="product-card__nutrition"><?= e(implode(' • ', $nutritionParts)) ?></p>
              <?php endif; ?>

              <div class="product-card__footer">
                <strong class="product-card__price"><?= e(format_vnd($item['price'])) ?></strong>
                <form action="<?= e(url('/gio-hang/them')) ?>" method="post" style="margin:0;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="item_type" value="product">
                  <input type="hidden" name="product_id" value="<?= (int) $item['id'] ?>">
                  <input type="hidden" name="variant_label" value="<?= e($firstVariantLabel) ?>">
                  <input type="hidden" name="quantity" value="1">
                  <button class="product-card__add" type="submit">+ Giỏ hàng</button>
                </form>
              </div>
              <a class="product-card__details" href="<?= e($detailUrl) ?>">Xem thành phần & dinh dưỡng →</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <?php if ($paginator->totalPages > 1): ?>
        <nav class="products-pagination" aria-label="Phân trang thực đơn">
          <ul class="products-page-list">
            <li>
              <?php if ($paginator->currentPage <= 1): ?>
                <button class="products-page-button" type="button" disabled>‹ Trước</button>
              <?php else: ?>
                <a class="products-page-button" style="display:inline-flex;align-items:center;" href="<?= e($paginator->pageUrl($paginator->currentPage - 1, '/san-pham', $filters)) ?>">‹ Trước</a>
              <?php endif; ?>
            </li>

            <?php for ($p = 1; $p <= $paginator->totalPages; $p++): ?>
              <li>
                <a
                  class="products-page-button<?= $p === $paginator->currentPage ? ' is-current' : '' ?>"
                  style="display:inline-flex;align-items:center;justify-content:center;"
                  href="<?= e($paginator->pageUrl($p, '/san-pham', $filters)) ?>"
                  <?= $p === $paginator->currentPage ? 'aria-current="page"' : '' ?>
                ><?= $p ?></a>
              </li>
            <?php endfor; ?>

            <li>
              <?php if ($paginator->currentPage >= $paginator->totalPages): ?>
                <button class="products-page-button" type="button" disabled>Sau ›</button>
              <?php else: ?>
                <a class="products-page-button" style="display:inline-flex;align-items:center;" href="<?= e($paginator->pageUrl($paginator->currentPage + 1, '/san-pham', $filters)) ?>">Sau ›</a>
              <?php endif; ?>
            </li>
          </ul>
        </nav>
      <?php endif; ?>
    <?php endif; ?>
  </section>
</div>