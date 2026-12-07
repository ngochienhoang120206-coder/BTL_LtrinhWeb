<?php
declare(strict_types=1);

$postIsoDate = !empty($post['created_at']) ? date('Y-m-d', strtotime((string) $post['created_at'])) : '';
$postDisplayDate = !empty($post['created_at']) ? date('d/m/Y', strtotime((string) $post['created_at'])) : '';
$cleanBody = Validator::sanitizeHtml((string) ($post['content'] ?? ''));
$keywordsList = is_array($post['keywords_list'] ?? null) ? $post['keywords_list'] : [];
$isLoggedIn = AuthMiddleware::check();
?>
<div class="container news-container">
  <nav class="news-breadcrumb" aria-label="Đường dẫn">
    <a href="<?= e(url('/')) ?>">Trang chủ</a>
    <span aria-hidden="true">/</span>
    <a href="<?= e(url('/tin-tuc')) ?>">Tin tức</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page"><?= e((string) $post['title']) ?></span>
  </nav>

  <div class="article-wrap">
    <article>
      <div class="article-header">
        <div class="article-meta">
          <span class="news-cat-badge"><?= e((string) $post['category']) ?></span>
          <span>Tác giả: <strong><?= e((string) $post['author_display']) ?></strong></span>
          <span>•</span>
          <time datetime="<?= e($postIsoDate) ?>"><?= e($postDisplayDate) ?></time>
        </div>
        <h1 class="article-title"><?= e((string) $post['title']) ?></h1>
        <?php if (!empty($post['summary'])): ?>
          <p class="article-lead"><?= e((string) $post['summary']) ?></p>
        <?php endif; ?>
      </div>

      <?php if (!empty($post['cover_image'])): ?>
        <figure class="article-cover">
          <img
            src="<?= e(asset((string) $post['cover_image'])) ?>"
            alt="<?= e((string) $post['title']) ?>"
            width="820"
            height="460"
          >
          <figcaption><?= e((string) $post['title']) ?> — Công ty TNHH Verde Sana.</figcaption>
        </figure>
      <?php endif; ?>

      <div class="article-content">
        <?= $cleanBody ?>
      </div>

      <?php if (!empty($keywordsList)): ?>
        <div class="article-tags">
          <span class="article-tags__label">Từ khóa SEO:</span>
          <?php foreach ($keywordsList as $kw): ?>
            <span class="article-tag"><?= e($kw) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </article>

    <!-- ==================== KHU VỰC BÌNH LUẬN BÀI VIẾT ==================== -->
    <section id="articleCommentsSection" class="feedback-box" aria-labelledby="articleCommentsTitle">
      <div class="feedback-box__head">
        <div>
          <h2 id="articleCommentsTitle" class="feedback-box__title">Bình luận từ độc giả (<?= count($comments) ?>)</h2>
          <p class="feedback-box__sub">Chia sẻ cảm nhận hoặc mẹo phối hợp nguyên liệu cùng cộng đồng Verde Sana.</p>
        </div>
      </div>

      <?php if (!empty($comments)): ?>
        <ul id="articleCommentList" class="feedback-list">
          <?php foreach ($comments as $cm): ?>
            <?php
              $avatarPath = !empty($cm['user_avatar'])
                  ? (string) $cm['user_avatar']
                  : 'assets/images/avatars/avatar-default.png';
              $cmIso = !empty($cm['created_at']) ? date('Y-m-d', strtotime((string) $cm['created_at'])) : '';
              $cmDate = !empty($cm['created_at']) ? date('d/m/Y', strtotime((string) $cm['created_at'])) : '';
            ?>
            <li class="feedback-item">
              <img class="feedback-item__avatar" src="<?= e(asset($avatarPath)) ?>" alt="Ảnh đại diện <?= e((string) $cm['author_name']) ?>" width="44" height="44">
              <div class="feedback-item__body">
                <div class="feedback-item__meta">
                  <strong class="feedback-item__author"><?= e((string) $cm['author_name']) ?></strong>
                  <time class="feedback-item__date" datetime="<?= e($cmIso) ?>"><?= e($cmDate) ?></time>
                </div>
                <p class="feedback-item__text"><?= nl2br(e((string) $cm['content'])) ?></p>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="feedback-box__sub" style="margin-bottom: 18px;">Chưa có bình luận nào cho bài viết này. Hãy là người đầu tiên chia sẻ cảm nhận!</p>
      <?php endif; ?>

      <?php if ($isLoggedIn): ?>
        <form id="articleCommentForm" class="feedback-form" action="<?= e(url('/tin-tuc/' . (string) $post['slug'] . '/binh-luan')) ?>" method="post" data-validate="true">
          <?= csrf_field() ?>
          <div class="feedback-form__field">
            <label for="articleCommentInput">Nội dung bình luận <span class="feedback-req">*</span></label>
            <textarea
              id="articleCommentInput"
              class="feedback-textarea"
              name="content"
              rows="3"
              placeholder="Viết bình luận của bạn..."
              required
              minlength="5"
              maxlength="500"
              data-msg-required="Vui lòng nhập nội dung bình luận."
            ><?= e(old('content')) ?></textarea>
          </div>
          <button type="submit" class="btn btn--primary">Gửi bình luận</button>
        </form>
      <?php else: ?>
        <div id="articleGuestPrompt" class="feedback-guest-prompt">
          <p>Vui lòng <a href="<?= e(url('/dang-nhap')) ?>">đăng nhập tài khoản thành viên</a> hoặc <a href="<?= e(url('/dang-ky')) ?>">đăng ký</a> để gửi bình luận cho bài viết này.</p>
        </div>
      <?php endif; ?>
    </section>

    <!-- ==================== BÀI VIẾT LIÊN QUAN ==================== -->
    <?php if (!empty($relatedPosts)): ?>
      <section class="related-news" aria-labelledby="relatedNewsHeading">
        <div class="related-news__head">
          <h2 id="relatedNewsHeading">Bài viết liên quan</h2>
          <a href="<?= e(url('/tin-tuc')) ?>" class="btn btn--outline">Xem tất cả bài viết</a>
        </div>

        <div class="related-news__grid">
          <?php foreach ($relatedPosts as $rel): ?>
            <?php
              $relUrl = url('/tin-tuc/' . (string) $rel['slug']);
              $relDate = !empty($rel['created_at']) ? date('d/m/Y', strtotime((string) $rel['created_at'])) : '';
            ?>
            <article class="news-item">
              <a class="news-item__thumb" href="<?= e($relUrl) ?>">
                <img
                  src="<?= e(asset((string) $rel['cover_image'])) ?>"
                  alt="<?= e((string) $rel['title']) ?>"
                  width="600"
                  height="375"
                  loading="lazy"
                >
              </a>
              <div class="news-item__body">
                <div class="news-item__meta">
                  <span class="news-cat-badge"><?= e((string) $rel['category']) ?></span>
                  <span><?= e($relDate) ?></span>
                </div>
                <h3 class="news-item__title">
                  <a href="<?= e($relUrl) ?>"><?= e((string) $rel['title']) ?></a>
                </h3>
                <a class="news-item__link" href="<?= e($relUrl) ?>">Đọc tiếp →</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>
  </div>
</div>