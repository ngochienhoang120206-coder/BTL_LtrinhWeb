<?php
declare(strict_types=1);

$lockReasonLabels = [
    'spam'      => 'Nghi ngờ spam / bình luận rác',
    'violation' => 'Vi phạm điều khoản sử dụng',
    'request'   => 'Theo yêu cầu của người dùng',
    'other'     => 'Lý do khác',
];
?>
<div class="admin-page-head">
  <h1 class="admin-page-title">Quản lý người dùng</h1>
</div>

<!-- 4 Thẻ thống kê nhanh -->
<ul class="user-stats" aria-label="Thống kê tài khoản">
  <li class="user-stat">
    <span class="user-stat__label">Tổng tài khoản</span>
    <span class="user-stat__value"><?= (int) ($summary['total'] ?? 0) ?></span>
  </li>
  <li class="user-stat">
    <span class="user-stat__label">Thành viên</span>
    <span class="user-stat__value"><?= (int) ($summary['members'] ?? 0) ?></span>
  </li>
  <li class="user-stat">
    <span class="user-stat__label">Quản trị viên</span>
    <span class="user-stat__value"><?= (int) ($summary['admins'] ?? 0) ?></span>
  </li>
  <li class="user-stat">
    <span class="user-stat__label">Đang bị khóa</span>
    <span class="user-stat__value user-stat__value--danger"><?= (int) ($summary['locked'] ?? 0) ?></span>
  </li>
</ul>

