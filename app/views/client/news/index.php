<main class="c5r4-page c5r4-news-page">
    <div class="c5r4-container">
        <header class="c5r4-page__heading c5r4-page__heading--center">
            <p class="c5r4-eyebrow">Verde Sana Journal</p>
            <h1>Tin tức & Kiến thức dinh dưỡng</h1>
            <p>Những gợi ý về nguyên liệu, cách kết hợp Salad và thức uống để làm mới thực đơn mỗi ngày.</p>
        </header>

        <?php if (!empty($flash)): ?>
            <div class="c5r4-alert c5r4-alert--<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <form class="c5r4-news-filter" action="<?= e(BASE_URL) ?>/tin-tuc" method="get" data-validate="true">
            <label class="c5r4-visually-hidden" for="news-search">Tìm bài viết</label>
            <input id="news-search" type="search" name="q" value="<?= e($keyword) ?>" placeholder="Tìm bài viết theo từ khóa...">
            <label class="c5r4-visually-hidden" for="news-category">Chọn danh mục</label>
            <select id="news-category" name="category">
                <option value="">Tất cả danh mục</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category) ?>" <?= $selectedCategory === $category ? 'selected' : '' ?>><?= e($category) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="c5r4-button c5r4-button--primary" type="submit">Tìm kiếm</button>
            <?php if ($keyword !== '' || $selectedCategory !== ''): ?>
                <a class="c5r4-button c5r4-button--ghost" href="<?= e(BASE_URL) ?>/tin-tuc">Đặt lại</a>
            <?php endif; ?>
        </form>

        <?php if ($posts === []): ?>
            <div class="c5r4-empty-state">
                <h2>Chưa tìm thấy bài viết phù hợp</h2>
                <p>Hãy thử từ khóa khác hoặc xem tất cả bài viết của Verde Sana.</p>
                <a class="c5r4-button c5r4-button--primary" href="<?= e(BASE_URL) ?>/tin-tuc">Xem tất cả bài viết</a>
            </div>
        <?php else: ?>
            <div class="c5r4-news-grid">
                <?php foreach ($posts as $post): ?>
                    <?php
                    $imagePath = !empty($post['cover_image']) ? $post['cover_image'] : 'assets/images/news/news-01-lam-moi-bua-an-salad.jpg';
                    $imageUrl = BASE_URL . '/' . ltrim((string) $imagePath, '/');
                    $publishedAt = $post['published_at'] ?: $post['created_at'];
                    ?>
                    <article class="c5r4-news-card">
                        <a class="c5r4-news-card__image" href="<?= e(BASE_URL) ?>/tin-tuc/<?= rawurlencode((string) $post['slug']) ?>">
                            <img src="<?= e($imageUrl) ?>" alt="Ảnh minh họa bài viết <?= e($post['title']) ?>" loading="lazy" width="640" height="420">
                        </a>
                        <div class="c5r4-news-card__body">
                            <div class="c5r4-news-card__meta">
                                <span class="c5r4-chip"><?= e($post['category'] ?? 'Kiến thức dinh dưỡng') ?></span>
                                <time datetime="<?= e(date('Y-m-d', strtotime((string) $publishedAt))) ?>"><?= e(date('d/m/Y', strtotime((string) $publishedAt))) ?></time>
                            </div>
                            <h2><a href="<?= e(BASE_URL) ?>/tin-tuc/<?= rawurlencode((string) $post['slug']) ?>"><?= e($post['title']) ?></a></h2>
                            <p><?= e($post['excerpt'] ?? '') ?></p>
                            <a class="c5r4-text-link" href="<?= e(BASE_URL) ?>/tin-tuc/<?= rawurlencode((string) $post['slug']) ?>">Đọc bài viết <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
                <nav class="c5r4-pagination" aria-label="Phân trang tin tức">
                    <?php for ($number = 1; $number <= $totalPages; $number++): ?>
                        <?php $query = http_build_query(['q' => $keyword, 'category' => $selectedCategory, 'page' => $number]); ?>
                        <a class="<?= $number === $page ? 'is-active' : '' ?>" href="<?= e(BASE_URL) ?>/tin-tuc?<?= e($query) ?>" <?= $number === $page ? 'aria-current="page"' : '' ?>><?= $number ?></a>
                    <?php endfor; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>
