// comments.js — Quản lý Bình luận bài viết, Đánh giá sao sản phẩm & Admin Kiểm duyệt (GĐ1)
(function () {
  'use strict';

  const DEFAULT_MEMBER_AVATAR = '../../public/assets/images/avatars/avatar-member-01.jpg';
  const STAR_LABELS = {
    1: '1/5 sao — Chưa hài lòng',
    2: '2/5 sao — Cần cải thiện',
    3: '3/5 sao — Khá ổn',
    4: '4/5 sao — Hài lòng',
    5: '5/5 sao — Rất tuyệt vời'
  };

  function starsText(rating) {
    const score = Math.max(1, Math.min(5, Number(rating) || 5));
    return '★'.repeat(score) + '☆'.repeat(5 - score);
  }

  function normalizeText(value) {
    return String(value || '').toLocaleLowerCase('vi').normalize('NFD').replace(/[\u0300-\u036f]/g, '');
  }

  /* --- 1. Chuyển nhanh chế độ Thành viên / Khách vãng lai ở GĐ1 --- */
  function initAuthRoleSwitch(section, guestPrompt, form) {
    if (!section || !guestPrompt || !form) return;
    section.querySelectorAll('[data-set-auth]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const mode = btn.getAttribute('data-set-auth');
        section.querySelectorAll('[data-set-auth]').forEach(function (item) {
          item.classList.toggle('is-active', item === btn);
        });
        const isGuest = mode === 'guest';
        guestPrompt.hidden = !isGuest;
        form.hidden = isGuest;
      });
    });
  }

  /* --- 2. Bình luận bài viết (frontend-static/client/news-detail.html) --- */
  function initArticleComments() {
    const section = document.getElementById('articleCommentsSection');
    const form = document.getElementById('articleCommentForm');
    const list = document.getElementById('articleCommentList');
    const countEl = document.getElementById('articleCommentCount');
    const statusBox = document.getElementById('articleCommentStatus');
    const guestPrompt = document.getElementById('articleGuestPrompt');

    if (!section || !form || !list) return;
    initAuthRoleSwitch(section, guestPrompt, form);

    form.addEventListener('submit', function (event) {
      if (event.defaultPrevented) {
        if (statusBox) statusBox.hidden = true;
        return;
      }
      event.preventDefault();
      const textarea = document.getElementById('articleCommentInput');
      const content = textarea ? textarea.value.trim() : '';
      if (!content) return;

      const li = document.createElement('li');
      li.className = 'feedback-item';

      const img = document.createElement('img');
      img.className = 'feedback-item__avatar';
      img.src = DEFAULT_MEMBER_AVATAR;
      img.alt = 'Ảnh đại diện Nguyễn Minh Anh';
      img.width = 44;
      img.height = 44;

      const body = document.createElement('div');
      body.className = 'feedback-item__body';

      const meta = document.createElement('div');
      meta.className = 'feedback-item__meta';
      const author = document.createElement('strong');
      author.className = 'feedback-item__author';
      author.textContent = 'Nguyễn Minh Anh';
      const date = document.createElement('time');
      date.className = 'feedback-item__date';
      date.textContent = new Date().toLocaleDateString('vi-VN');
      meta.append(author, date);

      const text = document.createElement('p');
      text.className = 'feedback-item__text';
      text.textContent = content;

      body.append(meta, text);
      li.append(img, body);
      list.prepend(li);

      if (countEl) {
        countEl.textContent = String(list.querySelectorAll('.feedback-item').length);
      }
      if (statusBox) {
        statusBox.textContent = 'Bình luận đã được gửi và đang chờ duyệt.';
        statusBox.hidden = false;
      }
      form.reset();
    });
  }

  /* --- 3. Đánh giá sao sản phẩm (frontend-static/client/product-detail.html) --- */
  function initProductReviews() {
    const section = document.getElementById('productReviewsSection');
    const form = document.getElementById('productReviewForm');
    const list = document.getElementById('productReviewList');
    const countEl = document.getElementById('productReviewCount');
    const avgEl = document.getElementById('productReviewAverage');
    const statusBox = document.getElementById('productReviewStatus');
    const guestPrompt = document.getElementById('productReviewGuestPrompt');
    const ratingInput = document.getElementById('reviewRatingValue');
    const starHint = document.getElementById('reviewStarHint');

    if (!section || !form || !list) return;
    initAuthRoleSwitch(section, guestPrompt, form);

    function setSelectedStars(score) {
      const value = Math.max(1, Math.min(5, Number(score) || 5));
      if (ratingInput) ratingInput.value = String(value);
      section.querySelectorAll('[data-star-value]').forEach(function (btn) {
        const starVal = Number(btn.getAttribute('data-star-value'));
        btn.classList.toggle('is-selected', starVal <= value);
        btn.setAttribute('aria-pressed', String(starVal === value));
      });
      if (starHint) starHint.textContent = STAR_LABELS[value] || '';
    }

    section.querySelectorAll('[data-star-value]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        setSelectedStars(btn.getAttribute('data-star-value'));
      });
    });

    setSelectedStars(5);

    form.addEventListener('submit', function (event) {
      if (event.defaultPrevented) {
        if (statusBox) statusBox.hidden = true;
        return;
      }
      event.preventDefault();
      const score = Number(ratingInput ? ratingInput.value : 5) || 5;
      const textarea = document.getElementById('productReviewInput');
      const content = textarea ? textarea.value.trim() : '';
      if (!content) return;

      const li = document.createElement('li');
      li.className = 'feedback-item';
      li.dataset.rating = String(score);

      const img = document.createElement('img');
      img.className = 'feedback-item__avatar';
      img.src = DEFAULT_MEMBER_AVATAR;
      img.alt = 'Ảnh đại diện Nguyễn Minh Anh';
      img.width = 44;
      img.height = 44;

      const body = document.createElement('div');
      body.className = 'feedback-item__body';

      const meta = document.createElement('div');
      meta.className = 'feedback-item__meta';
      const author = document.createElement('strong');
      author.className = 'feedback-item__author';
      author.textContent = 'Nguyễn Minh Anh';
      const stars = document.createElement('span');
      stars.className = 'feedback-item__stars';
      stars.setAttribute('role', 'img');
      stars.setAttribute('aria-label', score + ' trên 5 sao');
      stars.textContent = starsText(score);
      const date = document.createElement('time');
      date.className = 'feedback-item__date';
      date.textContent = new Date().toLocaleDateString('vi-VN');
      meta.append(author, stars, date);

      const text = document.createElement('p');
      text.className = 'feedback-item__text';
      text.textContent = content;

      body.append(meta, text);
      li.append(img, body);
      list.prepend(li);

      const items = Array.from(list.querySelectorAll('.feedback-item'));
      const totalScore = items.reduce(function (sum, item) {
        return sum + (Number(item.dataset.rating) || 5);
      }, 0);
      if (countEl) countEl.textContent = String(items.length);
      if (avgEl) avgEl.textContent = (totalScore / items.length).toFixed(1);

      if (statusBox) {
        statusBox.textContent = 'Đánh giá của bạn đã được gửi và đang chờ hiển thị.';
        statusBox.hidden = false;
      }
      form.reset();
      setSelectedStars(5);
    });
  }

  /* --- 4. Admin Kiểm duyệt Bình luận & Đánh giá (admin/comments.html) --- */
  function initAdminModeration() {
    const tableBody = document.getElementById('adminCommentsBody');
    if (!tableBody) return;

    const PAGE_SIZE = 4;
    const records = [
      {
        id: 'DG01',
        type: 'review',
        author: 'Nguyễn Minh Anh',
        avatar: '../../public/assets/images/avatars/avatar-member-01.jpg',
        target: 'Chicken Balance Salad',
        rating: 5,
        content: 'Rau xà lách rất tươi và giòn, phần ức gà áp chảo mềm, không bị khô. Kết hợp với Sauce mè rang ăn rất vừa miệng.',
        date: '20/11/2026',
        status: 'pending'
      },
      {
        id: 'DG02',
        type: 'review',
        author: 'Trần Minh',
        avatar: '../../public/assets/images/avatars/avatar-member-02.jpg',
        target: 'Garden Fresh Salad',
        rating: 4,
        content: 'Khẩu phần đầy đặn, đóng gói hộp giấy sạch sẽ, giao hàng đúng giờ. Mình thích nhất là có ghi rõ lượng Calo.',
        date: '22/11/2026',
        status: 'approved'
      },
      {
        id: 'DG03',
        type: 'review',
        author: 'Lê Anh',
        avatar: '../../public/assets/images/avatars/avatar-default.png',
        target: 'Green Detox Juice',
        rating: 5,
        content: 'Đặt lần thứ hai rồi vẫn rất ưng ý, vị táo và dưa leo thanh nhẹ tự nhiên, không bị gắt đường.',
        date: '24/11/2026',
        status: 'approved'
      },
      {
        id: 'DG04',
        type: 'review',
        author: 'Phạm Quốc Bảo',
        avatar: '../../public/assets/images/avatars/avatar-default.png',
        target: 'Berry Smoothie',
        rating: 3,
        content: 'Sinh tố ngon nhưng giao giờ cao điểm hơi chậm khoảng 10 phút.',
        date: '26/11/2026',
        status: 'hidden'
      },
      {
        id: 'BL01',
        type: 'article',
        author: 'Nguyễn Minh Anh',
        avatar: '../../public/assets/images/avatars/avatar-member-01.jpg',
        target: '5 gợi ý để làm mới bữa ăn với Salad',
        rating: null,
        content: 'Món Salad có nhiều lựa chọn thú vị, đặc biệt là phần gợi ý đổi nền rau theo mùa.',
        date: '21/11/2026',
        status: 'pending'
      },
      {
        id: 'BL02',
        type: 'article',
        author: 'Trần Minh',
        avatar: '../../public/assets/images/avatars/avatar-member-02.jpg',
        target: 'Gợi ý lựa chọn Sauce cho Salad',
        rating: null,
        content: 'Tôi muốn tìm hiểu thêm về thành phần dị ứng của các loại Sauce mè rang và Caesar.',
        date: '23/11/2026',
        status: 'approved'
      },
      {
        id: 'BL03',
        type: 'article',
        author: 'Lê Anh',
        avatar: '../../public/assets/images/avatars/avatar-default.png',
        target: 'Cold-Pressed Juice khác gì các loại nước ép khác?',
        rating: null,
        content: 'Bài viết hữu ích, cảm ơn Verde Sana đã giải thích rõ sự khác biệt giữa ép lạnh và ép ly tâm.',
        date: '25/11/2026',
        status: 'approved'
      },
      {
        id: 'BL04',
        type: 'article',
        author: 'Võ Thành Đạt',
        avatar: '../../public/assets/images/avatars/avatar-default.png',
        target: 'Khám phá thực đơn Verde Sana',
        rating: null,
        content: 'Bình luận quảng cáo đường dẫn không liên quan đã bị quản trị viên ẩn.',
        date: '27/11/2026',
        status: 'hidden'
      }
    ];

    let activeType = 'all';
    let query = '';
    let filterStatus = '';
    let currentPage = 1;

    const notice = document.getElementById('adminCmtNotice');
    const pageInfo = document.getElementById('adminCmtPageInfo');
    const paginationNav = document.getElementById('adminCmtPagination');

    function showNotice(msg) {
      if (!notice) return;
      notice.textContent = msg;
      notice.hidden = false;
    }

    function updateCounts() {
      const total = records.length;
      const articleTotal = records.filter(function (r) { return r.type === 'article'; }).length;
      const reviewTotal = records.filter(function (r) { return r.type === 'review'; }).length;
      const elAll = document.getElementById('countTabAll');
      const elArticle = document.getElementById('countTabArticle');
      const elReview = document.getElementById('countTabReview');
      if (elAll) elAll.textContent = String(total);
      if (elArticle) elArticle.textContent = String(articleTotal);
      if (elReview) elReview.textContent = String(reviewTotal);
    }

    function statusMeta(status) {
      if (status === 'approved') return { label: 'Hiển thị', cls: 'admin-badge--success' };
      if (status === 'hidden') return { label: 'Đã ẩn', cls: 'admin-badge--danger' };
      return { label: 'Chờ duyệt', cls: 'admin-badge--warning' };
    }

    function render() {
      const kw = normalizeText(query);
      const filtered = records.filter(function (item) {
        const matchType = activeType === 'all' || item.type === activeType;
        const matchSt = !filterStatus || item.status === filterStatus;
        const haystack = normalizeText(item.author + ' ' + item.target + ' ' + item.content);
        const matchKw = !kw || haystack.indexOf(kw) !== -1;
        return matchType && matchSt && matchKw;
      });

      const totalPages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
      currentPage = Math.min(currentPage, totalPages);
      const start = (currentPage - 1) * PAGE_SIZE;
      const visible = filtered.slice(start, start + PAGE_SIZE);
      tableBody.innerHTML = '';

      visible.forEach(function (item) {
        const tr = document.createElement('tr');

        const tdUser = document.createElement('td');
        const userWrap = document.createElement('div');
        userWrap.className = 'admin-cmt-user';
        const img = document.createElement('img');
        img.src = item.avatar;
        img.alt = item.author;
        img.width = 36;
        img.height = 36;
        const userMeta = document.createElement('div');
        const nameEl = document.createElement('span');
        nameEl.className = 'admin-cmt-user__name';
        nameEl.textContent = item.author;
        const dateEl = document.createElement('span');
        dateEl.className = 'admin-cmt-user__date';
        dateEl.textContent = item.date + ' · ' + (item.type === 'review' ? 'Đánh giá SP' : 'Bình luận BV');
        userMeta.append(nameEl, dateEl);
        userWrap.append(img, userMeta);
        tdUser.appendChild(userWrap);

        const tdTarget = document.createElement('td');
        const targetEl = document.createElement('span');
        targetEl.className = 'admin-cmt-target';
        targetEl.textContent = item.target;
        tdTarget.appendChild(targetEl);
        if (item.rating) {
          const starsEl = document.createElement('span');
          starsEl.className = 'admin-cmt-stars';
          starsEl.textContent = starsText(item.rating) + ' (' + item.rating + '/5)';
          tdTarget.appendChild(starsEl);
        }

        const tdContent = document.createElement('td');
        tdContent.className = 'admin-cmt-content';
        tdContent.textContent = item.content;

        const tdStatus = document.createElement('td');
        const meta = statusMeta(item.status);
        const badge = document.createElement('span');
        badge.className = 'admin-badge ' + meta.cls;
        badge.textContent = meta.label;
        tdStatus.appendChild(badge);

        const tdActions = document.createElement('td');
        const actions = document.createElement('div');
        actions.className = 'admin-actions';

        const approveBtn = document.createElement('button');
        approveBtn.type = 'button';
        approveBtn.className = 'admin-btn admin-btn--success admin-btn--sm';
        approveBtn.textContent = 'Duyệt';
        approveBtn.disabled = item.status === 'approved';
        approveBtn.addEventListener('click', function () {
          item.status = 'approved';
          showNotice('Bình luận/đánh giá ' + item.id + ' đã được duyệt hiển thị.');
          render();
        });

        const hideBtn = document.createElement('button');
        hideBtn.type = 'button';
        hideBtn.className = 'admin-btn admin-btn--warning admin-btn--sm';
        hideBtn.textContent = 'Ẩn';
        hideBtn.disabled = item.status === 'hidden';
        hideBtn.addEventListener('click', function () {
          item.status = 'hidden';
          showNotice('Bình luận/đánh giá ' + item.id + ' đã được ẩn.');
          render();
        });

        const deleteBtn = document.createElement('button');
        deleteBtn.type = 'button';
        deleteBtn.className = 'admin-btn admin-btn--danger admin-btn--sm';
        deleteBtn.textContent = 'Xóa';
        deleteBtn.setAttribute('data-confirm', 'Bạn có chắc chắn muốn xóa mục ' + item.id + ' của ' + item.author + '?');
        deleteBtn.addEventListener('click', function (event) {
          if (event.defaultPrevented) return;
          const idx = records.findIndex(function (r) { return r.id === item.id; });
          if (idx !== -1) records.splice(idx, 1);
          updateCounts();
          showNotice('Đã xóa bình luận/đánh giá ' + item.id + '.');
          render();
        });

        actions.append(approveBtn, hideBtn, deleteBtn);
        tdActions.appendChild(actions);

        tr.append(tdUser, tdTarget, tdContent, tdStatus, tdActions);
        tableBody.appendChild(tr);
      });

      if (visible.length === 0) {
        const tr = document.createElement('tr');
        const td = document.createElement('td');
        td.colSpan = 5;
        td.className = 'admin-cmt-empty';
        td.textContent = 'Không tìm thấy bình luận hoặc đánh giá phù hợp.';
        tr.appendChild(td);
        tableBody.appendChild(tr);
      }

      if (pageInfo) {
        pageInfo.textContent = filtered.length
          ? 'Hiển thị ' + (start + 1) + '–' + Math.min(start + PAGE_SIZE, filtered.length) + ' trên ' + filtered.length + ' mục'
          : 'Không có dữ liệu';
      }

      renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
      if (!paginationNav) return;
      paginationNav.innerHTML = '';
      const ul = document.createElement('ul');
      ul.className = 'admin-pagination';

      function addLink(label, page, disabled, active) {
        const li = document.createElement('li');
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'admin-pagination__link' + (active ? ' is-active' : '') + (disabled ? ' is-disabled' : '');
        btn.textContent = label;
        btn.disabled = disabled;
        btn.addEventListener('click', function () {
          currentPage = page;
          render();
        });
        li.appendChild(btn);
        ul.appendChild(li);
      }

      addLink('« Trước', currentPage - 1, currentPage <= 1, false);
      for (let p = 1; p <= totalPages; p += 1) {
        addLink(String(p), p, false, p === currentPage);
      }
      addLink('Sau »', currentPage + 1, currentPage >= totalPages, false);
      paginationNav.appendChild(ul);
    }

    document.querySelectorAll('[data-cmt-tab]').forEach(function (tab) {
      tab.addEventListener('click', function () {
        activeType = tab.getAttribute('data-cmt-tab') || 'all';
        document.querySelectorAll('[data-cmt-tab]').forEach(function (btn) {
          const isActive = btn === tab;
          btn.classList.toggle('is-active', isActive);
          btn.setAttribute('aria-selected', String(isActive));
        });
        currentPage = 1;
        render();
      });
    });

    const filterForm = document.getElementById('adminCmtFilterForm');
    const searchInput = document.getElementById('adminCmtSearch');
    const statusSelect = document.getElementById('adminCmtStatusFilter');
    const resetBtn = document.getElementById('adminCmtResetBtn');

    if (filterForm) {
      filterForm.addEventListener('submit', function (event) {
        event.preventDefault();
        query = searchInput.value.trim();
        filterStatus = statusSelect.value;
        currentPage = 1;
        render();
      });
    }

    if (searchInput) {
      searchInput.addEventListener('input', function () {
        query = searchInput.value.trim();
        currentPage = 1;
        render();
      });
    }

    if (statusSelect) {
      statusSelect.addEventListener('change', function () {
        filterStatus = statusSelect.value;
        currentPage = 1;
        render();
      });
    }

    if (resetBtn) {
      resetBtn.addEventListener('click', function () {
        if (searchInput) searchInput.value = '';
        if (statusSelect) statusSelect.value = '';
        query = '';
        filterStatus = '';
        currentPage = 1;
        render();
      });
    }

    updateCounts();
    render();
  }

  document.addEventListener('DOMContentLoaded', function () {
    initArticleComments();
    initProductReviews();
    initAdminModeration();
  });
})();