<!-- Bảng danh sách tài khoản -->
<section class="admin-card" aria-labelledby="usersTableHeading">
  <div class="admin-card-head">
    <h2 id="usersTableHeading" class="admin-card-head__title">Danh sách tài khoản</h2>
  </div>

  <div class="admin-toolbar">
    <form class="admin-filter-form" action="<?= e(url('/admin/users')) ?>" method="get">
      <input
        class="admin-input"
        type="search"
        name="keyword"
        value="<?= e($filters['keyword'] ?? '') ?>"
        placeholder="Tìm theo họ tên, email, SĐT, mã..."
        aria-label="Tìm theo họ tên, email, số điện thoại hoặc mã người dùng"
      >
      <select class="admin-select" name="role" aria-label="Lọc theo vai trò">
        <option value="">Tất cả vai trò</option>
        <option value="member"<?= ($filters['role'] ?? '') === 'member' ? ' selected' : '' ?>>Thành viên</option>
        <option value="admin"<?= ($filters['role'] ?? '') === 'admin' ? ' selected' : '' ?>>Quản trị viên</option>
      </select>
      <select class="admin-select" name="status" aria-label="Lọc theo trạng thái">
        <option value="">Tất cả trạng thái</option>
        <option value="active"<?= ($filters['status'] ?? '') === 'active' ? ' selected' : '' ?>>Hoạt động</option>
        <option value="locked"<?= ($filters['status'] ?? '') === 'locked' ? ' selected' : '' ?>>Đã khóa</option>
      </select>
      <button class="admin-btn admin-btn--primary" type="submit">Tìm kiếm</button>
      <?php if (($filters['keyword'] ?? '') !== '' || ($filters['role'] ?? '') !== '' || ($filters['status'] ?? '') !== ''): ?>
        <a class="admin-btn admin-btn--info" href="<?= e(url('/admin/users')) ?>">Đặt lại</a>
      <?php endif; ?>
    </form>
  </div>

  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th scope="col">Mã</th>
          <th scope="col">Người dùng</th>
          <th scope="col">Số điện thoại</th>
          <th scope="col">Vai trò</th>
          <th scope="col">Ngày tạo</th>
          <th scope="col">Trạng thái</th>
          <th scope="col">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($users)): ?>
          <tr>
            <td colspan="7" style="text-align:center;padding:28px;color:var(--text-muted);">
              Không tìm thấy tài khoản nào phù hợp với bộ lọc hiện tại.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($users as $u): ?>
            <?php
              $uid = (int) $u['id'];
              $isSelf = $uid === (int) $currentAdminId;
              $isLocked = (int) $u['is_locked'] === 1;
              $isAdmin = ($u['role'] ?? 'member') === 'admin';
              $avatarUrl = asset(!empty($u['avatar']) ? (string) $u['avatar'] : 'assets/images/avatars/avatar-default.png');
              $createdDate = !empty($u['created_at']) ? date('d/m/Y', strtotime((string) $u['created_at'])) : '—';
              $lockReasonText = $isLocked
                  ? ($lockReasonLabels[(string) ($u['lock_reason'] ?? '')] ?? 'Đã bị khóa bởi quản trị viên')
                  : '';
            ?>
            <tr class="<?= $isLocked ? 'is-locked' : '' ?>">
              <td><strong><?= e($u['user_code']) ?></strong></td>
              <td>
                <div class="user-cell">
                  <img class="user-avatar" src="<?= e($avatarUrl) ?>" alt="Ảnh đại diện <?= e($u['name']) ?>" width="40" height="40">
                  <div>
                    <span class="user-name">
                      <?= e($u['name']) ?>
                      <?php if ($isSelf): ?>
                        <span class="user-you">Bạn</span>
                      <?php endif; ?>
                    </span>
                    <span class="user-email"><?= e($u['email']) ?></span>
                  </div>
                </div>
              </td>
              <td><?= e($u['phone'] ?: '—') ?></td>
              <td>
                <span class="user-role <?= $isAdmin ? 'user-role--admin' : 'user-role--member' ?>">
                  <?= $isAdmin ? 'Quản trị viên' : 'Thành viên' ?>
                </span>
              </td>
              <td><?= e($createdDate) ?></td>
              <td>
                <?php if ($isLocked): ?>
                  <span class="admin-badge admin-badge--danger" title="<?= e($lockReasonText) ?>">Đã khóa</span>
                <?php else: ?>
                  <span class="admin-badge admin-badge--success">Hoạt động</span>
                <?php endif; ?>
              </td>
              <td>
                <div class="admin-actions">
                  <button
                    type="button"
                    class="admin-btn admin-btn--info admin-btn--sm"
                    data-open-edit-user
                    data-id="<?= $uid ?>"
                    data-code="<?= e($u['user_code']) ?>"
                    data-name="<?= e($u['name']) ?>"
                    data-email="<?= e($u['email']) ?>"
                    data-phone="<?= e((string) ($u['phone'] ?? '')) ?>"
                    data-role="<?= e((string) $u['role']) ?>"
                    data-street="<?= e((string) ($u['address_street'] ?? '')) ?>"
                    data-ward="<?= e((string) ($u['address_ward'] ?? '')) ?>"
                    data-city="<?= e((string) ($u['address_city'] ?? '')) ?>"
                    data-avatar="<?= e($avatarUrl) ?>"
                    data-created="<?= e($createdDate) ?>"
                    data-locked="<?= $isLocked ? '1' : '0' ?>"
                    data-lock-reason="<?= e($lockReasonText) ?>"
                    data-lock-note="<?= e((string) ($u['lock_note'] ?? '')) ?>"
                    data-self="<?= $isSelf ? '1' : '0' ?>"
                  >Xem/Sửa</button>

                  <button
                    type="button"
                    class="admin-btn admin-btn--info admin-btn--sm"
                    data-open-reset-pass
                    data-id="<?= $uid ?>"
                    data-code="<?= e($u['user_code']) ?>"
                    data-name="<?= e($u['name']) ?>"
                  >Đặt lại MK</button>

                  <?php if ($isLocked): ?>
                    <form action="<?= e(url('/admin/users/' . $uid . '/toggle-lock')) ?>" method="post" style="margin:0;">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="unlock">
                      <button
                        type="submit"
                        class="admin-btn admin-btn--success admin-btn--sm"
                        data-confirm="Xác nhận mở khóa tài khoản <?= e($u['name']) ?> (<?= e($u['user_code']) ?>)?"
                      >Mở khóa</button>
                    </form>
                  <?php else: ?>
                    <button
                      type="button"
                      class="admin-btn admin-btn--warning admin-btn--sm"
                      data-open-lock-user
                      data-id="<?= $uid ?>"
                      data-code="<?= e($u['user_code']) ?>"
                      data-name="<?= e($u['name']) ?>"
                      <?= $isSelf ? 'disabled title="Không thể tự khóa tài khoản đang đăng nhập"' : '' ?>
                    >Khóa</button>
                  <?php endif; ?>

                  <form action="<?= e(url('/admin/users/' . $uid . '/delete')) ?>" method="post" style="margin:0;">
                    <?= csrf_field() ?>
                    <button
                      type="submit"
                      class="admin-btn admin-btn--danger admin-btn--sm"
                      <?= $isSelf ? 'disabled title="Không thể tự xóa tài khoản đang đăng nhập"' : 'data-confirm="Bạn có chắc chắn muốn xóa vĩnh viễn tài khoản ' . e($u['name']) . ' (' . e($u['user_code']) . ')?"' ?>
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
    <p class="admin-pagination-info"><?= e($paginator->summary('tài khoản')) ?></p>
    <nav aria-label="Phân trang danh sách tài khoản">
      <?= $paginator->render('/admin/users', $filters, 'admin') ?>
    </nav>
  </div>
