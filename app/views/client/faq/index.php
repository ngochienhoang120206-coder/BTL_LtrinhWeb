<?php
declare(strict_types=1);
?>
<section class="page-hero page-hero--compact" aria-labelledby="faqTitle">
  <div class="container">
    <nav aria-label="Đường dẫn trang">
      <ol class="breadcrumb">
        <li><a href="<?= e(url('/')) ?>">Trang chủ</a></li>
        <li aria-current="page">Hỏi/đáp</li>
      </ol>
    </nav>
    <h1 id="faqTitle" class="page-hero__title">Câu hỏi thường gặp</h1>
    <p class="page-hero__lead">Mọi điều bạn cần biết về bảo quản nước ép lạnh, liệu trình Detox, đặt giao hàng và thành phần trong các loại Sauce tại Verde Sana.</p>
  </div>
</section>

<section class="section" aria-label="Danh sách câu hỏi thường gặp">
  <div class="container faq-layout">
    <!-- Cột trái: tìm kiếm & nhóm câu hỏi -->
    <aside class="faq-side" aria-label="Tìm kiếm và lọc câu hỏi">
      <form class="faq-search" action="<?= e(url('/hoi-dap')) ?>" method="get" role="search" id="faqSearchForm">
        <label for="faqKeyword">Tìm nhanh câu hỏi</label>
        <input id="faqKeyword" type="search" name="q" value="<?= e($initialKeyword ?? '') ?>" placeholder="Ví dụ: bảo quản, giao hàng..." autocomplete="off">
      </form>

      <h2 class="faq-side__title">Nhóm câu hỏi</h2>
      <ul class="faq-cats" id="faqCats">
        <li>
          <button type="button" class="faq-cats__btn is-active" data-filter="all" aria-pressed="true">
            Tất cả <span class="faq-cats__count"><?= (int) $totalFaqs ?></span>
          </button>
        </li>
        <?php foreach ($faqGroups as $group): ?>
          <li>
            <button type="button" class="faq-cats__btn" data-filter="<?= e((string) $group['slug']) ?>" aria-pressed="false">
              <?= e((string) $group['name']) ?>
              <span class="faq-cats__count"><?= count($group['items']) ?></span>
            </button>
          </li>
        <?php endforeach; ?>
      </ul>
    </aside>

    <!-- Cột phải: danh sách Accordion -->
    <div>
      <div class="faq-toolbar">
        <p class="faq-result" id="faqResult" aria-live="polite">Đang hiển thị <?= (int) $totalFaqs ?> câu hỏi</p>
        <button type="button" class="btn btn--outline" id="faqToggleAll" aria-pressed="false">Mở tất cả</button>
      </div>

      <?php if (empty($faqGroups)): ?>
        <p class="faq-empty">Hiện chưa có câu hỏi thường gặp nào được xuất bản.</p>
      <?php else: ?>
        <?php
          $gIndex = 0;
          $qIndex = 0;
        ?>
        <?php foreach ($faqGroups as $group): ?>
          <?php $gIndex++; ?>
          <section class="faq-group" data-group="<?= e((string) $group['slug']) ?>" aria-labelledby="g<?= $gIndex ?>">
            <h2 id="g<?= $gIndex ?>" class="faq-group__title"><?= e((string) $group['name']) ?></h2>

            <?php foreach ($group['items'] as $item): ?>
              <?php $qIndex++; ?>
              <div class="faq-item">
                <h3 class="faq-item__q">
                  <button type="button" class="faq-item__btn" id="faq-q<?= $qIndex ?>" aria-expanded="false" aria-controls="faq-a<?= $qIndex ?>">
                    <span><?= e((string) $item['question']) ?></span><span class="faq-item__icon" aria-hidden="true"></span>
                  </button>
                </h3>
                <div class="faq-item__panel" id="faq-a<?= $qIndex ?>" role="region" aria-labelledby="faq-q<?= $qIndex ?>">
                  <div class="faq-item__body">
                    <p><?= nl2br(e((string) $item['answer'])) ?></p>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </section>
        <?php endforeach; ?>
      <?php endif; ?>

      <p class="faq-empty" id="faqEmpty" hidden>Không tìm thấy câu hỏi phù hợp. Bạn hãy thử từ khóa khác hoặc gửi câu hỏi cho chúng tôi qua trang Liên hệ.</p>

      <div class="faq-help">
        <div>
          <h2 class="faq-help__title">Chưa tìm thấy câu trả lời?</h2>
          <p>Đội ngũ Verde Sana luôn sẵn sàng hỗ trợ bạn từ 08:00 đến 20:00 mỗi ngày.</p>
        </div>
        <a href="<?= e(url('/lien-he')) ?>" class="btn btn--primary">Gửi câu hỏi cho chúng tôi</a>
      </div>
    </div>
  </div>
</section>