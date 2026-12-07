<?php
declare(strict_types=1);
?>
<div class="admin-page-head">
  <h1 class="admin-page-title">Câu hỏi Hỏi/đáp (FAQ)</h1>
  <div class="admin-actions">
    <a href="<?= e(url('/hoi-dap')) ?>" class="admin-btn admin-btn--ghost">Xem trang Hỏi/đáp</a>
    <button id="addNewFaqBtn" type="button" class="admin-btn admin-btn--primary">+ Thêm câu hỏi</button>
  </div>
</div>

<!-- Bảng danh sách câu hỏi -->
<section class="admin-card" aria-labelledby="faqTableTitle">
  <div class="admin-card-head">
    <h2 id="faqTableTitle" class="admin-card-head__title">Danh sách câu hỏi</h2>
  </div>

  <!-- Thanh tìm kiếm & lọc -->
  <div class="admin-toolbar">
    <form class="admin-filter-form" action="<?= e(url('/admin/faqs')) ?>" method="get">
      <input
        class="admin-input"
        type="search"
        name="keyword"
        value="<?= e($filters['keyword'] ?? '') ?>"
        placeholder="Tìm theo mã, câu hỏi, trả lời..."
        aria-label="Tìm theo nội dung câu hỏi"
      >
      <select class="admin-select" name="category" aria-label="Lọc theo nhóm câu hỏi">
        <option value="">Tất cả nhóm</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= e($cat) ?>"<?= ($filters['category'] ?? '') === $cat ? ' selected' : '' ?>><?= e($cat) ?></option>
        <?php endforeach; ?>
      </select>
      <select class="admin-select" name="status" aria-label="Lọc theo trạng thái hiển thị">
        <option value="">Tất cả trạng thái</option>
        <option value="1"<?= ($filters['status'] ?? '') === '1' ? ' selected' : '' ?>>Đang hiển thị</option>
        <option value="0"<?= ($filters['status'] ?? '') === '0' ? ' selected' : '' ?>>Tạm ẩn</option>
      </select>
      <button class="admin-btn admin-btn--primary" type="submit">Tìm kiếm</button>
      <?php if (($filters['keyword'] ?? '') !== '' || ($filters['category'] ?? '') !== '' || ($filters['status'] ?? '') !== ''): ?>
        <a class="admin-btn admin-btn--info" href="<?= e(url('/admin/faqs')) ?>">Đặt lại</a>
      <?php endif; ?>
    </form>
  </div>

  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th scope="col">Mã</th>
          <th scope="col">Câu hỏi / Trả lời</th>
          <th scope="col">Nhóm</th>
          <th scope="col">Thứ tự</th>
          <th scope="col">Trạng thái</th>
          <th scope="col">Cập nhật</th>
          <th scope="col">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($faqs)): ?>
          <tr>
            <td colspan="7" style="text-align:center;padding:28px;color:var(--text-muted);">
              Không tìm thấy câu hỏi FAQ nào phù hợp với bộ lọc hiện tại.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($faqs as $faq): ?>
            <?php
              $fid = (int) $faq['id'];
              $isActive = (int) ($faq['is_active'] ?? 1) === 1;
              $updatedDate = !empty($faq['updated_at']) ? date('d/m/Y', strtotime((string) $faq['updated_at'])) : '—';
            ?>
            <tr>
              <td><strong><?= e($faq['faq_code']) ?></strong></td>
              <td>
                <span class="admin-faq-q"><?= e((string) $faq['question']) ?></span>
                <span class="admin-faq-a"><?= e((string) $faq['answer']) ?></span>
              </td>
              <td><span class="admin-tag"><?= e((string) $faq['category']) ?></span></td>
              <td><?= (int) $faq['sort_order'] ?></td>
              <td>
                <?php if ($isActive): ?>
                  <span class="admin-badge admin-badge--success">Đang hiển thị</span>
                <?php else: ?>
                  <span class="admin-badge admin-badge--warning">Tạm ẩn</span>
                <?php endif; ?>
              </td>
              <td><?= e($updatedDate) ?></td>
              <td>
                <div class="admin-actions">
                  <button
                    type="button"
                    class="admin-btn admin-btn--info admin-btn--sm"
                    data-edit-faq
                    data-id="<?= $fid ?>"
                    data-code="<?= e((string) $faq['faq_code']) ?>"
                    data-category="<?= e((string) $faq['category']) ?>"
                    data-order="<?= (int) $faq['sort_order'] ?>"
                    data-question="<?= e((string) $faq['question']) ?>"
                    data-answer="<?= e((string) $faq['answer']) ?>"
                    data-active="<?= $isActive ? '1' : '0' ?>"
                  >Sửa</button>

                  <form action="<?= e(url('/admin/faqs/' . $fid . '/toggle')) ?>" method="post" style="margin:0;">
                    <?= csrf_field() ?>
                    <button type="submit" class="admin-btn admin-btn--warning admin-btn--sm">
                      <?= $isActive ? 'Ẩn' : 'Hiện' ?>
                    </button>
                  </form>

                  <form action="<?= e(url('/admin/faqs/' . $fid . '/delete')) ?>" method="post" style="margin:0;">
                    <?= csrf_field() ?>
                    <button
                      type="submit"
                      class="admin-btn admin-btn--danger admin-btn--sm"
                      data-confirm="Bạn có chắc chắn muốn xóa câu hỏi <?= e((string) $faq['faq_code']) ?>?"
                    >Xóa</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="admin-pagination-bar">
    <p class="admin-pagination-info"><?= e($paginator->summary('câu hỏi')) ?></p>
    <nav aria-label="Phân trang câu hỏi">
      <?= $paginator->render('/admin/faqs', $filters, 'admin') ?>
    </nav>
  </div>