</section>

<!-- ==================== MODAL 1: XEM / SỬA NGƯỜI DÙNG ==================== -->
<dialog id="editUserModal" class="user-modal" aria-labelledby="editUserModalTitle">
  <form id="editUserForm" method="post" data-validate="true">
    <?= csrf_field() ?>
    <div class="user-modal__head">
      <h2 id="editUserModalTitle" class="user-modal__title">Chi tiết & Chỉnh sửa tài khoản</h2>
      <button type="button" class="user-modal__close" data-close-modal aria-label="Đóng">×</button>
    </div>

    <div class="user-modal__body">
      <div class="user-modal__profile">
        <img id="editModalAvatar" class="user-avatar" src="<?= e(asset('assets/images/avatars/avatar-default.png')) ?>" alt="Ảnh đại diện" width="56" height="56">
        <dl class="user-modal__meta">
          <dt>Mã tài khoản:</dt><dd id="editModalCode">—</dd>
          <dt>Ngày tạo:</dt><dd id="editModalCreated">—</dd>
          <dt>Trạng thái:</dt><dd id="editModalStatus">—</dd>
        </dl>
      </div>

      <p id="editModalLockNote" class="user-modal__note" hidden></p>

      <div class="user-form-grid">
        <div class="user-field">
          <label class="user-label" for="editUserName">Họ và tên <span class="req">*</span></label>
          <input id="editUserName" class="admin-input" type="text" name="name" required minlength="2" maxlength="100">
        </div>

        <div class="user-field">
          <label class="user-label" for="editUserEmail">Email <span class="req">*</span></label>
          <input id="editUserEmail" class="admin-input" type="email" name="email" required maxlength="150">
        </div>

        <div class="user-field">
          <label class="user-label" for="editUserPhone">Số điện thoại</label>
          <input id="editUserPhone" class="admin-input" type="tel" name="phone" data-rule="phone" placeholder="0901234567">
        </div>

        <div class="user-field">
          <label class="user-label" for="editUserRole">Vai trò <span class="req">*</span></label>
          <select id="editUserRole" class="admin-select" name="role" required>
            <option value="member">Thành viên</option>
            <option value="admin">Quản trị viên</option>
          </select>
          <p id="editSelfRoleHint" class="user-hint" hidden>Không thể hạ quyền tài khoản quản trị đang đăng nhập.</p>
        </div>

        <fieldset class="user-fieldset">
          <legend>Địa chỉ giao hàng mặc định</legend>
          <div class="user-field is-full">
            <label class="user-label" for="editUserStreet">Số nhà, tên đường</label>
            <input id="editUserStreet" class="admin-input" type="text" name="address_street" maxlength="150">
          </div>
          <div class="user-field">
            <label class="user-label" for="editUserWard">Phường / Xã / Quận</label>
            <input id="editUserWard" class="admin-input" type="text" name="address_ward" maxlength="100">
          </div>
          <div class="user-field">
            <label class="user-label" for="editUserCity">Tỉnh / Thành phố</label>
            <input id="editUserCity" class="admin-input" type="text" name="address_city" maxlength="100">
          </div>
        </fieldset>
      </div>
    </div>

    <div class="user-modal__foot">
      <button type="button" class="admin-btn admin-btn--info" data-close-modal>Hủy</button>
      <button type="submit" class="admin-btn admin-btn--primary">Lưu thay đổi</button>
    </div>
  </form>
