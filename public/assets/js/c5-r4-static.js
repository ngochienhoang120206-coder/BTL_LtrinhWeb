(function () {
  'use strict';
  document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('staticNewsFilter');
    const grid = document.getElementById('staticNewsGrid');
    const pagination = document.getElementById('staticNewsPagination');
    const result = document.getElementById('staticNewsResult');
    if (!form || !grid || !pagination) return;
    const cards = Array.from(grid.querySelectorAll('[data-news-card]'));
    const pageSize = 3;
    let filtered = cards.slice();
    let currentPage = 1;
    function render() {
      const pages = Math.max(1, Math.ceil(filtered.length / pageSize));
      currentPage = Math.min(currentPage, pages);
      cards.forEach(function (card) { card.hidden = true; });
      filtered.slice((currentPage - 1) * pageSize, currentPage * pageSize).forEach(function (card) { card.hidden = false; });
      pagination.innerHTML = '';
      for (let page = 1; page <= pages; page += 1) {
        const button = document.createElement('button');
        button.type = 'button'; button.textContent = String(page); button.setAttribute('data-news-page', String(page));
        if (page === currentPage) { button.className = 'is-active'; button.setAttribute('aria-current', 'page'); }
        button.addEventListener('click', function () { currentPage = page; render(); });
        pagination.appendChild(button);
      }
      if (result) result.textContent = filtered.length ? 'Tìm thấy ' + filtered.length + ' bài viết.' : 'Không tìm thấy bài viết phù hợp.';
    }
    form.addEventListener('submit', function (event) {
      event.preventDefault();
      const keyword = (form.elements.q.value || '').trim().toLocaleLowerCase('vi');
      const category = form.elements.category.value;
      filtered = cards.filter(function (card) {
        const text = (card.getAttribute('data-search') || card.textContent).toLocaleLowerCase('vi');
        return (!keyword || text.includes(keyword)) && (!category || card.getAttribute('data-category') === category);
      });
      currentPage = 1; render();
    });
    form.addEventListener('reset', function () {
      window.setTimeout(function () { filtered = cards.slice(); currentPage = 1; render(); }, 0);
    });
    render();
  });
})();