</section>

<!-- Khối 2 cột bên dưới: Biểu mẫu Thêm/Sửa & Danh sách Nhóm câu hỏi -->
<div class="admin-layout-2col" style="margin-top: 20px;">
  <section class="admin-card" aria-labelledby="faqFormTitle">
    <div class="admin-card-head">
      <h2 id="faqFormTitle" class="admin-card-head__title">Thêm câu hỏi mới</h2>
    </div>

    <form id="faqForm" action="<?= e(url('/admin/faqs/store')) ?>" method="post" data-validate="true">
      <?= csrf_field() ?>

      <div class="admin-card__body admin-form-grid">
        <div class="admin-field">
          <label class="admin-label" for="faqCategory">Nhóm câu hỏi <span class="req">*</span></label>
          <input
            class="admin-input"
            id="faqCategory"
            name="category"
            type="text"
            list="faqCategoryList"
            required
            minlength="2"
            maxlength="100"
            placeholder="Chọn nhóm có sẵn hoặc nhập nhóm mới"
            data-msg-required="Vui lòng nhập hoặc chọn nhóm câu hỏi."
          >
          <datalist id="faqCategoryList">
            <?php foreach ($categories as $cat): ?>
              <option value="<?= e($cat) ?>"></option>
            <?php endforeach; ?>
          </datalist>
        </div>

        <div class="admin-field">
          <label class="admin-label" for="faqOrder">Thứ tự hiển thị <span class="req">*</span></label>
          <input
            class="admin-input"
            id="faqOrder"
            name="sort_order"
            type="number"
            min="1"
            max="99"
            value="1"
            required
            data-msg-required="Vui lòng nhập thứ tự hiển thị."
          >
        </div>

        <div class="admin-field is-full">
          <label class="admin-label" for="faqQuestion">Câu hỏi <span class="req">*</span></label>
          <input
            class="admin-input"
            id="faqQuestion"
            name="question"
            type="text"
            required
            minlength="10"
            maxlength="255"
            placeholder="Ví dụ: Nước ép lạnh bảo quản được bao lâu?"
            data-msg-required="Vui lòng nhập nội dung câu hỏi."
          >
        </div>

        <div class="admin-field is-full">
          <label class="admin-label" for="faqAnswer">Câu trả lời <span class="req">*</span></label>
          <textarea
            class="admin-textarea"
            id="faqAnswer"
            name="answer"
            required
            minlength="15"
            maxlength="2000"
            rows="6"
            placeholder="Trả lời ngắn gọn, rõ ràng..."
            data-msg-required="Vui lòng nhập câu trả lời."
          ></textarea>
          <p class="admin-counter" id="faqAnswerCount" aria-live="polite">0/2000 ký tự</p>
        </div>

        <div class="admin-field is-full">
          <label class="admin-check" for="faqVisible">
            <input id="faqVisible" name="is_active" type="checkbox" value="1" checked>
            Hiển thị câu hỏi này trên trang Hỏi/đáp
          </label>
        </div>
      </div>

      <div class="admin-form-actions">
        <button type="submit" class="admin-btn admin-btn--primary" id="faqSubmitBtn">Lưu câu hỏi</button>
        <button type="button" class="admin-btn admin-btn--ghost" id="faqResetBtn">Hủy / Tạo mới</button>
      </div>
    </form>
  </section>

  <!-- Cột phải: Thống kê nhanh theo nhóm câu hỏi -->
  <section class="admin-card" aria-labelledby="faqGroupTitle">
    <div class="admin-card-head">
      <h2 id="faqGroupTitle" class="admin-card-head__title">Nhóm câu hỏi hiện có</h2>
    </div>

    <div class="admin-card__body">
      <ul class="admin-group-list">
        <?php foreach ($categoryStats as $st): ?>
          <li>
            <span>
              <span class="admin-group-list__name"><?= e((string) $st['category']) ?></span>
              <span class="admin-group-list__meta">
                <?= (int) $st['total'] ?> câu hỏi (<?= (int) $st['active_count'] ?> đang hiển thị)
              </span>
            </span>
            <a
              class="admin-btn admin-btn--info admin-btn--sm"
              href="<?= e(url('/admin/faqs') . '?category=' . rawurlencode((string) $st['category'])) ?>"
            >Lọc nhóm</a>
          </li>
        <?php endforeach; ?>
      </ul>
      <p class="admin-hint" style="margin-top: 14px;">
        Để tạo nhóm mới, chỉ cần gõ tên nhóm mới vào ô <strong>Nhóm câu hỏi</strong> khi thêm hoặc sửa câu hỏi bên cạnh.
      </p>
    </div>
  </section>
