<?php
declare(strict_types=1);

$catTagClassMap = [
    'salad'              => 'category-card__tag--salad',
    'cold-pressed-juice' => 'category-card__tag--juice',
    'smoothie'           => 'category-card__tag--smoothie',
    'detox'              => 'category-card__tag--detox',
];

$catLinkLabelMap = [
    'salad'              => 'Khám phá nhóm Salad →',
    'cold-pressed-juice' => 'Xem nước ép lạnh →',
    'smoothie'           => 'Xem nhóm Smoothie →',
    'detox'              => 'Xem gói Detox →',
];

$slideBadges = [
    'Verde Sana • Tươi xanh mỗi ngày',
    'Build-Your-Own Salad',
    'Cold-Pressed & Detox',
];
?>
<!-- 1. BANNER CAROUSEL -->
<?php if (!empty($banners)): ?>
<div id="heroCarousel" class="hero-carousel" role="region" aria-label="Banner nổi bật Verde Sana">
  <div id="heroTrack" class="hero-carousel__track">
    <?php foreach ($banners as $idx => $banner): ?>
      <?php
        $badgeText = $slideBadges[$idx] ?? 'Verde Sana • Tươi xanh mỗi ngày';
        $ctaUrl = (string) ($banner['cta_url'] ?? '/san-pham');
        $ctaHref = str_starts_with($ctaUrl, 'http') ? $ctaUrl : url($ctaUrl);
        $ctaLabel = (string) ($banner['cta_label'] ?? 'Khám phá thực đơn');
      ?>
      <div class="hero-slide">
        <img
          class="hero-slide__img"
          src="<?= e(asset((string) $banner['image'])) ?>"
          alt="<?= e((string) $banner['title']) ?>"
          width="1600"
          height="720"
          <?= $idx > 0 ? 'loading="lazy"' : '' ?>
        >
        <div class="hero-slide__overlay" aria-hidden="true"></div>
        <div class="container">
          <div class="hero-slide__content">
            <span class="hero-slide__badge"><?= e($badgeText) ?></span>
            <?php if ($idx === 0): ?>
              <h1 class="hero-slide__title"><?= e((string) $banner['title']) ?></h1>
            <?php else: ?>
              <h2 class="hero-slide__title"><?= e((string) $banner['title']) ?></h2>
            <?php endif; ?>
            <p class="hero-slide__desc"><?= e((string) ($banner['description'] ?? '')) ?></p>
            <div class="hero-slide__actions">
              <a href="<?= e($ctaHref) ?>" class="btn btn--accent"><?= e($ctaLabel) ?></a>
              <a href="<?= e(url('/tu-tron-salad')) ?>" class="btn btn--primary">Tự trộn Salad ngay</a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if (count($banners) > 1): ?>
    <button id="heroPrev" class="hero-carousel__btn hero-carousel__btn--prev" type="button" aria-label="Slide trước">❮</button>
    <button id="heroNext" class="hero-carousel__btn hero-carousel__btn--next" type="button" aria-label="Slide tiếp theo">❯</button>

    <div class="hero-carousel__dots" role="group" aria-label="Chọn slide banner">
      <?php foreach ($banners as $idx => $_): ?>
        <button
          class="hero-carousel__dot<?= $idx === 0 ? ' is-active' : '' ?>"
          type="button"
          data-slide="<?= $idx ?>"
          aria-label="Xem banner <?= $idx + 1 ?>"
          aria-pressed="<?= $idx === 0 ? 'true' : 'false' ?>"
        ></button>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<!-- 2. GIỚI THIỆU NGẮN & 4 GIÁ TRỊ THƯƠNG HIỆU -->
<section class="r1-section">
  <div class="container">
    <div class="r1-section-head r1-section-head--center r1-reveal">
      <span class="r1-eyebrow">Về thương hiệu <?= e($settings['company_name'] ?? 'Verde Sana') ?></span>
      <h2 class="r1-section-title"><?= e($settings['slogan'] ?? 'Tươi xanh mỗi ngày – Trọn vị lành mạnh') ?></h2>
      <p class="r1-section-desc"><?= e($settings['short_intro'] ?? '') ?></p>
    </div>

    <div class="values-grid">
      <article class="value-card r1-reveal">
        <span class="value-card__num">01</span>
        <h3 class="value-card__title">Tươi mới</h3>
        <p class="value-card__desc">Ưu tiên nguyên liệu tươi sạch mỗi ngày và cách chế biến phù hợp để giữ trọn hương vị tự nhiên.</p>
      </article>

      <article class="value-card r1-reveal">
        <span class="value-card__num">02</span>
        <h3 class="value-card__title">Linh hoạt</h3>
        <p class="value-card__desc">Khách hàng tự do chọn nền rau, đạm, topping và Sauce theo đúng sở thích cũng như mục tiêu dinh dưỡng.</p>
      </article>

      <article class="value-card r1-reveal">
        <span class="value-card__num">03</span>
        <h3 class="value-card__title">Minh bạch</h3>
        <p class="value-card__desc">Thông tin thành phần, định lượng, năng lượng ước tính và giá bán luôn được trình bày rõ ràng.</p>
      </article>

      <article class="value-card r1-reveal">
        <span class="value-card__num">04</span>
        <h3 class="value-card__title">Thuận tiện</h3>
        <p class="value-card__desc">Thực đơn khoa học và quy trình đặt hàng trực tuyến hướng đến trải nghiệm nhanh gọn, dễ sử dụng.</p>
      </article>
    </div>
  </div>