</dialog>

<!-- ==================== MODAL 2: ĐẶT LẠI MẬT KHẨU ==================== -->
<dialog id="resetPassModal" class="user-modal user-modal--sm" aria-labelledby="resetPassModalTitle">
  <form id="resetPassForm" method="post" data-validate="true">
    <?= csrf_field() ?>
    <div class="user-modal__head">
      <h2 id="resetPassModalTitle" class="user-modal__title">Đặt lại mật khẩu</h2>
      <button type="button" class="user-modal__close" data-close-modal aria-label="Đóng">×</button>
    </div>

    <div class="user-modal__body">
      <p class="user-modal__note">Đang đặt lại mật khẩu cho: <strong id="resetPassUserLabel">—</strong></p>

      <div class="user-field" style="margin-bottom: 14px;">
        <label class="user-label" for="resetNewPassword">Mật khẩu mới <span class="req">*</span></label>
        <div class="user-pass-row">
          <input id="resetNewPassword" class="admin-input" type="text" name="new_password" required minlength="8" maxlength="64" placeholder="Tối thiểu 8 ký tự">
          <button id="genPassBtn" type="button" class="admin-btn admin-btn--info">Tạo ngẫu nhiên</button>
        </div>
        <p class="user-hint">Mật khẩu sẽ được mã hóa Bcrypt trước khi lưu vào CSDL.</p>
      </div>

      <label class="user-check">
        <input type="checkbox" name="force_password_change" value="1" checked>
        <span>Yêu cầu người dùng đổi mật khẩu sau khi đăng nhập</span>
      </label>
    </div>

    <div class="user-modal__foot">
      <button type="button" class="admin-btn admin-btn--info" data-close-modal>Hủy</button>
      <button type="submit" class="admin-btn admin-btn--primary">Xác nhận đặt lại</button>
    </div>
  </form>
</dialog>

<!-- ==================== MODAL 3: KHÓA TÀI KHOẢN ==================== -->
<dialog id="lockUserModal" class="user-modal user-modal--sm" aria-labelledby="lockUserModalTitle">
  <form id="lockUserForm" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="lock">
    <div class="user-modal__head">
      <h2 id="lockUserModalTitle" class="user-modal__title">Khóa tài khoản</h2>
      <button type="button" class="user-modal__close" data-close-modal aria-label="Đóng">×</button>
    </div>

    <div class="user-modal__body">
      <p class="user-modal__note">Tài khoản <strong id="lockUserLabel">—</strong> sẽ không thể đăng nhập ngay lập tức sau khi khóa.</p>

      <div class="user-field" style="margin-bottom: 14px;">
        <label class="user-label" for="lockReasonSelect">Lý do khóa <span class="req">*</span></label>
        <select id="lockReasonSelect" class="admin-select" name="lock_reason" required>
          <option value="spam">Nghi ngờ spam / bình luận rác</option>
          <option value="violation">Vi phạm điều khoản sử dụng</option>
          <option value="request">Theo yêu cầu của người dùng</option>
          <option value="other">Lý do khác</option>
        </select>
      </div>

      <div class="user-field">
        <label class="user-label" for="lockNoteInput">Ghi chú nội bộ</label>
        <textarea id="lockNoteInput" class="admin-textarea" name="lock_note" maxlength="500" placeholder="Nhập chi tiết lý do khóa (tùy chọn)..."></textarea>
      </div>
    </div>

    <div class="user-modal__foot">
      <button type="button" class="admin-btn admin-btn--info" data-close-modal>Hủy</button>
      <button type="submit" class="admin-btn admin-btn--danger">Xác nhận khóa</button>
    </div>
  </form>
