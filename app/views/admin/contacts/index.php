<?php
declare(strict_types=1);

$statusBadgeMap = [
    'unread'  => ['label' => 'Chưa đọc', 'cls' => 'admin-badge--warning'],
    'read'    => ['label' => 'Đã đọc', 'cls' => 'admin-badge--info'],
    'replied' => ['label' => 'Đã phản hồi', 'cls' => 'admin-badge--success'],
];
?>
<div class="admin-page-head">
  <h1 class="admin-page-title">Quản lý liên hệ khách hàng</h1>
  <a href="<?= e(url('/lien-he')) ?>" class="admin-btn admin-btn--info">Mở trang Liên hệ khách</a>
</div>

<!-- Tóm tắt trạng thái nhanh -->
<div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:16px;">
  <span class="admin-badge admin-badge--info">Tổng: <?= (int) ($summary['total'] ?? 0) ?></span>
  <span class="admin-badge admin-badge--warning">Chưa đọc: <?= (int) ($summary['unread'] ?? 0) ?></span>
  <span class="admin-badge admin-badge--info">Đã đọc: <?= (int) ($summary['read'] ?? 0) ?></span>
  <span class="admin-badge admin-badge--success">Đã phản hồi: <?= (int) ($summary['replied'] ?? 0) ?></span>
</div>

<section class="admin-card" aria-label="Danh sách liên hệ khách hàng">
  <div class="admin-card-head">
    <h2 class="admin-card-head__title">Danh sách yêu cầu liên hệ</h2>
  </div>

  <!-- Thanh tìm kiếm & bộ lọc trạng thái -->
  <div class="admin-toolbar">
    <form class="admin-filter-form" action="<?= e(url('/admin/contacts')) ?>" method="get">
      <input
        class="admin-input"
        type="search"
        name="keyword"
        value="<?= e($filters['keyword'] ?? '') ?>"
        placeholder="Tìm mã, họ tên, email, chủ đề..."
        aria-label="Tìm kiếm liên hệ theo mã, họ tên, email hoặc chủ đề"
      >
      <select class="admin-select" name="status" aria-label="Lọc theo trạng thái liên hệ">
        <option value="">Tất cả trạng thái</option>
        <option value="unread"<?= ($filters['status'] ?? '') === 'unread' ? ' selected' : '' ?>>Chưa đọc</option>
        <option value="read"<?= ($filters['status'] ?? '') === 'read' ? ' selected' : '' ?>>Đã đọc</option>
        <option value="replied"<?= ($filters['status'] ?? '') === 'replied' ? ' selected' : '' ?>>Đã phản hồi</option>
      </select>
      <button class="admin-btn admin-btn--primary" type="submit">Lọc liên hệ</button>
      <?php if (($filters['keyword'] ?? '') !== '' || ($filters['status'] ?? '') !== ''): ?>
        <a class="admin-btn admin-btn--info" href="<?= e(url('/admin/contacts')) ?>">Đặt lại</a>
      <?php endif; ?>
    </form>
  </div>

  <!-- Bảng dữ liệu liên hệ -->
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Mã</th>
          <th>Họ tên</th>
          <th>Email</th>
          <th>Chủ đề</th>
          <th>Ngày gửi</th>
          <th>Trạng thái</th>
          <th>Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($contacts)): ?>
          <tr>
            <td colspan="7" class="r1-empty-row">Không tìm thấy liên hệ phù hợp với điều kiện lọc.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($contacts as $c): ?>
            <?php
              $cid = (int) $c['id'];
              $st = (string) ($c['status'] ?? 'unread');
              $badge = $statusBadgeMap[$st] ?? $statusBadgeMap['unread'];
              $sentDateShort = !empty($c['created_at']) ? date('d/m/Y', strtotime((string) $c['created_at'])) : '—';
              $sentDateFull = !empty($c['created_at']) ? date('d/m/Y H:i', strtotime((string) $c['created_at'])) : '—';
            ?>
            <tr>
              <td><strong><?= e($c['contact_code']) ?></strong></td>
              <td><?= e($c['name']) ?></td>
              <td><?= e($c['email']) ?></td>
              <td><?= e($c['subject']) ?></td>
              <td><?= e($sentDateShort) ?></td>
              <td><span class="admin-badge <?= e($badge['cls']) ?>"><?= e($badge['label']) ?></span></td>
              <td>
                <div class="admin-actions">
                  <button
                    type="button"
                    class="admin-btn admin-btn--info admin-btn--sm"
                    data-open-contact="true"
                    data-id="<?= $cid ?>"
                    data-code="<?= e($c['contact_code']) ?>"
                    data-name="<?= e($c['name']) ?>"
                    data-email="<?= e($c['email']) ?>"
                    data-phone="<?= e((string) ($c['phone'] ?: 'Không có')) ?>"
                    data-subject="<?= e($c['subject']) ?>"
                    data-date="<?= e($sentDateFull) ?>"
                    data-status="<?= e($st) ?>"
                    data-message="<?= e((string) $c['message']) ?>"
                    data-note="<?= e((string) ($c['admin_reply'] ?? '')) ?>"
                  >Chi tiết</button>

                  <form action="<?= e(url('/admin/contacts/' . $cid . '/delete')) ?>" method="post" style="margin:0;">
                    <?= csrf_field() ?>
                    <button
                      type="submit"
                      class="admin-btn admin-btn--danger admin-btn--sm"
                      data-confirm="Bạn có chắc chắn muốn xóa liên hệ của <?= e($c['name']) ?> (<?= e($c['contact_code']) ?>)?"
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

  <!-- Thanh phân trang chuẩn -->
  <div class="admin-pagination-bar">
    <p class="admin-pagination-info"><?= e($paginator->summary('liên hệ')) ?></p>
    <nav aria-label="Phân trang danh sách liên hệ">
      <?= $paginator->render('/admin/contacts', $filters, 'admin') ?>
    </nav>
  </div>