</div>

<script>
(function () {
  'use strict';

  const storeUrl = <?= json_encode(url('/admin/faqs/store'), JSON_UNESCAPED_SLASHES) ?>;
  const updateBaseUrl = <?= json_encode(url('/admin/faqs/'), JSON_UNESCAPED_SLASHES) ?>;

  document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('faqForm');
    const heading = document.getElementById('faqFormTitle');
    const submitBtn = document.getElementById('faqSubmitBtn');
    const categoryInput = document.getElementById('faqCategory');
    const orderInput = document.getElementById('faqOrder');
    const questionInput = document.getElementById('faqQuestion');
    const answerInput = document.getElementById('faqAnswer');
    const answerCounter = document.getElementById('faqAnswerCount');
    const visibleInput = document.getElementById('faqVisible');

    function updateCounter() {
      if (!answerInput || !answerCounter) return;
      answerCounter.textContent = answerInput.value.length + '/2000 ký tự';
    }

    function switchToCreateMode() {
      form.action = storeUrl;
      form.reset();
      orderInput.value = '1';
      visibleInput.checked = true;
      heading.textContent = 'Thêm câu hỏi mới';
      submitBtn.textContent = 'Lưu câu hỏi';
      updateCounter();
    }

    if (answerInput) {
      answerInput.addEventListener('input', updateCounter);
      updateCounter();
    }

    document.querySelectorAll('[data-edit-faq]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const d = btn.dataset;
        form.action = updateBaseUrl + d.id + '/update';
        categoryInput.value = d.category || '';
        orderInput.value = d.order || '1';
        questionInput.value = d.question || '';
        answerInput.value = d.answer || '';
        visibleInput.checked = d.active === '1';
        heading.textContent = 'Chỉnh sửa câu hỏi ' + (d.code || '');
        submitBtn.textContent = 'Lưu cập nhật';
        updateCounter();
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        questionInput.focus();
      });
    });

    const addBtn = document.getElementById('addNewFaqBtn');
    if (addBtn) {
      addBtn.addEventListener('click', function () {
        switchToCreateMode();
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        categoryInput.focus();
      });
    }

    const resetBtn = document.getElementById('faqResetBtn');
    if (resetBtn) {
      resetBtn.addEventListener('click', switchToCreateMode);
    }
  });
})();
</script>