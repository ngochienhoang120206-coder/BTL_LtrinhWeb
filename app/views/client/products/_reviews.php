<?php
/**
 * Partial R4 dành cho trang chi tiết sản phẩm của R3.
 * Hợp đồng tích hợp: biến $product là mảng có tối thiểu id, slug và name.
 */
$productReviews = (new CommentModel(Database::getConnection()))->getVisibleForProduct((int) ($product['id'] ?? 0));
$ratingTotal = 0;
foreach ($productReviews as $productReview) {
    $ratingTotal += (int) ($productReview['rating'] ?? 0);
}
$averageRating = count($productReviews) > 0 ? $ratingTotal / count($productReviews) : 0;
$reviewFlash = C5R4Access::pullFlash();
?>
<section id="reviews" class="c5r4-comments c5r4-product-reviews" aria-labelledby="reviews-heading">
    <div class="c5r4-section-heading">
        <div>
            <p class="c5r4-eyebrow">Chia sẻ trải nghiệm</p>
            <h2 id="reviews-heading">Đánh giá từ khách hàng</h2>
        </div>
        <p class="c5r4-rating-summary">
            <strong><?= number_format($averageRating, 1) ?>/5</strong>
            <span aria-label="<?= number_format($averageRating, 1) ?> trên 5 sao">★</span>
            <small><?= count($productReviews) ?> đánh giá đã duyệt</small>
        </p>
    </div>

    <?php if (!empty($reviewFlash)): ?>
        <div class="c5r4-alert c5r4-alert--<?= e($reviewFlash['type']) ?>" role="status"><?= e($reviewFlash['message']) ?></div>
    <?php endif; ?>

    <?php if ($productReviews !== []): ?>
        <div class="c5r4-comment-list">
            <?php foreach ($productReviews as $review): ?>
                <article class="c5r4-comment">
                    <div class="c5r4-comment__top">
                        <strong><?= e($review['author_name'] ?: 'Thành viên Verde Sana') ?></strong>
                        <span class="c5r4-stars" aria-label="<?= (int) $review['rating'] ?> trên 5 sao"><?= str_repeat('★', (int) $review['rating']) . str_repeat('☆', 5 - (int) $review['rating']) ?></span>
                        <time datetime="<?= e(date('Y-m-d', strtotime((string) $review['created_at']))) ?>"><?= e(date('d/m/Y', strtotime((string) $review['created_at']))) ?></time>
                    </div>
                    <p><?= nl2br(e($review['content'])) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="c5r4-muted">Sản phẩm chưa có đánh giá được duyệt.</p>
    <?php endif; ?>

    <?php if (C5R4Access::isMember()): ?>
        <form class="c5r4-comment-form" action="<?= e(BASE_URL) ?>/san-pham/<?= rawurlencode((string) ($product['slug'] ?? '')) ?>/danh-gia" method="post" data-validate="true">
            <?= Csrf::field() ?>
            <label for="product-rating">Mức đánh giá</label>
            <select id="product-rating" name="rating" required>
                <option value="">Chọn số sao</option>
                <?php for ($star = 5; $star >= 1; $star--): ?>
                    <option value="<?= $star ?>"><?= $star ?> sao</option>
                <?php endfor; ?>
            </select>
            <label for="product-review-content">Chia sẻ trải nghiệm của bạn</label>
            <textarea id="product-review-content" name="content" rows="4" minlength="3" maxlength="2000" required placeholder="Viết đánh giá của bạn..."></textarea>
            <button class="c5r4-button c5r4-button--primary" type="submit">Gửi đánh giá</button>
            <small>Đánh giá sẽ được hiển thị sau khi quản trị viên duyệt.</small>
        </form>
    <?php else: ?>
        <p class="c5r4-login-prompt">Bạn cần <a href="<?= e(BASE_URL) ?>/dang-nhap">đăng nhập</a> bằng tài khoản thành viên để gửi đánh giá.</p>
    <?php endif; ?>
</section>
