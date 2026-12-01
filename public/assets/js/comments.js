(function () {
  'use strict';
  document.addEventListener('DOMContentLoaded', function () {
    const body = document.getElementById('commentsTableBody');
    if (body) initAdmin(body);
    document.querySelectorAll('[data-comment-form]').forEach(initCommentForm);
  });
  function initAdmin(body) {
    const rows = Array.from(body.querySelectorAll('[data-comment]'));
    const search = document.getElementById('commentsSearch');
    const status = document.getElementById('commentsStatus');
    const feedback = document.getElementById('commentsFeedback');
    const empty = document.getElementById('commentsEmpty');
    const info = document.getElementById('commentsPaginationInfo');
    const pager = document.querySelector('#commentsPagination .admin-pagination');
    let type = 'all'; let page = 1; const pageSize = 4;
    function filtered() {
      const query = search.value.trim().toLocaleLowerCase('vi');
      return rows.filter(function (row) {
        return (type === 'all' || row.dataset.type === type) &&
          (status.value === 'all' || row.dataset.status === status.value) &&
          (!query || (row.dataset.name + ' ' + row.dataset.content + ' ' + row.dataset.item).toLocaleLowerCase('vi').includes(query));
      });
    }
    function render() {
      const result = filtered(); const pageCount = Math.max(1, Math.ceil(result.length / pageSize));
      page = Math.min(page, pageCount); const start = (page - 1) * pageSize;
      const visible = new Set(result.slice(start, start + pageSize));
      rows.forEach(function (row) { row.hidden = !visible.has(row); });
      empty.hidden = result.length > 0;
      info.textContent = result.length ? 'Hiển thị ' + (start + 1) + '–' + Math.min(start + pageSize, result.length) + ' trên tổng số ' + result.length + ' bình luận' : 'Không có bình luận phù hợp.';
      pager.replaceChildren();
      function addPage(label, target, active, disabled) {
        const li = document.createElement('li'); const button = document.createElement('button');
        button.type = 'button'; button.className = 'admin-pagination__link' + (active ? ' is-active' : '') + (disabled ? ' is-disabled' : '');
        button.textContent = label; button.disabled = disabled;
        if (active) button.setAttribute('aria-current', 'page');
        button.addEventListener('click', function () { page = target; render(); }); li.append(button); pager.append(li);
      }
      addPage('« Trước', Math.max(1, page - 1), false, page === 1);
      for (let index = 1; index <= pageCount; index += 1) addPage(String(index), index, index === page, false);
      addPage('Sau »', Math.min(pageCount, page + 1), false, page === pageCount);
    }
    function updateCounts() {
      document.querySelectorAll('[data-count]').forEach(function (badge) {
        const key = badge.dataset.count;
        badge.textContent = key === 'all' ? rows.length : rows.filter(function (row) { return row.dataset.type === key; }).length;
      });
      document.getElementById('commentsTotal').textContent = rows.length;
    }
    document.getElementById('commentsFilterForm').addEventListener('submit', function (event) { event.preventDefault(); page = 1; render(); });
    search.addEventListener('input', function () { page = 1; render(); });
    status.addEventListener('change', function () { page = 1; render(); });
    document.getElementById('commentsReset').addEventListener('click', function () {
      search.value = ''; status.value = 'all'; type = 'all'; page = 1;
      document.querySelectorAll('[data-type-filter]').forEach(function (tab) { const active = tab.dataset.typeFilter === 'all'; tab.classList.toggle('is-active', active); tab.setAttribute('aria-selected', String(active)); }); render();
    });
    document.querySelectorAll('[data-type-filter]').forEach(function (tab) {
      tab.addEventListener('click', function () { type = tab.dataset.typeFilter; page = 1;
        document.querySelectorAll('[data-type-filter]').forEach(function (other) { const active = other === tab; other.classList.toggle('is-active', active); other.setAttribute('aria-selected', String(active)); }); render();
      });
    });
    body.addEventListener('click', function (event) {
      const button = event.target.closest('[data-action]'); if (!button) return;
      const row = button.closest('[data-comment]'); const action = button.dataset.action;
      if (action === 'delete') {
        row.remove(); rows.splice(rows.indexOf(row), 1);
        feedback.textContent = 'Đã xóa bình luận ' + row.dataset.id + ' khỏi danh sách mẫu.';
      } else {
        const next = action === 'approve' ? 'visible' : 'hidden'; row.dataset.status = next;
        const badge = row.querySelector('.comments-status'); badge.className = 'comments-status comments-status--' + next;
        badge.textContent = next === 'visible' ? 'Hiển thị' : 'Đã ẩn';
        feedback.textContent = next === 'visible' ? 'Bình luận ' + row.dataset.id + ' đã được duyệt và hiển thị.' : 'Bình luận ' + row.dataset.id + ' đã được ẩn.';
      }
      feedback.hidden = false; updateCounts(); render();
    });
    updateCounts(); render();
  }
  function initCommentForm(form) {
    const message = form.querySelector('.comment-form-message'); const text = form.querySelector('textarea[name="content"]');
    form.addEventListener('submit', function (event) {
      event.preventDefault(); message.textContent = ''; message.classList.remove('is-success');
      const nameField = form.querySelector('input[name="name"]'); const name = nameField.value.trim(); const content = text.value.trim();
      const rating = form.querySelector('input[name="rating"]:checked');
      if (name.length < 2) { message.textContent = 'Vui lòng nhập tên có ít nhất 2 ký tự.'; nameField.focus(); return; }
      if (content.length < 10 || content.length > 500) { message.textContent = 'Bình luận cần từ 10 đến 500 ký tự.'; text.focus(); return; }
      if (form.dataset.kind === 'product' && !rating) { message.textContent = 'Vui lòng chọn số sao đánh giá.'; form.querySelector('.comment-rating label').focus(); return; }
      if (form.dataset.authenticated !== 'true') { message.textContent = 'Bạn cần đăng nhập để gửi bình luận hoặc đánh giá.'; return; }
      const item = document.createElement('li'); item.className = 'comment-card';
      const meta = document.createElement('div'); meta.className = 'comment-meta';
      const avatar = document.createElement('span'); avatar.className = 'comment-avatar'; avatar.setAttribute('aria-hidden', 'true'); avatar.textContent = name.slice(0, 1).toLocaleUpperCase('vi');
      const author = document.createElement('span'); author.className = 'comment-author'; author.textContent = name;
      const date = document.createElement('span'); date.className = 'comment-date'; date.textContent = 'Vừa xong'; meta.append(avatar, author, date);
      if (rating) { const stars = document.createElement('span'); stars.className = 'comment-stars'; stars.setAttribute('aria-label', rating.value + ' trên 5 sao'); stars.textContent = '★'.repeat(Number(rating.value)) + '☆'.repeat(5 - Number(rating.value)); meta.append(stars); }
      const paragraph = document.createElement('p'); paragraph.className = 'comment-body'; paragraph.textContent = content; item.append(meta, paragraph);
      form.closest('.comments-inner').querySelector('.comment-list').prepend(item); form.reset();
      message.textContent = 'Cảm ơn bạn! Bình luận đã được gửi và đang chờ quản trị viên duyệt.'; message.classList.add('is-success');
    });
  }
})();