</section>

<!-- 3. BỐN DANH MỤC NỔI BẬT -->
<section class="r1-section r1-section--soft">
  <div class="container">
    <div class="r1-section-head r1-reveal">
      <div>
        <span class="r1-eyebrow">Danh mục thực đơn</span>
        <h2 class="r1-section-title">Bốn nhóm sản phẩm nổi bật</h2>
        <p class="r1-section-desc">Đa dạng lựa chọn Salad và thức uống rau củ trái cây tươi mới cho từng khung giờ trong ngày.</p>
      </div>
      <a href="<?= e(url('/san-pham')) ?>" class="btn btn--outline">Xem toàn bộ thực đơn</a>
    </div>

    <div class="category-grid">
      <?php foreach ($categories as $cat): ?>
        <?php
          $slug = (string) ($cat['slug'] ?? '');
          $tagClass = $catTagClassMap[$slug] ?? 'category-card__tag--salad';
          $linkLabel = $catLinkLabelMap[$slug] ?? 'Khám phá ngay →';
          $catUrl = url('/san-pham') . '?category=' . rawurlencode($slug);
        ?>
        <article class="category-card r1-reveal">
          <div class="category-card__thumb">
            <img src="<?= e(asset((string) $cat['image'])) ?>" alt="<?= e((string) $cat['name']) ?>" width="600" height="450" loading="lazy">
          </div>
          <div class="category-card__body">
            <span class="category-card__tag <?= e($tagClass) ?>"><?= e((string) $cat['name']) ?></span>
            <h3 class="category-card__title"><?= e((string) $cat['name']) ?></h3>
            <p class="category-card__desc"><?= e((string) ($cat['description'] ?? '')) ?></p>
            <a class="category-card__link" href="<?= e($catUrl) ?>"><?= e($linkLabel) ?></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 4. LỐI TẮT BUILD-YOUR-OWN SALAD -->
<section class="r1-section">
  <div class="container">
    <div class="builder-banner r1-reveal">
      <div class="builder-banner__body">
        <span class="hero-slide__badge">Trải nghiệm nổi bật</span>
        <h2 class="builder-banner__title">Tô Salad theo cách của bạn</h2>
        <p class="builder-banner__desc">Chọn nền rau, đạm, topping và Sauce yêu thích. Hệ thống sẽ tổng hợp thành phần, giá và thông tin năng lượng ước tính cho lựa chọn của bạn.</p>
        <ul class="builder-steps">
          <li>1. Chọn nền rau (Base)</li>
          <li>2. Chọn đạm (Protein)</li>
          <li>3. Chọn Topping</li>
          <li>4. Chọn Sauce</li>
        </ul>
        <div>
          <a href="<?= e(url('/tu-tron-salad')) ?>" class="btn btn--accent">Bắt đầu tự trộn</a>
        </div>
      </div>
      <div class="builder-banner__media">
        <img src="<?= e(asset('assets/images/banners/home-salad-builder.jpg')) ?>" alt="Các nhóm nguyên liệu tươi để tự trộn tô Salad theo sở thích tại Verde Sana" width="800" height="560" loading="lazy">
      </div>
    </div>
  </div>
</section>

<!-- 5. SẢN PHẨM BÁN CHẠY -->
<section class="r1-section r1-section--soft">
  <div class="container">
    <div class="r1-section-head r1-reveal">
      <div>
        <span class="r1-eyebrow">Được yêu thích nhất</span>
        <h2 class="r1-section-title">Sản phẩm bán chạy tại Verde Sana</h2>
        <p class="r1-section-desc">Những món Salad và thức uống được khách hàng lựa chọn nhiều nhất trong tuần.</p>
      </div>
      <a href="<?= e(url('/san-pham')) ?>" class="btn btn--outline">Xem thêm sản phẩm</a>
    </div>

    <div class="r1-grid-3">
      <?php foreach ($featuredProducts as $product): ?>
        <?php
          $catSlug = (string) ($product['category_slug'] ?? 'salad');
          $tagClass = $catTagClassMap[$catSlug] ?? 'category-card__tag--salad';
          $detailUrl = url('/san-pham/' . (string) $product['slug']);
          $metaRight = !empty($product['kcal'])
              ? (int) $product['kcal'] . ' kcal'
              : (string) ($product['serving'] ?? 'Chuẩn tươi');
        ?>
        <article class="product-card r1-reveal">
          <div class="product-card__thumb">
            <a href="<?= e($detailUrl) ?>">
              <img src="<?= e(asset((string) $product['image'])) ?>" alt="<?= e((string) $product['name']) ?>" width="600" height="375" loading="lazy">
            </a>
          </div>
          <div class="product-card__body">
            <div class="product-card__meta">
              <span class="category-card__tag <?= e($tagClass) ?>"><?= e((string) ($product['category_name'] ?? 'Sản phẩm')) ?></span>
              <span><?= e($metaRight) ?></span>
            </div>
            <h3 class="product-card__title"><a href="<?= e($detailUrl) ?>"><?= e((string) $product['name']) ?></a></h3>
            <p class="product-card__desc"><?= e((string) ($product['description'] ?? '')) ?></p>
            <div class="product-card__footer">
              <span class="product-card__price"><?= e(format_vnd($product['price'])) ?></span>
              <a href="<?= e($detailUrl) ?>" class="btn btn--primary">Xem chi tiết</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 6. BA BÀI VIẾT MỚI NHẤT -->
