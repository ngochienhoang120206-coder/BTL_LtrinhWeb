<?php
declare(strict_types=1);
?>
<style>
  .news-page-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  .news-page-btn.is-disabled {
    opacity: 0.45;
    cursor: not-allowed;
    pointer-events: none;
  }
</style>

<div class="container news-container">
  <nav class="news-breadcrumb" aria-label="Đường dẫn">
    <a href="<?= e(url('/')) ?>">Trang chủ</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">Tin tức</span>
  </nav>

  <div class="news-hero">
    <span class="news-eyebrow">Kiến thức dinh dưỡng & Sống xanh</span>
    <h1>Tin tức & Cẩm nang ẩm thực lành mạnh</h1>
    <p class="news-hero__desc">Khám phá các bài viết về nguyên liệu, cách kết hợp Salad, thức uống ép lạnh Cold-Pressed Juice và những gợi ý hữu ích để làm mới thực đơn hàng ngày.</p>
  </div>

  <!-- Thanh tìm kiếm & bộ lọc chuyên mục -->
  <div class="news-toolbar">
    <form id="newsFilterForm" class="news-filter-form" action="<?= e(url('/tin-tuc')) ?>" method="get">
      <div class="news-filter-field">
        <label for="newsSearchInput">Tìm kiếm bài viết</label>
        <input
          id="newsSearchInput"
          class="news-input"
          type="search"
          name="keyword"
          value="<?= e($filters['keyword'] ?? '') ?>"
          placeholder="Tìm bài viết..."
        >
      </div>
      <div class="news-filter-field">
        <label for="newsCategorySelect">Chuyên mục</label>
        <select id="newsCategorySelect" class="news-select" name="category">
          <option value="">Tất cả chuyên mục</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat) ?>"<?= ($filters['category'] ?? '') === $cat ? ' selected' : '' ?>>
              <?= e($cat) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn--primary">Tìm kiếm</button>
      <?php if (!empty($isFiltering)): ?>
        <a href="<?= e(url('/tin-tuc')) ?>" class="btn btn--outline">Đặt lại</a>
      <?php endif; ?>
    </form>
    <p id="newsResultCount" class="news-result-count" aria-live="polite"><?= e($paginator->summary('bài viết')) ?></p>
  </div>

  <!-- Thẻ bài viết nổi bật (chỉ hiện ở trang 1 khi không lọc) -->
  <?php if (!empty($featuredPost)): ?>
    <?php
      $featuredUrl = url('/tin-tuc/' . (string) $featuredPost['slug']);
      $featuredIso = !empty($featuredPost['created_at']) ? date('Y-m-d', strtotime((string) $featuredPost['created_at'])) : '';
      $featuredDate = !empty($featuredPost['created_at']) ? date('d/m/Y', strtotime((string) $featuredPost['created_at'])) : '';
    ?>
    <article id="newsFeaturedCard" class="news-featured">
      <a class="news-featured__thumb" href="<?= e($featuredUrl) ?>">
        <img
          src="<?= e(asset((string) $featuredPost['cover_image'])) ?>"
          alt="<?= e((string) $featuredPost['title']) ?>"
          width="720"
          height="450"
        >
      </a>
      <div class="news-featured__body">
        <div class="news-featured__badges">
          <span class="news-featured__tag">Bài viết nổi bật</span>
          <span class="news-cat-badge"><?= e((string) $featuredPost['category']) ?></span>
        </div>
        <h2 class="news-featured__title">
          <a href="<?= e($featuredUrl) ?>"><?= e((string) $featuredPost['title']) ?></a>
        </h2>
        <p class="news-featured__excerpt"><?= e((string) ($featuredPost['summary'] ?? '')) ?></p>
        <div class="news-featured__meta">
          <span>Tác giả: <?= e((string) $featuredPost['author_display']) ?></span>
          <span>•</span>
          <time datetime="<?= e($featuredIso) ?>"><?= e($featuredDate) ?></time>
        </div>
        <a href="<?= e($featuredUrl) ?>" class="btn btn--primary">Đọc bài viết</a>
      </div>
    </article>
  <?php endif; ?>

  <!-- Danh sách bài viết -->
  <section aria-labelledby="newsListHeading">
    <h2 id="newsListHeading" class="news-section-heading">
      <?= !empty($isFiltering) ? 'Kết quả tìm kiếm' : 'Tất cả bài viết' ?>
    </h2>

    <?php if (empty($posts)): ?>
      <div class="news-empty">
        Không tìm thấy bài viết phù hợp với từ khóa hoặc chuyên mục đã chọn.
      </div>
    <?php else: ?>
      <div id="newsGrid" class="news-grid">
        <?php foreach ($posts as $item): ?>
          <?php
            $postUrl = url('/tin-tuc/' . (string) $item['slug']);
            $isoDate = !empty($item['created_at']) ? date('Y-m-d', strtotime((string) $item['created_at'])) : '';
            $displayDate = !empty($item['created_at']) ? date('d/m/Y', strtotime((string) $item['created_at'])) : '';
          ?>
          <article class="news-item">
            <a class="news-item__thumb" href="<?= e($postUrl) ?>">
              <img
                src="<?= e(asset((string) $item['cover_image'])) ?>"
                alt="<?= e((string) $item['title']) ?>"
                width="600"
                height="375"
                loading="lazy"
              >
            </a>
            <div class="news-item__body">
              <div class="news-item__meta">
                <span class="news-cat-badge"><?= e((string) $item['category']) ?></span>
                <time datetime="<?= e($isoDate) ?>"><?= e($displayDate) ?></time>
              </div>
              <h3 class="news-item__title">
                <a href="<?= e($postUrl) ?>"><?= e((string) $item['title']) ?></a>
              </h3>
              <p class="news-item__desc"><?= e((string) ($item['summary'] ?? '')) ?></p>
              <a class="news-item__link" href="<?= e($postUrl) ?>">Đọc tiếp →</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <?php if ($paginator->totalPages > 1): ?>
        <nav id="newsPagination" class="news-pagination" aria-label="Phân trang bài viết">
          <?= $paginator->render('/tin-tuc', $filters, 'client') ?>
        </nav>
      <?php endif; ?>
    <?php endif; ?>
  </section>
</div>