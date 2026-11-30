<?php
$publishedAt = $post['published_at'] ?: $post['created_at'];
$imagePath = !empty($post['cover_image']) ? $post['cover_image'] : 'assets/images/news/news-01-lam-moi-bua-an-salad.jpg';
$imageUrl = BASE_URL . '/' . ltrim((string) $imagePath, '/');
$articleHtml = HtmlSanitizer::sanitize((string) ($post['content'] ?? ''));
?>
<main class="c5r4-page c5r4-article-page">
    <div class="c5r4-container c5r4-container--article">
        <nav class="c5r4-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(BASE_URL) ?>/">Trang chủ</a><span aria-hidden="true">/</span>
            <a href="<?= e(BASE_URL) ?>/tin-tuc">Tin tức</a><span aria-hidden="true">/</span>
            <span aria-current="page"><?= e($post['title']) ?></span>
        </nav>

        <?php if (!empty($flash)): ?>
            <div class="c5r4-alert c5r4-alert--<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <article class="c5r4-article">
            <header class="c5r4-article__header">
                <span class="c5r4-chip"><?= e($post['category'] ?? 'Kiến thức dinh dưỡng') ?></span>
                <h1><?= e($post['title']) ?></h1>
                <p class="c5r4-article__meta">
                    <span>Tác giả: Verde Sana</span>
                    <time datetime="<?= e(date('Y-m-d', strtotime((string) $publishedAt))) ?>">Ngày đăng: <?= e(date('d/m/Y', strtotime((string) $publishedAt))) ?></time>
                </p>
            </header>
            <img class="c5r4-article__cover" src="<?= e($imageUrl) ?>" alt="Ảnh bìa bài viết <?= e($post['title']) ?>" width="1200" height="675">
            <div class="c5r4-article__content">
                <?= $articleHtml ?>
            </div>
        </article>

        <?php if ($relatedPosts !== []): ?>
            <section class="c5r4-related" aria-labelledby="related-heading">
                <h2 id="related-heading">Bài viết liên quan</h2>
                <div class="c5r4-related__grid">
                    <?php foreach ($relatedPosts as $related): ?>
                        <article class="c5r4-related__item">
                            <h3><a href="<?= e(BASE_URL) ?>/tin-tuc/<?= rawurlencode((string) $related['slug']) ?>"><?= e($related['title']) ?></a></h3>
                            <p><?= e($related['excerpt'] ?? '') ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <section id="comments" class="c5r4-comments" aria-labelledby="comments-heading">
            <div class="c5r4-section-heading">
                <div>
                    <p class="c5r4-eyebrow">Trao đổi cùng Verde Sana</p>
                    <h2 id="comments-heading">Bình luận bài viết</h2>
                </div>
                <span><?= count($comments) ?> bình luận đã duyệt</span>
            </div>

            <?php if ($comments !== []): ?>
                <div class="c5r4-comment-list">
                    <?php foreach ($comments as $comment): ?>
                        <article class="c5r4-comment">
                            <div class="c5r4-comment__top">
                                <strong><?= e($comment['author_name'] ?: 'Thành viên Verde Sana') ?></strong>
                                <time datetime="<?= e(date('Y-m-d', strtotime((string) $comment['created_at']))) ?>"><?= e(date('d/m/Y', strtotime((string) $comment['created_at']))) ?></time>
                            </div>
                            <p><?= nl2br(e($comment['content'])) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="c5r4-muted">Chưa có bình luận nào được hiển thị. Hãy là người đầu tiên chia sẻ ý kiến.</p>
            <?php endif; ?>

            <?php if ($isMember): ?>
                <form class="c5r4-comment-form" action="<?= e(BASE_URL) ?>/tin-tuc/<?= rawurlencode((string) $post['slug']) ?>/binh-luan" method="post" data-validate="true">
                    <?= Csrf::field() ?>
                    <label for="article-comment">Nội dung bình luận</label>
                    <textarea id="article-comment" name="content" rows="4" minlength="3" maxlength="2000" required placeholder="Viết bình luận của bạn..."></textarea>
                    <button class="c5r4-button c5r4-button--primary" type="submit">Gửi bình luận</button>
                    <small>Bình luận sẽ được hiển thị sau khi quản trị viên duyệt.</small>
                </form>
            <?php else: ?>
                <p class="c5r4-login-prompt">Bạn cần <a href="<?= e(BASE_URL) ?>/dang-nhap?redirect=<?= rawurlencode('/tin-tuc/' . (string) $post['slug'] . '#comments') ?>">đăng nhập</a> bằng tài khoản thành viên để gửi bình luận.</p>
            <?php endif; ?>
        </section>
    </div>
</main>
