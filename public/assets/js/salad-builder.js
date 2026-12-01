// salad-builder.js — Thực đơn 12 sản phẩm, Tự trộn Salad & Bảng giá, Chi tiết SP & Admin Sản phẩm (GĐ1)
(function () {
  'use strict';

  const PRODUCT_KEY = 'verdeSana.products.v1';
  const INGREDIENT_KEY = 'verdeSana.saladIngredients.v1';
  const DEFAULT_IMAGE = '../../public/assets/images/products/salad-garden-fresh.jpg';
  const PAGE_SIZE = 6;
  const ADMIN_PAGE_SIZE = 8;
  const MONEY = new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND', maximumFractionDigits: 0 });
  const CATEGORY_LABELS = {
    salad: 'Salad',
    juice: 'Cold-Pressed Juice',
    smoothie: 'Smoothie',
    detox: 'Detox'
  };
  const INGREDIENT_GROUPS = {
    base: 'Base',
    protein: 'Protein',
    topping: 'Topping',
    sauce: 'Sauce'
  };
  const DEFAULT_PRODUCTS = [
    { id: 'salad-garden-fresh', name: 'Garden Fresh Salad', category: 'salad', price: 89000, kcal: 240, protein: 9, carbs: 26, fat: 11, description: 'Món Salad với nhiều thành phần rau củ và topping, kết hợp Sauce mè rang.', ingredients: ['Xà lách', 'Cà chua bi', 'Dưa leo', 'Bắp ngọt', 'Hạt dinh dưỡng'], image: '../../public/assets/images/products/salad-garden-fresh.jpg', goals: ['light'], seo: ['salad tươi', 'rau xanh'], status: 'active' },
    { id: 'salad-chickpea-veggie', name: 'Chickpea Veggie Salad', category: 'salad', price: 95000, kcal: 310, protein: 14, carbs: 42, fat: 9, description: 'Món Salad kết hợp rau củ với đậu gà và các topping.', ingredients: ['Rau xanh', 'Đậu gà', 'Cà chua', 'Dưa leo', 'Bắp ngọt'], image: '../../public/assets/images/products/salad-chickpea-veggie.jpg', goals: ['protein', 'energy'], seo: ['salad đậu gà', 'rau củ'], status: 'active' },
    { id: 'salad-chicken-balance', name: 'Chicken Balance Salad', category: 'salad', price: 109000, kcal: 420, protein: 32, carbs: 35, fat: 14, description: 'Salad kết hợp rau xanh, ức gà và các topping, có thể lựa chọn Sauce theo sở thích.', longDescription: 'Chicken Balance Salad kết hợp xà lách tươi, ức gà, cà chua bi và bắp ngọt. Các thành phần được chuẩn bị riêng và kết hợp thành một món ăn tiện lợi. Bạn có thể lựa chọn Sauce phù hợp với khẩu vị.', ingredients: ['Xà lách', 'Ức gà', 'Cà chua bi', 'Bắp ngọt'], sauceOptions: ['Sauce mè rang', 'Sauce Balsamic', 'Sauce Caesar', 'Sauce chanh'], image: '../../public/assets/images/products/salad-chicken-balance.jpg', goals: ['protein', 'light'], seo: ['salad ức gà', 'giàu protein'], status: 'active' },
    { id: 'salad-mediterranean', name: 'Mediterranean Salad', category: 'salad', price: 99000, kcal: 340, protein: 12, carbs: 28, fat: 19, description: 'Salad lấy cảm hứng từ các nguyên liệu thường gặp trong phong cách Địa Trung Hải.', ingredients: ['Rau xanh', 'Cà chua', 'Dưa leo', 'Olive', 'Phô mai feta'], image: '../../public/assets/images/products/salad-mediterranean.jpg', goals: ['light', 'energy'], seo: ['salad địa trung hải', 'olive'], status: 'active' },
    { id: 'juice-green-detox', name: 'Green Detox Juice', category: 'juice', price: 49000, kcal: 110, protein: 2, carbs: 24, fat: 0.5, description: 'Thức uống phối hợp táo, dưa leo và rau xanh, có hương vị thanh nhẹ.', ingredients: ['Táo', 'Dưa leo', 'Rau xanh'], variants: [{ label: '300 ml', price: 49000 }, { label: '500 ml', price: 69000 }], image: '../../public/assets/images/products/juice-green-detox.jpg', goals: ['detox', 'light'], seo: ['nước ép táo', 'detox xanh'], status: 'active' },
    { id: 'juice-orange-glow', name: 'Orange Glow Juice', category: 'juice', price: 45000, kcal: 125, protein: 2, carbs: 29, fat: 0.4, description: 'Thức uống có hương vị cam và cà rốt.', ingredients: ['Cam', 'Cà rốt'], variants: [{ label: '300 ml', price: 45000 }, { label: '500 ml', price: 65000 }], image: '../../public/assets/images/products/juice-orange-glow.jpg', goals: ['energy', 'light'], seo: ['nước ép cam', 'cà rốt'], status: 'active' },
    { id: 'juice-pineapple-mint', name: 'Pineapple Mint Juice', category: 'juice', price: 49000, kcal: 130, protein: 1.5, carbs: 31, fat: 0.3, description: 'Sự kết hợp giữa vị trái cây và hương bạc hà.', ingredients: ['Dứa', 'Bạc hà'], variants: [{ label: '300 ml', price: 49000 }, { label: '500 ml', price: 69000 }], image: '../../public/assets/images/products/juice-pineapple-mint.jpg', goals: ['energy'], seo: ['nước ép dứa', 'bạc hà'], status: 'active' },
    { id: 'smoothie-berry', name: 'Berry Smoothie', category: 'smoothie', price: 59000, kcal: 210, protein: 6, carbs: 39, fat: 3.5, description: 'Smoothie kết hợp các loại trái cây có hương vị berry.', ingredients: ['Dâu', 'Việt quất', 'Chuối'], serving: '350 ml', image: '../../public/assets/images/products/smoothie-berry.jpg', goals: ['light', 'energy'], seo: ['smoothie berry', 'dâu', 'việt quất'], status: 'active' },
    { id: 'smoothie-mango', name: 'Mango Smoothie', category: 'smoothie', price: 55000, kcal: 225, protein: 5.5, carbs: 44, fat: 3, description: 'Smoothie với hương vị xoài nhiệt đới.', ingredients: ['Xoài', 'Chuối', 'Sữa chua tùy công thức'], serving: '350 ml', image: '../../public/assets/images/products/smoothie-mango.jpg', goals: ['energy'], seo: ['smoothie xoài', 'chuối'], status: 'active' },
    { id: 'smoothie-banana-oat', name: 'Banana Oat Smoothie', category: 'smoothie', price: 55000, kcal: 270, protein: 9, carbs: 48, fat: 4.5, description: 'Smoothie kết hợp chuối và yến mạch.', ingredients: ['Chuối', 'Yến mạch', 'Sữa tùy công thức'], serving: '350 ml', image: '../../public/assets/images/products/smoothie-banana-oat.jpg', goals: ['energy', 'protein'], seo: ['smoothie chuối', 'yến mạch'], status: 'active' },
    { id: 'detox-pure-green', name: 'Pure Green Detox', category: 'detox', price: 65000, kcal: 95, protein: 2, carbs: 21, fat: 0.4, description: 'Thức uống phối hợp các nguyên liệu xanh.', ingredients: ['Táo', 'Dưa leo', 'Cần tây'], variants: [{ label: '300 ml', price: 65000 }, { label: '500 ml', price: 85000 }], image: '../../public/assets/images/products/detox-pure-green.jpg', goals: ['detox', 'light'], seo: ['pure green detox', 'táo', 'dưa leo', 'cần tây'], status: 'active' },
    { id: 'detox-daily-combo', name: 'Daily Detox Combo', category: 'detox', price: 199000, kcal: 420, protein: 8, carbs: 92, fat: 2, description: 'Combo gồm các lựa chọn thức uống được sắp xếp theo thực đơn cửa hàng.', image: '../../public/assets/images/products/detox-combo-1-ngay.jpg', goals: ['detox'], seo: ['daily detox combo', 'combo detox'], status: 'active' }
  ];
  const DEFAULT_INGREDIENTS = [
    { id: 'base-romaine', name: 'Xà lách Romaine', group: 'base', amount: 100, unit: 'g', price: 15000, kcal: 15 },
    { id: 'base-spinach', name: 'Spinach (rau chân vịt)', group: 'base', amount: 100, unit: 'g', price: 18000, kcal: 20 },
    { id: 'base-mix', name: 'Mix rau xanh', group: 'base', amount: 100, unit: 'g', price: 20000, kcal: 25 },
    { id: 'protein-chicken', name: 'Ức gà áp chảo', group: 'protein', amount: 80, unit: 'g', price: 30000, kcal: 165 },
    { id: 'protein-egg', name: 'Trứng luộc', group: 'protein', amount: 1, unit: 'quả (60g)', price: 15000, kcal: 78 },
    { id: 'protein-chickpea', name: 'Đậu gà', group: 'protein', amount: 80, unit: 'g', price: 20000, kcal: 120 },
    { id: 'protein-tofu', name: 'Tofu', group: 'protein', amount: 80, unit: 'g', price: 18000, kcal: 90 },
    { id: 'topping-corn', name: 'Bắp ngọt', group: 'topping', amount: 40, unit: 'g', price: 10000, kcal: 45 },
    { id: 'topping-tomato', name: 'Cà chua bi', group: 'topping', amount: 50, unit: 'g', price: 12000, kcal: 20 },
    { id: 'topping-cucumber', name: 'Dưa leo', group: 'topping', amount: 50, unit: 'g', price: 10000, kcal: 15 },
    { id: 'topping-seeds', name: 'Hạt hỗn hợp', group: 'topping', amount: 20, unit: 'g', price: 15000, kcal: 60 },
    { id: 'topping-olive', name: 'Olive', group: 'topping', amount: 30, unit: 'g', price: 15000, kcal: 40 },
    { id: 'sauce-sesame', name: 'Sauce mè rang', group: 'sauce', amount: 30, unit: 'ml', price: 12000, kcal: 90 },
    { id: 'sauce-balsamic', name: 'Sauce Balsamic', group: 'sauce', amount: 30, unit: 'ml', price: 12000, kcal: 45 },
    { id: 'sauce-caesar', name: 'Sauce Caesar', group: 'sauce', amount: 30, unit: 'ml', price: 15000, kcal: 110 },
    { id: 'sauce-lemon', name: 'Sauce chanh', group: 'sauce', amount: 30, unit: 'ml', price: 10000, kcal: 35 }
  ];
  const DETOX_PLANS = [
    { id: 'detox-plan-1', days: 1, price: 199000, description: 'Bộ thức uống mẫu được sắp xếp theo thực đơn trong ngày.', image: '../../public/assets/images/products/detox-combo-1-ngay.jpg' },
    { id: 'detox-plan-3', days: 3, price: 549000, description: 'Combo thức uống mẫu cho ba ngày, gồm các lựa chọn đa dạng theo thực đơn.', image: '../../public/assets/images/products/detox-combo-3-ngay.jpg' },
    { id: 'detox-plan-7', days: 7, price: 1199000, description: 'Combo thức uống mẫu trong bảy ngày, với danh sách sản phẩm được giới thiệu chi tiết trước khi đặt.', image: '../../public/assets/images/products/detox-combo-7-ngay.jpg' }
  ];

  function readStoredList(key, defaults) {
    const stored = localStorage.getItem(key);
    if (stored === null) return defaults.map(function (item) { return Object.assign({}, item); });
    const parsed = JSON.parse(stored);
    if (!Array.isArray(parsed)) throw new TypeError('Dữ liệu Verde Sana không hợp lệ: ' + key);
    return parsed;
  }

  function getProducts() {
    return readStoredList(PRODUCT_KEY, DEFAULT_PRODUCTS);
  }

  function getIngredients() {
    return readStoredList(INGREDIENT_KEY, DEFAULT_INGREDIENTS);
  }

  function saveList(key, list) {
    localStorage.setItem(key, JSON.stringify(list));
  }

  function formatMoney(value) {
    return MONEY.format(Number(value) || 0);
  }

  function hasProductNutrition(product) {
    return product.kcal !== null && product.kcal !== undefined &&
      product.protein !== null && product.protein !== undefined;
  }

  function parseOptionalNumber(value) {
    return value.trim() === '' ? null : Number(value);
  }

  function makeElement(tag, className, text) {
    const element = document.createElement(tag);
    if (className) element.className = className;
    if (text !== undefined) element.textContent = text;
    return element;
  }

  function normalizedText(value) {
    return String(value || '').toLocaleLowerCase('vi').normalize('NFD').replace(/[\u0300-\u036f]/g, '');
  }

  function productImage(product) {
    return product.image || DEFAULT_IMAGE;
  }

  function categoryClass(category) {
    return 'product-category--' + (CATEGORY_LABELS[category] ? category : 'salad');
  }

  function makeProductCard(product, related) {
    const card = makeElement('article', 'product-card');
    const imageLink = makeElement('a', 'product-card__image-link');
    imageLink.href = 'product-detail.html?id=' + encodeURIComponent(product.id);
    const image = makeElement('img', 'product-card__image');
    image.src = productImage(product);
    image.alt = product.name;
    image.loading = 'lazy';
    image.width = 480;
    image.height = 360;
    imageLink.appendChild(image);
    card.appendChild(imageLink);

    const copy = makeElement('div', 'product-card__copy');
    const category = makeElement('span', 'product-category ' + categoryClass(product.category), CATEGORY_LABELS[product.category] || 'Salad');
    const name = makeElement('h3');
    const nameLink = makeElement('a', '', product.name);
    nameLink.href = imageLink.href;
    name.appendChild(nameLink);
    const description = makeElement('p', 'product-card__description', product.description || '');
    const nutritionText = hasProductNutrition(product)
      ? '⚡ ' + product.kcal + ' kcal · Protein ' + product.protein + ' g'
      : 'Thông tin dinh dưỡng đang được cập nhật.';
    const nutrition = makeElement('p', 'product-card__nutrition', nutritionText);
    copy.append(category, name, description, nutrition);

    const footer = makeElement('div', 'product-card__footer');
    const price = makeElement('strong', 'product-card__price', formatMoney(product.price));
    const add = makeElement('button', 'product-card__add', 'Thêm nhanh');
    add.type = 'button';
    add.dataset.addToCart = product.id;
    add.setAttribute('aria-label', 'Thêm ' + product.name + ' vào giỏ hàng');
    footer.append(price, add);
    copy.appendChild(footer);

    const details = makeElement('a', 'product-card__details', related ? 'Xem sản phẩm' : 'Xem chi tiết');
    details.href = imageLink.href;
    copy.appendChild(details);
    card.appendChild(copy);
    return card;
  }

  function renderPagination(nav, currentPage, pageCount, onChange, admin) {
    if (!nav) return;
    nav.replaceChildren();
    const list = makeElement('ul', admin ? 'admin-pagination' : 'products-page-list');

    function addPage(label, page, disabled, current) {
      const item = makeElement('li');
      const button = makeElement('button', admin ? 'admin-pagination__link' : 'products-page-button', label);
      button.type = 'button';
      button.disabled = Boolean(disabled);
      if (current) {
        button.classList.add(admin ? 'is-active' : 'is-current');
        button.setAttribute('aria-current', 'page');
      }
      button.addEventListener('click', function () { onChange(page); });
      item.appendChild(button);
      list.appendChild(item);
    }

    addPage(admin ? '« Trước' : '‹', currentPage - 1, currentPage <= 1, false);
    for (let page = 1; page <= pageCount; page += 1) {
      addPage(String(page), page, false, page === currentPage);
    }
    addPage(admin ? 'Sau »' : '›', currentPage + 1, currentPage >= pageCount, false);
    nav.appendChild(list);
  }

  function notifyCart(button, message) {
    let status = document.getElementById('productsCartFeedback');
    if (!status) {
      status = makeElement('p', 'products-cart-feedback');
      status.id = 'productsCartFeedback';
      status.setAttribute('role', 'status');
      status.setAttribute('aria-live', 'polite');
      const anchor = document.querySelector('.product-grid, .builder-layout, .product-detail-layout');
      if (anchor) anchor.insertAdjacentElement('beforebegin', status);
    }
    status.textContent = message;
    if (button) button.focus({ preventScroll: true });
  }

  function initGlobalCartButtons() {
    document.addEventListener('click', function (event) {
      const button = event.target.closest('[data-add-to-cart]');
      if (!button) return;
      if (!window.VerdeSanaCart) {
        notifyCart(button, 'Không tải được cart.js để thêm sản phẩm vào giỏ.');
        return;
      }

      const product = getProducts().find(function (item) { return item.id === button.dataset.addToCart; });
      if (!product) {
        const plan = DETOX_PLANS.find(function (item) { return item.id === button.dataset.addToCart; });
        if (plan) {
          window.VerdeSanaCart.addItem({
            id: plan.id,
            name: 'Gói Detox ' + plan.days + ' ngày',
            price: plan.price,
            type: 'detox',
            image: plan.image,
            details: plan.description
          });
          notifyCart(button, 'Gói Detox ' + plan.days + ' ngày đã được thêm vào giỏ.');
        }
        return;
      }

      window.VerdeSanaCart.addItem({
        id: product.id,
        name: product.name,
        price: product.price,
        type: product.category,
        image: productImage(product),
        details: product.ingredients
          ? 'Thành phần: ' + product.ingredients.join(', ')
          : hasProductNutrition(product) ? product.kcal + ' kcal' : ''
      });
      notifyCart(button, product.name + ' đã được thêm vào giỏ.');
    });
  }

  function initCatalog() {
    const grid = document.getElementById('productGrid');
    if (!grid) return;
    const form = document.getElementById('catalogFilters');
    const search = document.getElementById('catalogSearch');
    const category = document.getElementById('catalogCategory');
    const price = document.getElementById('catalogPrice');
    const goal = document.getElementById('catalogGoal');
    const count = document.getElementById('catalogResultCount');
    const pagination = document.getElementById('catalogPagination');
    let page = 1;

    function render() {
      const query = normalizedText(search.value.trim());
      const filtered = getProducts().filter(function (product) {
        if (product.status === 'hidden') return false;
        const text = normalizedText([product.name, product.description, (product.ingredients || []).join(' '), (product.seo || []).join(' ')].join(' '));
        if (query && !text.includes(query)) return false;
        if (category.value && product.category !== category.value) return false;
        if (goal.value && !(product.goals || []).includes(goal.value)) return false;
        const amount = Number(product.price) || 0;
        if (price.value === 'under-80000' && amount >= 80000) return false;
        if (price.value === '80000-150000' && (amount < 80000 || amount > 150000)) return false;
        if (price.value === 'over-150000' && amount <= 150000) return false;
        return true;
      });
      const pageCount = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
      page = Math.min(page, pageCount);
      const start = (page - 1) * PAGE_SIZE;
      grid.replaceChildren();
      filtered.slice(start, start + PAGE_SIZE).forEach(function (product) {
        grid.appendChild(makeProductCard(product, false));
      });
      count.textContent = filtered.length
        ? 'Hiển thị ' + (start + 1) + '–' + Math.min(start + PAGE_SIZE, filtered.length) + ' trên ' + filtered.length + ' sản phẩm'
        : 'Không tìm thấy sản phẩm phù hợp.';
      renderPagination(pagination, page, pageCount, function (nextPage) {
        page = nextPage;
        render();
      }, false);
    }

    form.addEventListener('submit', function (event) { event.preventDefault(); page = 1; render(); });
    form.addEventListener('reset', function () { window.setTimeout(function () { page = 1; render(); }, 0); });
    search.addEventListener('input', function () { page = 1; render(); });
    category.addEventListener('change', function () { page = 1; render(); });
    price.addEventListener('change', function () { page = 1; render(); });
    goal.addEventListener('change', function () { page = 1; render(); });
    window.addEventListener('storage', function (event) {
      if (event.key === PRODUCT_KEY) render();
    });
    render();
  }

  function initDetoxPlans() {
    const body = document.getElementById('detoxPlanRows');
    if (!body) return;
    body.replaceChildren();
    DETOX_PLANS.forEach(function (plan) {
      const row = makeElement('tr');
      const heading = makeElement('th', '', plan.days + ' ngày');
      heading.scope = 'row';
      row.appendChild(heading);
      row.appendChild(makeElement('td', '', plan.description));
      row.appendChild(makeElement('td', 'detox-plan-price', formatMoney(plan.price)));
      const action = makeElement('td');
      const button = makeElement('button', 'products-filter-button detox-add-button', 'Thêm gói');
      button.type = 'button';
      button.dataset.addToCart = plan.id;
      button.setAttribute('aria-label', 'Thêm gói Detox ' + plan.days + ' ngày vào giỏ');
      action.appendChild(button);
      row.appendChild(action);
      body.appendChild(row);
    });
  }

  function initBuilder() {
    const form = document.getElementById('salad-builder-form');
    if (!form) return;
    const containers = {
      base: document.getElementById('baseOptions'),
      protein: document.getElementById('proteinOptions'),
      topping: document.getElementById('toppingOptions'),
      sauce: document.getElementById('sauceOptions')
    };
    const priceOutput = document.getElementById('builderPrice');
    const caloriesOutput = document.getElementById('builderCalories');
    const selectionOutput = document.getElementById('builderSelection');
    const feedback = document.getElementById('builderFeedback');
    const addButton = document.getElementById('addCustomSalad');

    function makeIngredientTable(group, entries) {
      const table = makeElement('table', 'ingredient-table');
      const head = makeElement('thead');
      const headerRow = makeElement('tr');
      ['Chọn ' + INGREDIENT_GROUPS[group], 'Định lượng', 'Giá mẫu', 'Calo mẫu'].forEach(function (label) {
        const th = makeElement('th', '', label);
        th.scope = 'col';
        headerRow.appendChild(th);
      });
      head.appendChild(headerRow);

      const body = makeElement('tbody');
      entries.forEach(function (ingredient) {
        const row = makeElement('tr');
        const choice = makeElement('td');
        const label = makeElement('label', 'ingredient-choice');
        const input = document.createElement('input');
        input.type = group === 'topping' ? 'checkbox' : 'radio';
        input.name = group === 'topping' ? 'salad-topping' : 'salad-' + group;
        input.value = ingredient.id;
        input.dataset.group = group;
        if (ingredient.none) input.checked = true;
        label.append(input, document.createTextNode(ingredient.name));
        choice.appendChild(label);
        row.appendChild(choice);
        row.appendChild(makeElement('td', '', ingredient.amount + ' ' + ingredient.unit));
        row.appendChild(makeElement('td', '', formatMoney(ingredient.price)));
        row.appendChild(makeElement('td', '', ingredient.kcal + ' kcal'));
        body.appendChild(row);
      });
      table.append(head, body);
      return table;
    }

    function renderOptions() {
      const ingredients = getIngredients();
      Object.keys(containers).forEach(function (group) {
        const rows = ingredients.filter(function (ingredient) { return ingredient.group === group; });
        if (group === 'protein') {
          rows.unshift({ id: 'no-protein', name: 'Không chọn Protein', group: 'protein', amount: 0, unit: 'g', price: 0, kcal: 0, none: true });
        }
        if (group === 'sauce') {
          rows.unshift({ id: 'no-sauce', name: 'Không dùng Sauce', group: 'sauce', amount: 0, unit: 'ml', price: 0, kcal: 0, none: true });
        }
        containers[group].replaceChildren(makeIngredientTable(group, rows));
      });
      updateSummary();
    }

    function selectedIngredients() {
      const ingredients = getIngredients();
      return Array.from(form.querySelectorAll('input:checked')).map(function (input) {
        if (input.value === 'no-protein') return { id: input.value, name: 'Không chọn Protein', price: 0, kcal: 0, group: 'protein', none: true };
        if (input.value === 'no-sauce') return { id: input.value, name: 'Không dùng Sauce', price: 0, kcal: 0, group: 'sauce', none: true };
        return ingredients.find(function (ingredient) { return ingredient.id === input.value; });
      }).filter(Boolean);
    }

    function updateSummary() {
      const selected = selectedIngredients();
      const totalPrice = selected.reduce(function (sum, item) { return sum + Number(item.price || 0); }, 0);
      const totalKcal = selected.reduce(function (sum, item) { return sum + Number(item.kcal || 0); }, 0);
      const base = selected.filter(function (item) { return item.group === 'base'; });
      const protein = selected.filter(function (item) { return item.group === 'protein' && !item.none; });
      const toppings = selected.filter(function (item) { return item.group === 'topping'; });
      const sauce = selected.filter(function (item) { return item.group === 'sauce'; });
      const lines = [
        base.length && 'Nền rau: ' + base.map(function (item) { return item.name; }).join(', '),
        protein.length && 'Protein: ' + protein.map(function (item) { return item.name; }).join(', '),
        toppings.length && 'Topping: ' + toppings.map(function (item) { return item.name; }).join(', '),
        sauce.length && 'Sauce: ' + sauce.map(function (item) { return item.name; }).join(', ')
      ].filter(Boolean);
      selectionOutput.replaceChildren();
      if (!lines.length) lines.push('Chưa chọn nguyên liệu');
      lines.forEach(function (line) { selectionOutput.appendChild(makeElement('li', '', line)); });
      priceOutput.textContent = formatMoney(totalPrice);
      caloriesOutput.textContent = totalKcal + ' kcal';
    }

    addButton.addEventListener('click', function () {
      const selected = selectedIngredients();
      const base = selected.find(function (item) { return item.group === 'base'; });
      if (!base) {
        feedback.textContent = 'Vui lòng chọn ít nhất một loại nền rau Base.';
        feedback.classList.add('is-error');
        const firstBase = form.querySelector('input[name="salad-base"]');
        if (firstBase) firstBase.focus();
        return;
      }
      if (!window.VerdeSanaCart) {
        feedback.textContent = 'Không tải được cart.js để thêm Salad vào giỏ.';
        feedback.classList.add('is-error');
        return;
      }
      const toppings = selected.filter(function (item) { return item.group === 'topping'; });
      const chosenProtein = selected.find(function (item) { return item.group === 'protein' && !item.none; });
      const chosenSauce = selected.find(function (item) { return item.group === 'sauce'; });
      const totalPrice = selected.reduce(function (sum, item) { return sum + Number(item.price || 0); }, 0);
      const totalKcal = selected.reduce(function (sum, item) { return sum + Number(item.kcal || 0); }, 0);
      const details = {
        base: base.name,
        protein: chosenProtein ? chosenProtein.name : 'Không chọn',
        toppings: toppings.length ? toppings.map(function (item) { return item.name; }).join(', ') : 'Không chọn',
        sauce: chosenSauce ? chosenSauce.name : 'Không dùng Sauce'
      };
      const idParts = selected.map(function (item) { return item.id; }).sort();
      window.VerdeSanaCart.addItem({
        id: 'custom-salad-' + idParts.join('-'),
        name: 'Salad tự trộn',
        price: totalPrice,
        type: 'custom-salad',
        details: details
      });
      feedback.classList.remove('is-error');
      feedback.textContent = 'Tô Salad đã được thêm vào giỏ — ' + formatMoney(totalPrice) + ', ' + totalKcal + ' kcal.';
      notifyCart(addButton, feedback.textContent);
    });

    form.addEventListener('change', updateSummary);
    renderOptions();
    window.addEventListener('storage', function (event) {
      if (event.key === INGREDIENT_KEY) renderOptions();
    });
    initDetoxPlans();
  }

  function initProductDetail() {
    const mainImage = document.getElementById('detailMainImage');
    if (!mainImage) return;
    const params = new URLSearchParams(window.location.search);
    const products = getProducts();
    const current = products.find(function (product) { return product.id === params.get('id'); }) ||
      products.find(function (product) { return product.id === 'juice-green-detox'; }) || products[0];
    if (!current) return;

    const category = document.getElementById('detailCategory');
    category.textContent = CATEGORY_LABELS[current.category] || 'Salad';
    category.className = 'product-category ' + categoryClass(current.category);
    document.getElementById('detailName').textContent = current.name;
    document.getElementById('detailDescription').textContent = current.description || '';
    document.getElementById('detailLongDescription').textContent = current.longDescription || '';
    document.getElementById('detailLongDescription').hidden = !current.longDescription;
    document.getElementById('detailPrice').textContent = formatMoney(current.price);

    [
      ['Kcal', current.kcal],
      ['Protein', current.protein],
      ['Carbs', current.carbs],
      ['Fat', current.fat]
    ].forEach(function (metric) {
      const value = metric[1];
      document.getElementById('detail' + metric[0]).textContent = value === null || value === undefined ? 'Chưa cập nhật' : value;
      document.getElementById('detail' + metric[0] + 'Unit').hidden = value === null || value === undefined;
    });

    const ingredientsBlock = document.getElementById('detailIngredientsBlock');
    const ingredientsList = document.getElementById('detailIngredients');
    ingredientsList.replaceChildren();
    (current.ingredients || []).forEach(function (ingredient) {
      ingredientsList.appendChild(makeElement('li', '', ingredient));
    });
    ingredientsBlock.hidden = !current.ingredients || current.ingredients.length === 0;

    const sauceBlock = document.getElementById('detailSauceBlock');
    const sauceList = document.getElementById('detailSauceOptions');
    sauceList.replaceChildren();
    (current.sauceOptions || []).forEach(function (sauce) {
      sauceList.appendChild(makeElement('li', '', sauce));
    });
    sauceBlock.hidden = !current.sauceOptions || current.sauceOptions.length === 0;

    mainImage.src = productImage(current);
    mainImage.alt = current.name;
    mainImage.classList.remove('is-zoomed');

    const variantRow = document.querySelector('.detail-variant-row');
    const variant = document.getElementById('productVariant');
    const priceOutput = document.getElementById('detailPrice');
    const servingNote = document.getElementById('detailServing');
    const variantNote = document.getElementById('detailVariantNote');
    const addButton = document.getElementById('detailAddToCart');
    let selectedPrice = Number(current.price);
    let selectedServing = current.serving || 'Phần tiêu chuẩn';
    const variants = current.variants || [];
    variantRow.hidden = variants.length === 0;
    servingNote.textContent = current.serving ? 'Dung tích: ' + current.serving : '';
    servingNote.hidden = !current.serving;
    variant.replaceChildren();

    if (variants.length) {
      variants.forEach(function (item, index) {
        const label = item.price === null || item.price === undefined
          ? item.label + ' — Giá chưa cập nhật'
          : item.label + ' — ' + formatMoney(item.price);
        const option = makeElement('option', '', label);
        option.value = String(index);
        variant.appendChild(option);
      });

      function updateSelectedVariant() {
        const item = variants[Number(variant.value)];
        selectedServing = item.label;
        selectedPrice = item.price;
        const hasPrice = item.price !== null && item.price !== undefined;
        priceOutput.textContent = hasPrice ? formatMoney(item.price) : 'Chưa cập nhật';
        addButton.disabled = !hasPrice;
        variantNote.textContent = hasPrice ? '' : 'Giá cho dung tích này chưa có trong thực đơn nên chưa thể đặt.';
      }

      variant.addEventListener('change', updateSelectedVariant);
      updateSelectedVariant();
    } else {
      addButton.disabled = false;
      variantNote.textContent = '';
    }

    const thumbs = document.getElementById('detailThumbnails');
    thumbs.replaceChildren();
    const galleryItems = [{ src: productImage(current), zoom: false, label: 'Xem ảnh sản phẩm' }];
    if (current.id === 'salad-chicken-balance') {
      galleryItems.push({ src: '../../public/assets/images/products/details/chicken-balance-detail-01.jpg', zoom: false, label: 'Xem ảnh góc cận 1' });
      galleryItems.push({ src: '../../public/assets/images/products/details/chicken-balance-detail-02.jpg', zoom: false, label: 'Xem ảnh góc cận 2' });
    } else {
      galleryItems.push({ src: productImage(current), zoom: true, label: 'Xem ảnh góc cận' });
    }

    galleryItems.forEach(function (item, index) {
      const button = makeElement('button', 'product-thumb' + (index === 0 ? ' is-active' : '') + (item.zoom ? ' product-thumb--zoom' : ''));
      button.type = 'button';
      button.dataset.galleryImage = item.src;
      button.dataset.galleryZoom = item.zoom ? 'true' : 'false';
      button.setAttribute('aria-label', item.label);
      const image = makeElement('img');
      image.src = item.src;
      image.alt = '';
      image.width = 90;
      image.height = 72;
      button.appendChild(image);
      thumbs.appendChild(button);
    });

    thumbs.addEventListener('click', function (event) {
      const button = event.target.closest('[data-gallery-image]');
      if (!button) return;
      mainImage.src = button.dataset.galleryImage;
      mainImage.classList.toggle('is-zoomed', button.dataset.galleryZoom === 'true');
      thumbs.querySelectorAll('.product-thumb').forEach(function (thumb) {
        thumb.classList.toggle('is-active', thumb === button);
      });
    });

    addButton.addEventListener('click', function () {
      if (!window.VerdeSanaCart) {
        notifyCart(addButton, 'Không tải được cart.js để thêm sản phẩm vào giỏ.');
        return;
      }
      if (selectedPrice === null || selectedPrice === undefined) return;
      window.VerdeSanaCart.addItem({
        id: current.id + '-' + selectedServing.replace(/\s/g, '').toLowerCase(),
        name: current.name + (current.variants && current.variants.length ? ' ' + selectedServing : ''),
        price: selectedPrice,
        type: current.category,
        image: productImage(current),
        details: current.ingredients
          ? 'Thành phần: ' + current.ingredients.join(', ')
          : hasProductNutrition(current) ? current.kcal + ' kcal' : selectedServing
      });
      notifyCart(addButton, current.name + ' đã được thêm vào giỏ.');
    });

    const related = document.getElementById('relatedProductGrid');
    products.filter(function (product) { return product.id !== current.id && product.category === current.category && product.status !== 'hidden'; })
      .concat(products.filter(function (product) { return product.id !== current.id && product.category !== current.category && product.status !== 'hidden'; }))
      .slice(0, 3)
      .forEach(function (product) { related.appendChild(makeProductCard(product, true)); });
  }

  function initAdminProducts() {
    const productsBody = document.getElementById('adminProductsBody');
    if (!productsBody) return;
    let productPage = 1;
    let ingredientPage = 1;
    let productQuery = '';
    let productCategory = '';
    let ingredientQuery = '';
    let productImageData = '';

    const notice = document.getElementById('productsAdminNotice');
    const productForm = document.getElementById('adminProductForm');
    const ingredientForm = document.getElementById('adminIngredientForm');
    const imageInput = document.getElementById('adminProductImage');
    const imagePreview = document.getElementById('adminProductImagePreview');
    const dropzone = document.getElementById('productDropzone');

    function showNotice(message, isError) {
      notice.textContent = message;
      notice.classList.toggle('is-error', Boolean(isError));
    }

    function filteredProducts() {
      const query = normalizedText(productQuery);
      return getProducts().filter(function (product) {
        const text = normalizedText([product.name, product.description, (product.seo || []).join(' ')].join(' '));
        return (!query || text.includes(query)) && (!productCategory || product.category === productCategory);
      });
    }

    function renderProductTable() {
      const products = filteredProducts();
      const pageCount = Math.max(1, Math.ceil(products.length / ADMIN_PAGE_SIZE));
      productPage = Math.min(productPage, pageCount);
      const start = (productPage - 1) * ADMIN_PAGE_SIZE;
      productsBody.replaceChildren();

      products.slice(start, start + ADMIN_PAGE_SIZE).forEach(function (product) {
        const row = makeElement('tr');
        const name = makeElement('td', 'admin-product-name');
        const image = makeElement('img', 'admin-product-thumb');
        image.src = productImage(product);
        image.alt = '';
        image.width = 48;
        image.height = 48;
        name.append(image, makeElement('strong', '', product.name));
        row.appendChild(name);
        row.appendChild(makeElement('td', '', CATEGORY_LABELS[product.category] || product.category));
        row.appendChild(makeElement('td', '', formatMoney(product.price)));
        row.appendChild(makeElement('td', '', product.kcal === null || product.kcal === undefined ? 'Chưa cập nhật' : product.kcal + ' kcal'));

        const status = makeElement('td');
        status.appendChild(makeElement('span', 'admin-badge ' + (product.status === 'hidden' ? 'admin-badge--warning' : 'admin-badge--success'), product.status === 'hidden' ? 'Tạm ẩn' : 'Đang hiển thị'));
        row.appendChild(status);

        const actions = makeElement('td');
        const actionGroup = makeElement('div', 'admin-actions');
        const edit = makeElement('button', 'admin-btn admin-btn--info admin-btn--sm', 'Sửa');
        edit.type = 'button';
        edit.addEventListener('click', function () { editProduct(product.id); });
        const remove = makeElement('button', 'admin-btn admin-btn--danger admin-btn--sm', 'Xóa');
        remove.type = 'button';
        remove.addEventListener('click', function () {
          if (!window.confirm('Xóa sản phẩm "' + product.name + '" khỏi danh mục?')) return;
          saveList(PRODUCT_KEY, getProducts().filter(function (item) { return item.id !== product.id; }));
          showNotice('Đã xóa sản phẩm ' + product.name + '.');
          renderProductTable();
        });
        actionGroup.append(edit, remove);
        actions.appendChild(actionGroup);
        row.appendChild(actions);
        productsBody.appendChild(row);
      });

      if (!products.length) {
        const row = makeElement('tr');
        const cell = makeElement('td', 'products-admin-empty', 'Không tìm thấy sản phẩm phù hợp.');
        cell.colSpan = 6;
        row.appendChild(cell);
        productsBody.appendChild(row);
      }

      document.getElementById('adminProductsPageInfo').textContent = products.length
        ? 'Hiển thị ' + (start + 1) + '–' + Math.min(start + ADMIN_PAGE_SIZE, products.length) + ' trên ' + products.length + ' sản phẩm'
        : 'Không có sản phẩm';
      renderPagination(document.getElementById('adminProductsPagination'), productPage, pageCount, function (nextPage) {
        productPage = nextPage;
        renderProductTable();
      }, true);
    }

    function filteredIngredients() {
      const query = normalizedText(ingredientQuery);
      return getIngredients().filter(function (ingredient) {
        return !query || normalizedText(ingredient.name).includes(query);
      });
    }

    function renderIngredientTable() {
      const body = document.getElementById('adminIngredientsBody');
      const items = filteredIngredients();
      const pageCount = Math.max(1, Math.ceil(items.length / ADMIN_PAGE_SIZE));
      ingredientPage = Math.min(ingredientPage, pageCount);
      const start = (ingredientPage - 1) * ADMIN_PAGE_SIZE;
      body.replaceChildren();

      items.slice(start, start + ADMIN_PAGE_SIZE).forEach(function (ingredient) {
        const row = makeElement('tr');
        row.appendChild(makeElement('td', '', ingredient.name));
        row.appendChild(makeElement('td', '', INGREDIENT_GROUPS[ingredient.group] || ingredient.group));
        row.appendChild(makeElement('td', '', ingredient.amount + ' ' + ingredient.unit));
        row.appendChild(makeElement('td', '', formatMoney(ingredient.price)));
        row.appendChild(makeElement('td', '', ingredient.kcal + ' kcal'));

        const actions = makeElement('td');
        const group = makeElement('div', 'admin-actions');
        const edit = makeElement('button', 'admin-btn admin-btn--info admin-btn--sm', 'Sửa');
        edit.type = 'button';
        edit.addEventListener('click', function () { editIngredient(ingredient.id); });
        const remove = makeElement('button', 'admin-btn admin-btn--danger admin-btn--sm', 'Xóa');
        remove.type = 'button';
        remove.addEventListener('click', function () {
          if (!window.confirm('Xóa nguyên liệu "' + ingredient.name + '"?')) return;
          saveList(INGREDIENT_KEY, getIngredients().filter(function (item) { return item.id !== ingredient.id; }));
          showNotice('Đã xóa nguyên liệu ' + ingredient.name + '.');
          renderIngredientTable();
        });
        group.append(edit, remove);
        actions.appendChild(group);
        row.appendChild(actions);
        body.appendChild(row);
      });

      if (!items.length) {
        const row = makeElement('tr');
        const cell = makeElement('td', 'products-admin-empty', 'Không tìm thấy nguyên liệu.');
        cell.colSpan = 6;
        row.appendChild(cell);
        body.appendChild(row);
      }

      document.getElementById('adminIngredientsPageInfo').textContent = items.length
        ? 'Hiển thị ' + (start + 1) + '–' + Math.min(start + ADMIN_PAGE_SIZE, items.length) + ' trên ' + items.length + ' nguyên liệu'
        : 'Không có nguyên liệu';
      renderPagination(document.getElementById('adminIngredientsPagination'), ingredientPage, pageCount, function (nextPage) {
        ingredientPage = nextPage;
        renderIngredientTable();
      }, true);
    }

    function editProduct(id) {
      const product = getProducts().find(function (item) { return item.id === id; });
      if (!product) return;
      document.getElementById('adminProductId').value = product.id;
      document.getElementById('adminProductName').value = product.name;
      document.getElementById('adminProductFormCategory').value = product.category;
      document.getElementById('adminProductPrice').value = product.price;
      document.getElementById('adminProductKcal').value = product.kcal == null ? '' : product.kcal;
      document.getElementById('adminProductProtein').value = product.protein == null ? '' : product.protein;
      document.getElementById('adminProductCarbs').value = product.carbs == null ? '' : product.carbs;
      document.getElementById('adminProductFat').value = product.fat == null ? '' : product.fat;
      document.getElementById('adminProductDescription').value = product.description || '';
      document.getElementById('adminProductSeo').value = (product.seo || []).join(', ');
      document.getElementById('adminProductStatus').value = product.status || 'active';
      productImageData = product.image || '';
      imagePreview.src = productImageData || DEFAULT_IMAGE;
      imagePreview.hidden = !productImageData;
      document.getElementById('productEditorTitle').textContent = 'Chỉnh sửa sản phẩm';
      document.getElementById('cancelProductEdit').hidden = false;
      document.getElementById('productEditor').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function resetProductEditor() {
      productForm.reset();
      document.getElementById('adminProductId').value = '';
      document.getElementById('productEditorTitle').textContent = 'Thêm sản phẩm';
      document.getElementById('cancelProductEdit').hidden = true;
      productImageData = '';
      imagePreview.src = DEFAULT_IMAGE;
      imagePreview.hidden = true;
      productForm.querySelectorAll('.form-error').forEach(function (error) { error.remove(); });
      productForm.querySelectorAll('.is-invalid').forEach(function (field) { field.classList.remove('is-invalid'); });
    }

    function editIngredient(id) {
      const ingredient = getIngredients().find(function (item) { return item.id === id; });
      if (!ingredient) return;
      document.getElementById('adminIngredientId').value = ingredient.id;
      document.getElementById('adminIngredientName').value = ingredient.name;
      document.getElementById('adminIngredientGroup').value = ingredient.group;
      document.getElementById('adminIngredientAmount').value = ingredient.amount;
      document.getElementById('adminIngredientPrice').value = ingredient.price;
      document.getElementById('adminIngredientKcal').value = ingredient.kcal;
      document.getElementById('ingredientEditorTitle').textContent = 'Chỉnh sửa nguyên liệu';
      document.getElementById('cancelIngredientEdit').hidden = false;
      const editor = document.getElementById('ingredientEditor');
      if (editor) editor.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function resetIngredientEditor() {
      ingredientForm.reset();
      document.getElementById('adminIngredientId').value = '';
      document.getElementById('ingredientEditorTitle').textContent = 'Thêm nguyên liệu';
      document.getElementById('cancelIngredientEdit').hidden = true;
      ingredientForm.querySelectorAll('.form-error').forEach(function (error) { error.remove(); });
      ingredientForm.querySelectorAll('.is-invalid').forEach(function (field) { field.classList.remove('is-invalid'); });
    }

    function acceptImage(file) {
      if (!file) return;
      if (!file.type.startsWith('image/')) {
        showNotice('Tệp tải lên phải là ảnh.', true);
        return;
      }
      if (file.size > 1572864) {
        showNotice('Ảnh vượt quá dung lượng 1.5 MB. Hãy chọn ảnh nhỏ hơn.', true);
        return;
      }
      const reader = new FileReader();
      reader.addEventListener('load', function () {
        productImageData = String(reader.result);
        imagePreview.src = productImageData;
        imagePreview.hidden = false;
        showNotice('Đã chọn ảnh ' + file.name + '.');
      });
      reader.addEventListener('error', function () {
        showNotice('Không thể đọc tệp ảnh đã chọn.', true);
      });
      reader.readAsDataURL(file);
    }

    document.querySelectorAll('[data-products-tab]').forEach(function (tab) {
      tab.addEventListener('click', function () {
        document.querySelectorAll('[data-products-tab]').forEach(function (item) {
          const active = item === tab;
          item.classList.toggle('is-active', active);
          item.setAttribute('aria-selected', String(active));
          item.tabIndex = active ? 0 : -1;
        });
        document.getElementById('productsPanel').hidden = tab.dataset.productsTab !== 'products';
        document.getElementById('ingredientsPanel').hidden = tab.dataset.productsTab !== 'ingredients';
      });
    });

    document.getElementById('adminProductFilter').addEventListener('submit', function (event) {
      event.preventDefault();
      productQuery = document.getElementById('adminProductSearch').value.trim();
      productCategory = document.getElementById('adminProductCategory').value;
      productPage = 1;
      renderProductTable();
    });

    document.getElementById('adminProductSearch').addEventListener('input', function (event) {
      productQuery = event.target.value.trim();
      productPage = 1;
      renderProductTable();
    });

    document.getElementById('adminProductCategory').addEventListener('change', function (event) {
      productCategory = event.target.value;
      productPage = 1;
      renderProductTable();
    });

    document.getElementById('adminIngredientFilter').addEventListener('submit', function (event) {
      event.preventDefault();
      ingredientQuery = document.getElementById('adminIngredientSearch').value.trim();
      ingredientPage = 1;
      renderIngredientTable();
    });

    document.getElementById('adminIngredientSearch').addEventListener('input', function (event) {
      ingredientQuery = event.target.value.trim();
      ingredientPage = 1;
      renderIngredientTable();
    });

    productForm.addEventListener('submit', function (event) {
      if (event.defaultPrevented) return;
      event.preventDefault();
      if (!productForm.reportValidity()) return;
      const id = document.getElementById('adminProductId').value || 'product-' + Date.now();
      const previous = getProducts().find(function (item) { return item.id === id; });
      const product = {
        id: id,
        name: document.getElementById('adminProductName').value.trim(),
        category: document.getElementById('adminProductFormCategory').value,
        price: Number(document.getElementById('adminProductPrice').value),
        kcal: parseOptionalNumber(document.getElementById('adminProductKcal').value),
        protein: parseOptionalNumber(document.getElementById('adminProductProtein').value),
        carbs: parseOptionalNumber(document.getElementById('adminProductCarbs').value),
        fat: parseOptionalNumber(document.getElementById('adminProductFat').value),
        description: document.getElementById('adminProductDescription').value.trim(),
        image: productImageData || (previous ? previous.image : DEFAULT_IMAGE),
        goals: previous ? previous.goals || [] : [],
        seo: document.getElementById('adminProductSeo').value.split(',').map(function (tag) { return tag.trim(); }).filter(Boolean),
        status: document.getElementById('adminProductStatus').value
      };
      const products = getProducts();
      const index = products.findIndex(function (item) { return item.id === id; });
      if (index === -1) products.unshift(product);
      else products[index] = Object.assign({}, products[index], product);
      try {
        saveList(PRODUCT_KEY, products);
      } catch (error) {
        showNotice('Không lưu được sản phẩm. Kiểm tra dung lượng lưu trữ của trình duyệt. ' + error.message, true);
        return;
      }
      resetProductEditor();
      renderProductTable();
      showNotice('Đã lưu sản phẩm ' + product.name + '.');
    });

    ingredientForm.addEventListener('submit', function (event) {
      if (event.defaultPrevented) return;
      event.preventDefault();
      if (!ingredientForm.reportValidity()) return;
      const id = document.getElementById('adminIngredientId').value || 'ingredient-' + Date.now();
      const ingredient = {
        id: id,
        name: document.getElementById('adminIngredientName').value.trim(),
        group: document.getElementById('adminIngredientGroup').value,
        amount: Number(document.getElementById('adminIngredientAmount').value),
        unit: 'g',
        price: Number(document.getElementById('adminIngredientPrice').value),
        kcal: Number(document.getElementById('adminIngredientKcal').value)
      };
      if (ingredient.group === 'sauce') ingredient.unit = 'ml';
      const ingredients = getIngredients();
      const index = ingredients.findIndex(function (item) { return item.id === id; });
      if (index === -1) ingredients.unshift(ingredient);
      else ingredients[index] = Object.assign({}, ingredients[index], ingredient);
      try {
        saveList(INGREDIENT_KEY, ingredients);
      } catch (error) {
        showNotice('Không lưu được nguyên liệu. Kiểm tra dung lượng lưu trữ của trình duyệt. ' + error.message, true);
        return;
      }
      resetIngredientEditor();
      renderIngredientTable();
      showNotice('Đã lưu nguyên liệu ' + ingredient.name + '.');
    });

    imageInput.addEventListener('change', function () { acceptImage(imageInput.files[0]); });
    dropzone.addEventListener('dragover', function (event) {
      event.preventDefault();
      dropzone.classList.add('is-dragging');
    });
    dropzone.addEventListener('dragleave', function () { dropzone.classList.remove('is-dragging'); });
    dropzone.addEventListener('drop', function (event) {
      event.preventDefault();
      dropzone.classList.remove('is-dragging');
      acceptImage(event.dataTransfer.files[0]);
    });

    document.getElementById('newProductButton').addEventListener('click', function () {
      resetProductEditor();
      document.getElementById('productEditor').scrollIntoView({ behavior: 'smooth', block: 'start' });
      document.getElementById('adminProductName').focus({ preventScroll: true });
    });
    document.getElementById('cancelProductEdit').addEventListener('click', resetProductEditor);
    document.getElementById('resetProductForm').addEventListener('click', resetProductEditor);
    document.getElementById('cancelIngredientEdit').addEventListener('click', resetIngredientEditor);
    document.getElementById('resetIngredientForm').addEventListener('click', resetIngredientEditor);

    window.addEventListener('storage', function (event) {
      if (event.key === PRODUCT_KEY) renderProductTable();
      if (event.key === INGREDIENT_KEY) renderIngredientTable();
    });

    renderProductTable();
    renderIngredientTable();
  }

  document.addEventListener('DOMContentLoaded', function () {
    initGlobalCartButtons();
    initCatalog();
    initBuilder();
    initProductDetail();
    initAdminProducts();
  });
})();