<section class="r1-section">
  <div class="container">
    <div class="r1-section-head r1-reveal">
      <div>
        <span class="r1-eyebrow">Kiến thức dinh dưỡng</span>
        <h2 class="r1-section-title">Bài viết mới nhất</h2>
        <p class="r1-section-desc">Cập nhật mẹo phối hợp nguyên liệu, công thức Detox và gợi ý làm mới thực đơn hàng ngày.</p>
      </div>
      <a href="<?= e(url('/tin-tuc')) ?>" class="btn btn--outline">Đọc tất cả bài viết</a>
    </div>

    <div class="r1-grid-3">
      <?php foreach ($latestPosts as $post): ?>
        <?php
          $postUrl = url('/tin-tuc/' . (string) $post['slug']);
          $postDate = !empty($post['created_at']) ? date('d/m/Y', strtotime((string) $post['created_at'])) : '';
        ?>
        <article class="news-card r1-reveal">
          <div class="news-card__thumb">
            <a href="<?= e($postUrl) ?>">
              <img src="<?= e(asset((string) $post['cover_image'])) ?>" alt="<?= e((string) $post['title']) ?>" width="600" height="375" loading="lazy">
            </a>
          </div>
          <div class="news-card__body">
            <div class="news-card__meta">
              <span><?= e((string) $post['category']) ?></span>
              <span><?= e($postDate) ?></span>
            </div>
            <h3 class="news-card__title"><a href="<?= e($postUrl) ?>"><?= e((string) $post['title']) ?></a></h3>
            <p class="news-card__desc"><?= e((string) ($post['summary'] ?? '')) ?></p>
            <a class="category-card__link" href="<?= e($postUrl) ?>">Đọc tiếp →</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<script>
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    // 1. Banner Carousel (tự chạy, điều hướng, chấm tròn, vuốt cảm ứng)
    const carousel = document.getElementById('heroCarousel');
    const track = document.getElementById('heroTrack');
    const prevBtn = document.getElementById('heroPrev');
    const nextBtn = document.getElementById('heroNext');
    const dots = carousel ? carousel.querySelectorAll('.hero-carousel__dot') : [];
    const totalSlides = dots.length;
    let currentIndex = 0;
    let timerId = null;
    let touchStartX = 0;

    function goToSlide(index) {
      if (!track || totalSlides === 0) return;
      currentIndex = (index + totalSlides) % totalSlides;
      track.style.transform = 'translateX(-' + (currentIndex * 100) + '%)';
      dots.forEach(function (dot, idx) {
        const active = idx === currentIndex;
        dot.classList.toggle('is-active', active);
        dot.setAttribute('aria-pressed', String(active));
      });
    }

    function stopAutoPlay() {
      if (timerId !== null) {
        window.clearInterval(timerId);
        timerId = null;
      }
    }

    function startAutoPlay() {
      stopAutoPlay();
      if (totalSlides > 1) {
        timerId = window.setInterval(function () {
          goToSlide(currentIndex + 1);
        }, 5000);
      }
    }

    if (carousel && totalSlides > 1) {
      if (prevBtn) prevBtn.addEventListener('click', function () { goToSlide(currentIndex - 1); startAutoPlay(); });
      if (nextBtn) nextBtn.addEventListener('click', function () { goToSlide(currentIndex + 1); startAutoPlay(); });

      dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
          const target = parseInt(dot.getAttribute('data-slide') || '0', 10);
          goToSlide(target);
          startAutoPlay();
        });
      });

      carousel.addEventListener('mouseenter', stopAutoPlay);
      carousel.addEventListener('mouseleave', startAutoPlay);
      carousel.addEventListener('touchstart', function (event) {
        touchStartX = event.changedTouches[0].screenX;
      }, { passive: true });
      carousel.addEventListener('touchend', function (event) {
        const diff = touchStartX - event.changedTouches[0].screenX;
        if (Math.abs(diff) > 40) {
          goToSlide(diff > 0 ? currentIndex + 1 : currentIndex - 1);
          startAutoPlay();
        }
      }, { passive: true });

      startAutoPlay();
    }

    // 2. Hiệu ứng xuất hiện mượt khi cuộn trang
    const revealItems = document.querySelectorAll('.r1-reveal');
    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12 });
      revealItems.forEach(function (item) { observer.observe(item); });
    } else {
      revealItems.forEach(function (item) { item.classList.add('is-visible'); });
    }
  });
})();
</script>