</dialog>

<script>
(function () {
  'use strict';

  const baseUrl = <?= json_encode(url('/admin/users/'), JSON_UNESCAPED_SLASHES) ?>;

  document.addEventListener('DOMContentLoaded', function () {
    const editModal = document.getElementById('editUserModal');
    const editForm = document.getElementById('editUserForm');
    const resetModal = document.getElementById('resetPassModal');
    const resetForm = document.getElementById('resetPassForm');
    const lockModal = document.getElementById('lockUserModal');
    const lockForm = document.getElementById('lockUserForm');

    document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const dlg = btn.closest('dialog');
        if (dlg && dlg.open) dlg.close();
      });
    });

    // Mở Modal Xem / Sửa
    document.querySelectorAll('[data-open-edit-user]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const d = btn.dataset;
        editForm.action = baseUrl + d.id + '/update';
        document.getElementById('editModalAvatar').src = d.avatar || '';
        document.getElementById('editModalCode').textContent = d.code || '—';
        document.getElementById('editModalCreated').textContent = d.created || '—';
        document.getElementById('editModalStatus').textContent = d.locked === '1' ? 'Đã khóa' : 'Hoạt động';

        const lockNoteEl = document.getElementById('editModalLockNote');
        if (d.locked === '1') {
          lockNoteEl.textContent = 'Lý do khóa: ' + (d.lockReason || 'Không rõ') + (d.lockNote ? ' — ' + d.lockNote : '');
          lockNoteEl.hidden = false;
        } else {
          lockNoteEl.hidden = true;
        }

        document.getElementById('editUserName').value = d.name || '';
        document.getElementById('editUserEmail').value = d.email || '';
        document.getElementById('editUserPhone').value = d.phone || '';
        document.getElementById('editUserStreet').value = d.street || '';
        document.getElementById('editUserWard').value = d.ward || '';
        document.getElementById('editUserCity').value = d.city || '';

        const roleSelect = document.getElementById('editUserRole');
        const selfHint = document.getElementById('editSelfRoleHint');
        roleSelect.value = d.role || 'member';
        const isSelf = d.self === '1';
        roleSelect.querySelector('option[value="member"]').disabled = isSelf;
        selfHint.hidden = !isSelf;

        editModal.showModal();
      });
    });

    // Mở Modal Đặt lại mật khẩu
    document.querySelectorAll('[data-open-reset-pass]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const d = btn.dataset;
        resetForm.action = baseUrl + d.id + '/reset-password';
        document.getElementById('resetPassUserLabel').textContent = d.name + ' (' + d.code + ')';
        document.getElementById('resetNewPassword').value = '';
        resetModal.showModal();
      });
    });

    const genPassBtn = document.getElementById('genPassBtn');
    if (genPassBtn) {
      genPassBtn.addEventListener('click', function () {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789@#';
        let pass = 'VS@';
        for (let i = 0; i < 9; i++) {
          pass += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('resetNewPassword').value = pass;
      });
    }

    // Mở Modal Khóa tài khoản
    document.querySelectorAll('[data-open-lock-user]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const d = btn.dataset;
        lockForm.action = baseUrl + d.id + '/toggle-lock';
        document.getElementById('lockUserLabel').textContent = d.name + ' (' + d.code + ')';
        document.getElementById('lockNoteInput').value = '';
        lockModal.showModal();
      });
    });
  });
})();
</script>