</section>

<!-- ==================== MODAL XEM CHI TIẾT & GHI CHÚ PHẢN HỒI ==================== -->
<div id="contactDetailModal" class="r1-modal" role="dialog" aria-modal="true" aria-labelledby="contactModalTitle" hidden>
  <div class="r1-modal__dialog">
    <div class="r1-modal__head">
      <h2 id="contactModalTitle" class="r1-modal__title">Chi tiết liên hệ</h2>
      <button id="closeContactModal" class="r1-modal__close" type="button" aria-label="Đóng cửa sổ">×</button>
    </div>

    <div class="r1-modal__body">
      <div class="r1-detail-box">
        <p><strong>Người gửi:</strong> <span id="modalSenderName"></span> (<span id="modalSenderEmail"></span>)</p>
        <p><strong>Số điện thoại:</strong> <span id="modalSenderPhone"></span> • <strong>Ngày gửi:</strong> <span id="modalSentDate"></span></p>
        <p><strong>Chủ đề:</strong> <span id="modalSubject"></span></p>
        <p><strong>Nội dung khách gửi:</strong></p>
        <p id="modalMessage" style="white-space:pre-line;"></p>
      </div>

      <form id="contactReplyForm" method="post">
        <?= csrf_field() ?>

        <div class="r1-admin-field">
          <label class="r1-admin-label" for="modalStatusSelect">Trạng thái xử lý <span class="form-required">*</span></label>
          <select id="modalStatusSelect" class="r1-admin-select" name="status" required>
            <option value="unread">Chưa đọc</option>
            <option value="read">Đã đọc</option>
            <option value="replied">Đã phản hồi</option>
          </select>
        </div>

        <div class="r1-admin-field">
          <label class="r1-admin-label" for="modalReplyNote">Ghi chú / Nội dung phản hồi</label>
          <textarea id="modalReplyNote" class="r1-admin-textarea" name="reply_note" rows="4" maxlength="2000" placeholder="Nhập ghi chú xử lý hoặc nội dung đã phản hồi cho khách hàng (bắt buộc nếu chọn Đã phản hồi)..."></textarea>
        </div>

        <div class="r1-admin-form-actions">
          <button type="submit" class="admin-btn admin-btn--primary">Lưu cập nhật</button>
          <button id="cancelContactModal" type="button" class="admin-btn admin-btn--info">Đóng</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
(function () {
  'use strict';

  const updateBaseUrl = <?= json_encode(url('/admin/contacts/'), JSON_UNESCAPED_SLASHES) ?>;

  document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('contactDetailModal');
    const closeBtn = document.getElementById('closeContactModal');
    const cancelBtn = document.getElementById('cancelContactModal');
    const replyForm = document.getElementById('contactReplyForm');
    const modalStatusSelect = document.getElementById('modalStatusSelect');
    const modalReplyNote = document.getElementById('modalReplyNote');

    function closeModal() {
      if (modal) modal.hidden = true;
    }

    document.querySelectorAll('[data-open-contact]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const d = btn.dataset;
        replyForm.action = updateBaseUrl + d.id + '/update';
        document.getElementById('contactModalTitle').textContent = 'Chi tiết liên hệ #' + (d.code || '');
        document.getElementById('modalSenderName').textContent = d.name || '';
        document.getElementById('modalSenderEmail').textContent = d.email || '';
        document.getElementById('modalSenderPhone').textContent = d.phone || '';
        document.getElementById('modalSentDate').textContent = d.date || '';
        document.getElementById('modalSubject').textContent = d.subject || '';
        document.getElementById('modalMessage').textContent = d.message || '';

        const currentStatus = d.status || 'unread';
        modalStatusSelect.value = currentStatus === 'unread' ? 'read' : currentStatus;
        modalReplyNote.value = d.note || '';

        modal.hidden = false;
        modalReplyNote.focus();
      });
    });

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
    if (modal) {
      modal.addEventListener('click', function (event) {
        if (event.target === modal) closeModal();
      });
    }
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && modal && !modal.hidden) closeModal();
    });
  });
})();
</script>