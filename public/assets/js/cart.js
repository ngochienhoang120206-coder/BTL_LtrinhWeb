// cart.js — Quản lý Giỏ hàng, Thanh toán, Lịch sử đơn & Admin Đơn hàng/Giỏ hàng (GĐ1)
(function () {
  'use strict';

  const CART_KEY = 'verdeSana.cart.v1';
  const ORDERS_KEY = 'verdeSana.orders.v1';
  const DELIVERY_THRESHOLD = 250000;
  const DELIVERY_FEE = 25000;
  const CURRENCY = new Intl.NumberFormat('vi-VN', {
    style: 'currency',
    currency: 'VND',
    maximumFractionDigits: 0
  });
  const ORDER_STATUSES = [
    'Chờ xác nhận',
    'Đang pha chế',
    'Đang giao',
    'Hoàn thành',
    'Đã hủy'
  ];
  const CART_STATUSES = ['Đang mua', 'Đã đặt hàng', 'Bỏ quên'];

  function readList(key) {
    const stored = localStorage.getItem(key);
    if (!stored) return [];
    const value = JSON.parse(stored);
    if (!Array.isArray(value)) {
      throw new TypeError('Dữ liệu lưu trữ Verde Sana không hợp lệ: ' + key);
    }
    return value;
  }

  function slugify(value) {
    return value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'item';
  }

  function normalizeItem(item) {
    if (!item || typeof item !== 'object') {
      throw new TypeError('Mỗi món trong giỏ hàng phải là một đối tượng.');
    }

    const price = Number(item.price);
    const quantity = item.quantity === undefined ? 1 : Number(item.quantity);
    const name = String(item.name || '').trim();
    if (!name || !Number.isFinite(price) || price < 0) {
      throw new TypeError('Món hàng cần có tên và giá hợp lệ.');
    }
    if (!Number.isInteger(quantity) || quantity < 1) {
      throw new RangeError('Số lượng món phải là số nguyên lớn hơn 0.');
    }

    return {
      id: String(item.id || slugify(name)),
      name: name,
      price: price,
      quantity: quantity,
      type: String(item.type || 'product'),
      image: String(item.image || ''),
      details: item.details || ''
    };
  }

  function getCart() {
    return readList(CART_KEY).map(normalizeItem);
  }

  function saveCart(items) {
    localStorage.setItem(CART_KEY, JSON.stringify(items));
    window.dispatchEvent(new CustomEvent('verde-sana:cart-updated', {
      detail: { items: items }
    }));
    refreshCartViews();
  }

  function getTotals(items) {
    const subtotal = items.reduce(function (total, item) {
      return total + item.price * item.quantity;
    }, 0);
    const delivery = subtotal === 0 || subtotal >= DELIVERY_THRESHOLD ? 0 : DELIVERY_FEE;
    return {
      subtotal: subtotal,
      delivery: delivery,
      total: subtotal + delivery,
      quantity: items.reduce(function (total, item) {
        return total + item.quantity;
      }, 0)
    };
  }

  function addItem(item) {
    const normalized = normalizeItem(item);
    const cart = getCart();
    const existing = cart.find(function (entry) {
      return entry.id === normalized.id;
    });

    if (existing) {
      existing.quantity += normalized.quantity;
    } else {
      cart.push(normalized);
    }
    saveCart(cart);
    return cart;
  }

  function updateQuantity(id, quantity) {
    const nextQuantity = Number.parseInt(quantity, 10);
    if (!Number.isInteger(nextQuantity) || nextQuantity < 1) {
      throw new RangeError('Số lượng món phải là số nguyên lớn hơn 0.');
    }
    const cart = getCart();
    const item = cart.find(function (entry) {
      return entry.id === String(id);
    });
    if (!item) return cart;
    item.quantity = nextQuantity;
    saveCart(cart);
    return cart;
  }

  function removeItem(id) {
    saveCart(getCart().filter(function (item) {
      return item.id !== String(id);
    }));
  }

  function clearCart() {
    saveCart([]);
  }

  function getOrders() {
    return readList(ORDERS_KEY);
  }

  function formatDetails(details) {
    if (typeof details === 'string') return details;
    if (!details || typeof details !== 'object') return '';
    return [
      details.base && 'Đế: ' + details.base,
      details.protein && 'Đạm: ' + details.protein,
      details.toppings && 'Topping: ' + details.toppings,
      details.sauce && 'Sốt: ' + details.sauce,
      details.ingredients && 'Nguyên liệu: ' + details.ingredients
    ].filter(Boolean).join(' · ');
  }

  function makeElement(tagName, className, text) {
    const element = document.createElement(tagName);
    if (className) element.className = className;
    if (text !== undefined) element.textContent = text;
    return element;
  }

  function formatMoney(value) {
    return CURRENCY.format(value);
  }

  function setText(id, text) {
    const element = document.getElementById(id);
    if (element) element.textContent = text;
  }

  function showFeedback(element, message, isError) {
    if (!element) return;
    element.textContent = message;
    element.classList.toggle('is-error', Boolean(isError));
    element.hidden = false;
  }

  function renderHeaderBadges(items) {
    const totals = getTotals(items);
    document.querySelectorAll('.cart-btn__badge').forEach(function (badge) {
      badge.textContent = String(totals.quantity);
      badge.setAttribute('aria-label', totals.quantity + ' món trong giỏ');
    });
  }

  function renderCart(items) {
    const body = document.getElementById('cartTableBody');
    if (!body) return;

    const totals = getTotals(items);
    body.replaceChildren();
    setText('cartItemsCount', totals.quantity + ' món');

    if (items.length === 0) {
      const row = makeElement('tr');
      const cell = makeElement('td', 'cart-empty-cell');
      cell.colSpan = 5;
      cell.append(
        makeElement('strong', '', 'Giỏ hàng của bạn đang trống'),
        makeElement('span', '', 'Hãy chọn món từ Thực đơn hoặc Tự trộn Salad để bắt đầu đơn hàng.')
      );
      row.appendChild(cell);
      body.appendChild(row);
    } else {
      items.forEach(function (item) {
        const row = makeElement('tr');
        const productCell = makeElement('td');
        const product = makeElement('div', 'cart-product');
        if (item.image) {
          const image = makeElement('img', 'cart-product__image');
          image.src = item.image;
          image.alt = item.name;
          image.loading = 'lazy';
          product.appendChild(image);
        } else {
          product.appendChild(makeElement('span', 'cart-product__placeholder', '🥗'));
        }
        const productCopy = makeElement('span');
        productCopy.appendChild(makeElement('span', 'cart-product__name', item.name));
        const details = formatDetails(item.details);
        if (details) productCopy.appendChild(makeElement('span', 'cart-product__details', details));
        product.appendChild(productCopy);
        productCell.appendChild(product);

        const priceCell = makeElement('td', 'cart-price', formatMoney(item.price));
        const quantityCell = makeElement('td');
        const quantity = makeElement('div', 'quantity-control');

        const decrease = makeElement('button', '', '−');
        decrease.type = 'button';
        decrease.setAttribute('aria-label', 'Giảm số lượng ' + item.name);
        decrease.dataset.cartAction = 'decrease';
        decrease.dataset.itemId = item.id;

        const output = makeElement('output', '', String(item.quantity));
        output.setAttribute('aria-label', 'Số lượng');

        const increase = makeElement('button', '', '+');
        increase.type = 'button';
        increase.setAttribute('aria-label', 'Tăng số lượng ' + item.name);
        increase.dataset.cartAction = 'increase';
        increase.dataset.itemId = item.id;

        quantity.append(decrease, output, increase);
        quantityCell.appendChild(quantity);

        const lineTotal = makeElement('td', 'cart-line-total', formatMoney(item.price * item.quantity));
        const removeCell = makeElement('td');
        const remove = makeElement('button', 'cart-remove', 'Xóa');
        remove.type = 'button';
        remove.dataset.cartAction = 'remove';
        remove.dataset.itemId = item.id;
        remove.setAttribute('aria-label', 'Xóa ' + item.name + ' khỏi giỏ hàng');
        removeCell.appendChild(remove);

        row.append(productCell, priceCell, quantityCell, lineTotal, removeCell);
        body.appendChild(row);
      });
    }

    setText('cartSubtotal', formatMoney(totals.subtotal));
    setText('cartDeliveryFee', totals.delivery === 0 && totals.subtotal > 0 ? 'Miễn phí' : formatMoney(totals.delivery));
    setText('cartTotal', formatMoney(totals.total));
    const hint = document.getElementById('deliveryHint');
    if (hint) {
      hint.textContent = totals.subtotal >= DELIVERY_THRESHOLD
        ? 'Đơn hàng đã đạt mức miễn phí giao hàng.'
        : 'Miễn phí giao hàng cho đơn từ ' + formatMoney(DELIVERY_THRESHOLD) + '.';
    }
  }

  function renderCheckout(items) {
    const list = document.getElementById('checkoutItems');
    if (!list) return;
    const totals = getTotals(items);
    list.replaceChildren();
    setText('checkoutItemCount', totals.quantity + ' món');

    if (items.length === 0) {
      const empty = makeElement('li', 'checkout-empty', 'Giỏ hàng chưa có món. Hãy quay lại chọn món trước khi đặt hàng.');
      list.appendChild(empty);
    } else {
      items.forEach(function (item) {
        const li = makeElement('li', 'checkout-item');
        const copy = makeElement('span');
        copy.appendChild(makeElement('span', 'checkout-item__name', item.name));
        const details = formatDetails(item.details);
        if (details) copy.appendChild(makeElement('span', 'checkout-item__details', details));
        const quantity = makeElement('span', 'checkout-item__quantity', '× ' + item.quantity);
        const price = makeElement('strong', 'checkout-item__price', formatMoney(item.price * item.quantity));
        li.append(copy, quantity, price);
        list.appendChild(li);
      });
    }

    setText('checkoutSubtotal', formatMoney(totals.subtotal));
    setText('checkoutDeliveryFee', totals.delivery === 0 && totals.subtotal > 0 ? 'Miễn phí' : formatMoney(totals.delivery));
    setText('checkoutTotal', formatMoney(totals.total));
  }

  function refreshCartViews() {
    const items = getCart();
    renderHeaderBadges(items);
    renderCart(items);
    renderCheckout(items);
  }

  function statusClass(status) {
    const classes = {
      'Chờ xác nhận': 'order-status--pending',
      'Đang pha chế': 'order-status--preparing',
      'Đang giao': 'order-status--delivering',
      'Hoàn thành': 'order-status--completed',
      'Đã hủy': 'order-status--cancelled'
    };
    return classes[status] || 'order-status--pending';
  }

  function makeStatusBadge(status) {
    return makeElement('span', 'order-status ' + statusClass(status), status);
  }

  function sampleOrders() {
    return [
      {
        id: 'VS-20261124-1042',
        date: '24/11/2026',
        status: 'Đang giao',
        total: 230000,
        items: [
          { name: 'Green Garden Salad', quantity: 2, price: 65000, details: 'Rau mix · Ức gà · Sốt mật ong lime' },
          { name: 'Green Detox Juice', quantity: 1, price: 75000, details: 'Chai 500ml' }
        ]
      },
      {
        id: 'VS-20261118-0976',
        date: '18/11/2026',
        status: 'Hoàn thành',
        total: 648000,
        items: [
          { name: '7-Day Detox Pack', quantity: 1, price: 490000, details: 'Gói dùng trong 7 ngày' },
          { name: 'Berry Power Smoothie', quantity: 2, price: 79000, details: 'Chai 350ml' }
        ]
      },
      {
        id: 'VS-20261112-0831',
        date: '12/11/2026',
        status: 'Đã hủy',
        total: 145000,
        items: [
          { name: 'Salad tự trộn', quantity: 1, price: 120000, details: 'Đế rau mix · Avocado · Trứng gà · Sốt mật ong lime' }
        ]
      },
      {
        id: 'VS-20261106-0714',
        date: '06/11/2026',
        status: 'Hoàn thành',
        total: 165000,
        items: [
          { name: 'Green Garden Salad', quantity: 1, price: 65000 },
          { name: 'Green Detox Juice', quantity: 1, price: 75000 }
        ]
      },
      {
        id: 'VS-20261029-0592',
        date: '29/10/2026',
        status: 'Hoàn thành',
        total: 183000,
        items: [
          { name: 'Berry Power Smoothie', quantity: 2, price: 79000 }
        ]
      }
    ];
  }

  let memberPage = 1;
  let memberStatus = '';
  const MEMBER_PAGE_SIZE = 4;

  function renderMemberOrders() {
    const body = document.getElementById('memberOrdersBody');
    if (!body) return;
    const orders = getOrders().concat(sampleOrders());
    const filtered = orders.filter(function (order) {
      return !memberStatus || order.status === memberStatus;
    });
    const pageCount = Math.max(1, Math.ceil(filtered.length / MEMBER_PAGE_SIZE));
    memberPage = Math.min(memberPage, pageCount);
    const start = (memberPage - 1) * MEMBER_PAGE_SIZE;
    const visibleOrders = filtered.slice(start, start + MEMBER_PAGE_SIZE);
    body.replaceChildren();
    setText('memberOrdersCount', filtered.length + ' đơn hàng' + (memberStatus ? ' phù hợp với bộ lọc.' : ' trong tài khoản.'));

    if (visibleOrders.length === 0) {
      const row = makeElement('tr');
      const cell = makeElement('td', 'member-empty-state', 'Chưa có đơn hàng phù hợp.');
      cell.colSpan = 5;
      row.appendChild(cell);
      body.appendChild(row);
    }

    visibleOrders.forEach(function (order) {
      const row = makeElement('tr');
      const refCell = makeElement('td', 'order-reference');
      refCell.append(makeElement('strong', '', order.id), makeElement('span', '', order.date));
      const itemsText = (order.items || []).map(function (item) {
        return item.name + ' × ' + item.quantity;
      }).join(', ');
      row.append(
        refCell,
        makeElement('td', 'order-items-summary', itemsText),
        makeElement('td', 'order-total', formatMoney(Number(order.total) || 0))
      );
      const statusCell = makeElement('td');
      statusCell.appendChild(makeStatusBadge(order.status));
      row.appendChild(statusCell);

      const actionCell = makeElement('td');
      const toggle = makeElement('button', 'order-detail-button', 'Xem');
      toggle.type = 'button';
      toggle.dataset.orderDetail = order.id;
      toggle.setAttribute('aria-expanded', 'false');
      actionCell.appendChild(toggle);
      row.appendChild(actionCell);
      body.appendChild(row);

      const detailRow = makeElement('tr', 'order-detail-row');
      detailRow.hidden = true;
      detailRow.id = 'member-detail-' + slugify(order.id);
      const detailCell = makeElement('td');
      detailCell.colSpan = 5;
      const detail = makeElement('div', 'order-detail-content');
      detail.appendChild(makeElement('strong', '', 'Chi tiết món:'));
      (order.items || []).forEach(function (item) {
        const suffix = formatDetails(item.details);
        const text = item.name + ' × ' + item.quantity + ' — ' + formatMoney(item.price * item.quantity) + (suffix ? ' (' + suffix + ')' : '');
        detail.appendChild(makeElement('div', '', text));
      });
      detailCell.appendChild(detail);
      detailRow.appendChild(detailCell);
      body.appendChild(detailRow);
    });

    setText('memberOrdersPageInfo', filtered.length
      ? 'Hiển thị ' + (start + 1) + '–' + Math.min(start + MEMBER_PAGE_SIZE, filtered.length) + ' trên ' + filtered.length + ' đơn'
      : 'Không có đơn hàng');
    renderPagination(document.getElementById('memberOrdersPagination'), memberPage, pageCount, function (page) {
      memberPage = page;
      renderMemberOrders();
    });
  }

  function renderPagination(nav, currentPage, pageCount, onChange) {
    if (!nav) return;
    nav.replaceChildren();
    const list = makeElement('ul', 'page-list');

    const previous = makeElement('button', '', '‹');
    previous.type = 'button';
    previous.disabled = currentPage <= 1;
    previous.setAttribute('aria-label', 'Trang trước');
    previous.addEventListener('click', function () { onChange(currentPage - 1); });
    const previousItem = makeElement('li');
    previousItem.appendChild(previous);
    list.appendChild(previousItem);

    for (let page = 1; page <= pageCount; page += 1) {
      const item = makeElement('li');
      const button = makeElement('button', '', String(page));
      button.type = 'button';
      button.setAttribute('data-page', String(page));
      if (page === currentPage) button.setAttribute('aria-current', 'page');
      button.addEventListener('click', function () { onChange(page); });
      item.appendChild(button);
      list.appendChild(item);
    }

    const next = makeElement('button', '', '›');
    next.type = 'button';
    next.disabled = currentPage >= pageCount;
    next.setAttribute('aria-label', 'Trang sau');
    next.addEventListener('click', function () { onChange(currentPage + 1); });
    const nextItem = makeElement('li');
    nextItem.appendChild(next);
    list.appendChild(nextItem);
    nav.appendChild(list);
  }

  const ADMIN_PAGE_SIZE = 4;
  let adminOrderPage = 1;
  let adminCartPage = 1;
  let adminActiveTab = 'orders';
  let adminOrderQuery = '';
  let adminOrderStatus = '';
  let adminCartQuery = '';
  let adminCartStatus = '';

  const adminOrders = [
    { id: 'VS-20261127-1188', date: '27/11/2026 · 10:42', customer: 'Nguyễn Minh Anh', phone: '0901 234 567', items: [{ name: 'Salad tự trộn', quantity: 1, price: 120000, details: 'Rau mix · Ức gà · Bơ · Sốt mật ong lime' }, { name: 'Green Detox Juice', quantity: 2, price: 75000 }], total: 270000, status: 'Chờ xác nhận' },
    { id: 'VS-20261127-1187', date: '27/11/2026 · 10:18', customer: 'Trần Gia Hân', phone: '0912 345 678', items: [{ name: 'Green Garden Salad', quantity: 2, price: 65000 }, { name: 'Berry Power Smoothie', quantity: 1, price: 79000 }], total: 234000, status: 'Đang pha chế' },
    { id: 'VS-20261126-1186', date: '26/11/2026 · 19:25', customer: 'Lê Hoàng Nam', phone: '0934 567 890', items: [{ name: '7-Day Detox Pack', quantity: 1, price: 490000 }], total: 490000, status: 'Đang giao' },
    { id: 'VS-20261126-1185', date: '26/11/2026 · 17:03', customer: 'Phạm Khánh Linh', phone: '0987 123 456', items: [{ name: 'Green Detox Juice', quantity: 2, price: 75000 }], total: 175000, status: 'Hoàn thành' },
    { id: 'VS-20261125-1184', date: '25/11/2026 · 14:36', customer: 'Võ Quốc Bảo', phone: '0908 111 222', items: [{ name: 'Green Garden Salad', quantity: 1, price: 65000 }], total: 90000, status: 'Đã hủy' },
    { id: 'VS-20261125-1183', date: '25/11/2026 · 11:10', customer: 'Đặng Thu Hà', phone: '0902 222 333', items: [{ name: 'Berry Power Smoothie', quantity: 2, price: 79000 }], total: 183000, status: 'Đang giao' }
  ];

  const adminCarts = [
    { id: 'C-2048', customer: 'Nguyễn Minh Anh', email: 'minhanh@example.com', items: 'Salad tự trộn × 1, Green Detox Juice × 2', total: 270000, updated: '27/11/2026 · 10:42', status: 'Đang mua' },
    { id: 'C-2047', customer: 'Trần Gia Hân', email: 'giahan@example.com', items: 'Green Garden Salad × 2, Berry Power Smoothie × 1', total: 209000, updated: '27/11/2026 · 10:18', status: 'Đã đặt hàng' },
    { id: 'C-2046', customer: 'Lê Hoàng Nam', email: 'hoangnam@example.com', items: '7-Day Detox Pack × 1', total: 490000, updated: '26/11/2026 · 19:25', status: 'Đã đặt hàng' },
    { id: 'C-2045', customer: 'Phạm Khánh Linh', email: 'khanhlinh@example.com', items: 'Green Detox Juice × 2', total: 150000, updated: '26/11/2026 · 17:03', status: 'Đang mua' },
    { id: 'C-2044', customer: 'Võ Quốc Bảo', email: 'quocbao@example.com', items: 'Green Garden Salad × 1', total: 65000, updated: '25/11/2026 · 14:36', status: 'Bỏ quên' },
    { id: 'C-2043', customer: 'Đặng Thu Hà', email: 'thuha@example.com', items: 'Berry Power Smoothie × 2', total: 158000, updated: '25/11/2026 · 11:10', status: 'Bỏ quên' }
  ];

  function makeAdminStatusSelect(value, statuses, className, onChange) {
    const select = makeElement('select', className);
    select.setAttribute('aria-label', 'Trạng thái hiện tại: ' + value);
    statuses.forEach(function (status) {
      const option = makeElement('option', '', status);
      option.value = status;
      option.selected = status === value;
      select.appendChild(option);
    });
    select.addEventListener('change', function () {
      onChange(select.value);
    });
    return select;
  }

  function addAdminDetailRow(body, order) {
    const row = makeElement('tr', 'orders-admin-row-detail');
    row.hidden = true;
    row.id = 'admin-detail-' + slugify(order.id);
    const cell = makeElement('td');
    cell.colSpan = 6;
    const items = makeElement('div', 'admin-order-items');
    (order.items || []).forEach(function (item) {
      const details = formatDetails(item.details);
      items.appendChild(makeElement('span', '', item.name + ' × ' + item.quantity + (details ? ' — ' + details : '')));
    });
    cell.appendChild(items);
    row.appendChild(cell);
    body.appendChild(row);
  }

  function filteredAdminOrders() {
    const query = adminOrderQuery.toLowerCase();
    return adminOrders.concat(getOrders().map(function (order) {
      return {
        id: order.id,
        date: order.date,
        customer: (order.customer && order.customer.name) || 'Khách hàng trực tuyến',
        phone: (order.customer && order.customer.phone) || '',
        items: order.items || [],
        total: Number(order.total) || 0,
        status: order.status || 'Chờ xác nhận'
      };
    })).filter(function (order) {
      const content = [order.id, order.customer, order.phone, (order.items || []).map(function (item) {
        return item.name;
      }).join(' ')].join(' ').toLowerCase();
      return (!query || content.includes(query)) && (!adminOrderStatus || order.status === adminOrderStatus);
    });
  }

  function renderAdminOrders() {
    const body = document.getElementById('adminOrdersBody');
    if (!body) return;
    const filtered = filteredAdminOrders();
    const pageCount = Math.max(1, Math.ceil(filtered.length / ADMIN_PAGE_SIZE));
    adminOrderPage = Math.min(adminOrderPage, pageCount);
    const start = (adminOrderPage - 1) * ADMIN_PAGE_SIZE;
    const visible = filtered.slice(start, start + ADMIN_PAGE_SIZE);
    body.replaceChildren();

    visible.forEach(function (order) {
      const row = makeElement('tr');
      const ref = makeElement('td');
      ref.append(makeElement('strong', '', order.id), makeElement('small', 'admin-order-date', order.date));
      const customer = makeElement('td');
      customer.append(makeElement('strong', '', order.customer), makeElement('small', 'admin-order-date', order.phone));
      const itemNames = (order.items || []).map(function (item) {
        return item.name + ' × ' + item.quantity;
      }).join(', ');
      row.append(ref, customer, makeElement('td', 'admin-order-items-summary', itemNames), makeElement('td', '', formatMoney(order.total)));

      const statusCell = makeElement('td');
      statusCell.appendChild(makeAdminStatusSelect(order.status, ORDER_STATUSES, 'admin-select', function (status) {
        order.status = status;
        const savedOrders = getOrders();
        const savedOrder = savedOrders.find(function (entry) {
          return entry.id === order.id;
        });
        if (savedOrder) {
          savedOrder.status = status;
          localStorage.setItem(ORDERS_KEY, JSON.stringify(savedOrders));
        }
        renderAdminOrders();
      }));
      row.appendChild(statusCell);

      const actions = makeElement('td');
      const detailButton = makeElement('button', 'admin-inline-action', 'Xem món');
      detailButton.type = 'button';
      detailButton.dataset.adminOrderDetail = order.id;
      detailButton.setAttribute('aria-expanded', 'false');
      actions.appendChild(detailButton);
      row.appendChild(actions);
      body.appendChild(row);
      addAdminDetailRow(body, order);
    });

    if (visible.length === 0) {
      const row = makeElement('tr');
      const cell = makeElement('td', 'orders-admin-empty', 'Không tìm thấy đơn hàng phù hợp.');
      cell.colSpan = 6;
      row.appendChild(cell);
      body.appendChild(row);
    }

    setText('adminOrderCount', String(filtered.length));
    setText('adminOrdersPageInfo', filtered.length
      ? 'Hiển thị ' + (start + 1) + '–' + Math.min(start + ADMIN_PAGE_SIZE, filtered.length) + ' trên ' + filtered.length + ' đơn hàng'
      : 'Không có đơn hàng');
    renderPagination(document.getElementById('adminOrdersPagination'), adminOrderPage, pageCount, function (page) {
      adminOrderPage = page;
      renderAdminOrders();
    });
  }

  function renderAdminCarts() {
    const body = document.getElementById('adminCartsBody');
    if (!body) return;
    const query = adminCartQuery.toLowerCase();
    const filtered = adminCarts.filter(function (cart) {
      const content = [cart.id, cart.customer, cart.email, cart.items].join(' ').toLowerCase();
      return (!query || content.includes(query)) && (!adminCartStatus || cart.status === adminCartStatus);
    });
    const pageCount = Math.max(1, Math.ceil(filtered.length / ADMIN_PAGE_SIZE));
    adminCartPage = Math.min(adminCartPage, pageCount);
    const start = (adminCartPage - 1) * ADMIN_PAGE_SIZE;
    const visible = filtered.slice(start, start + ADMIN_PAGE_SIZE);
    body.replaceChildren();

    visible.forEach(function (cart) {
      const row = makeElement('tr');
      const customer = makeElement('td');
      customer.append(makeElement('strong', '', cart.customer), makeElement('small', 'admin-order-date', cart.email));
      row.append(
        customer,
        makeElement('td', 'admin-order-items-summary', cart.items),
        makeElement('td', '', formatMoney(cart.total)),
        makeElement('td', 'admin-order-date', cart.updated)
      );
      const status = makeElement('td');
      status.appendChild(makeAdminStatusSelect(cart.status, CART_STATUSES, 'admin-select', function (value) {
        cart.status = value;
        renderAdminCarts();
      }));
      row.appendChild(status);
      body.appendChild(row);
    });

    if (visible.length === 0) {
      const row = makeElement('tr');
      const cell = makeElement('td', 'orders-admin-empty', 'Không tìm thấy giỏ hàng phù hợp.');
      cell.colSpan = 5;
      row.appendChild(cell);
      body.appendChild(row);
    }

    setText('adminCartCount', String(filtered.length));
    setText('adminCartsPageInfo', filtered.length
      ? 'Hiển thị ' + (start + 1) + '–' + Math.min(start + ADMIN_PAGE_SIZE, filtered.length) + ' trên ' + filtered.length + ' giỏ hàng'
      : 'Không có giỏ hàng');
    renderPagination(document.getElementById('adminCartsPagination'), adminCartPage, pageCount, function (page) {
      adminCartPage = page;
      renderAdminCarts();
    });
  }

  function initGlobalAddListeners() {
    document.addEventListener('click', function (event) {
      const addButton = event.target.closest('[data-cart-add]');
      if (!addButton) return;
      addItem({
        id: addButton.dataset.cartId,
        name: addButton.dataset.cartName,
        price: addButton.dataset.cartPrice,
        type: addButton.dataset.cartType,
        image: addButton.dataset.cartImage,
        details: addButton.dataset.cartDetails
      });
      showFeedback(document.getElementById('cartFeedback'), addButton.dataset.cartName + ' đã được thêm vào giỏ hàng.', false);
    });

    document.addEventListener('verde-sana:add-to-cart', function (event) {
      if (event.detail) addItem(event.detail);
    });
  }

  function initCartPage() {
    const body = document.getElementById('cartTableBody');
    if (!body) return;
    body.addEventListener('click', function (event) {
      const action = event.target.closest('[data-cart-action]');
      if (!action) return;
      const item = getCart().find(function (entry) {
        return entry.id === action.dataset.itemId;
      });
      if (!item) return;
      if (action.dataset.cartAction === 'increase') updateQuantity(item.id, item.quantity + 1);
      if (action.dataset.cartAction === 'decrease' && item.quantity > 1) updateQuantity(item.id, item.quantity - 1);
      if (action.dataset.cartAction === 'remove') removeItem(item.id);
    });
  }

  function initCheckoutPage() {
    const form = document.getElementById('checkoutForm');
    if (!form) return;
    const payment = document.getElementById('paymentMethod');
    const paymentHelp = document.getElementById('paymentHelp');
    if (payment && paymentHelp) {
      payment.addEventListener('change', function () {
        paymentHelp.textContent = payment.value === 'bank_transfer'
          ? 'Thông tin tài khoản chuyển khoản sẽ được gửi kèm xác nhận đơn hàng.'
          : 'Thanh toán tiền mặt trực tiếp khi nhận món.';
      });
    }

    form.addEventListener('submit', function (event) {
      if (event.defaultPrevented) return;
      const items = getCart();
      if (items.length === 0) {
        event.preventDefault();
        showFeedback(document.getElementById('checkoutFeedback'), 'Giỏ hàng đang trống. Vui lòng chọn món trước khi đặt hàng.', true);
        return;
      }
      event.preventDefault();
      const values = new FormData(form);
      const totals = getTotals(items);
      const order = {
        id: 'VS-' + new Date().toISOString().slice(0, 10).replace(/-/g, '') + '-' + Math.floor(1000 + Math.random() * 9000),
        date: new Date().toLocaleDateString('vi-VN'),
        status: 'Chờ xác nhận',
        items: items,
        subtotal: totals.subtotal,
        delivery: totals.delivery,
        total: totals.total,
        customer: {
          name: String(values.get('name') || '').trim(),
          phone: String(values.get('phone') || '').trim(),
          email: String(values.get('email') || '').trim(),
          address: String(values.get('address') || '').trim(),
          deliverySlot: String(values.get('delivery_slot') || ''),
          dietaryNote: String(values.get('dietary_note') || ''),
          paymentMethod: String(values.get('payment_method') || '')
        }
      };
      const orders = getOrders();
      orders.unshift(order);
      localStorage.setItem(ORDERS_KEY, JSON.stringify(orders));
      clearCart();
      window.location.href = 'my-orders.html?placed=' + encodeURIComponent(order.id);
    });
  }

  function initMemberOrders() {
    const placedOrderId = new URLSearchParams(window.location.search).get('placed');
    const placedOrder = placedOrderId && getOrders().find(function (order) { return order.id === placedOrderId; });
    const placedFeedback = document.getElementById('orderPlacedFeedback');
    if (placedOrder && placedFeedback) {
      placedFeedback.textContent = 'Đặt hàng thành công! Mã đơn hàng của bạn là ' + placedOrder.id + '.';
      placedFeedback.hidden = false;
    }

    const filter = document.getElementById('memberOrderStatus');
    if (filter) {
      filter.addEventListener('change', function () {
        memberStatus = filter.value;
        memberPage = 1;
        renderMemberOrders();
      });
    }

    const body = document.getElementById('memberOrdersBody');
    if (body) {
      body.addEventListener('click', function (event) {
        const button = event.target.closest('[data-order-detail]');
        if (!button) return;
        const detail = document.getElementById('member-detail-' + slugify(button.dataset.orderDetail));
        if (!detail) return;
        const isOpen = detail.hidden;
        detail.hidden = !isOpen;
        button.setAttribute('aria-expanded', String(isOpen));
        button.textContent = isOpen ? 'Ẩn' : 'Xem';
      });
    }
    renderMemberOrders();
  }

  function initAdminPage() {
    const ordersForm = document.getElementById('adminOrdersFilter');
    const cartsForm = document.getElementById('adminCartsFilter');
    if (!ordersForm || !cartsForm) return;

    document.querySelectorAll('[data-admin-tab]').forEach(function (tab) {
      tab.addEventListener('click', function () {
        adminActiveTab = tab.dataset.adminTab;
        document.querySelectorAll('[data-admin-tab]').forEach(function (candidate) {
          const isActive = candidate === tab;
          candidate.classList.toggle('is-active', isActive);
          candidate.setAttribute('aria-selected', String(isActive));
          candidate.tabIndex = isActive ? 0 : -1;
        });
        document.querySelectorAll('[data-admin-panel]').forEach(function (panel) {
          panel.hidden = panel.dataset.adminPanel !== adminActiveTab;
        });
      });
    });

    const orderSearch = document.getElementById('adminOrderSearch');
    const orderStatusFilter = document.getElementById('adminOrderStatusFilter');
    const cartSearch = document.getElementById('adminCartSearch');
    const cartStatusFilter = document.getElementById('adminCartStatusFilter');

    ordersForm.addEventListener('submit', function (event) {
      event.preventDefault();
      adminOrderQuery = orderSearch.value.trim();
      adminOrderStatus = orderStatusFilter.value;
      adminOrderPage = 1;
      renderAdminOrders();
    });

    cartsForm.addEventListener('submit', function (event) {
      event.preventDefault();
      adminCartQuery = cartSearch.value.trim();
      adminCartStatus = cartStatusFilter.value;
      adminCartPage = 1;
      renderAdminCarts();
    });

    orderSearch.addEventListener('input', function () {
      adminOrderQuery = orderSearch.value.trim();
      adminOrderPage = 1;
      renderAdminOrders();
    });

    orderStatusFilter.addEventListener('change', function () {
      adminOrderStatus = orderStatusFilter.value;
      adminOrderPage = 1;
      renderAdminOrders();
    });

    cartSearch.addEventListener('input', function () {
      adminCartQuery = cartSearch.value.trim();
      adminCartPage = 1;
      renderAdminCarts();
    });

    cartStatusFilter.addEventListener('change', function () {
      adminCartStatus = cartStatusFilter.value;
      adminCartPage = 1;
      renderAdminCarts();
    });

    document.getElementById('adminOrdersBody').addEventListener('click', function (event) {
      const button = event.target.closest('[data-admin-order-detail]');
      if (!button) return;
      const row = document.getElementById('admin-detail-' + slugify(button.dataset.adminOrderDetail));
      if (row) {
        row.hidden = !row.hidden;
        button.setAttribute('aria-expanded', String(!row.hidden));
        button.textContent = row.hidden ? 'Xem món' : 'Ẩn món';
      }
    });

    renderAdminOrders();
    renderAdminCarts();
  }

  document.addEventListener('DOMContentLoaded', function () {
    window.VerdeSanaCart = {
      getItems: function () { return getCart().map(function (item) { return Object.assign({}, item); }); },
      addItem: addItem,
      updateQuantity: updateQuantity,
      removeItem: removeItem,
      clear: clearCart,
      getTotals: function () { return getTotals(getCart()); },
      getOrders: getOrders
    };
    refreshCartViews();
    initGlobalAddListeners();
    initCartPage();
    initCheckoutPage();
    initMemberOrders();
    initAdminPage();
  });

  window.addEventListener('storage', function (event) {
    if (event.key === CART_KEY) refreshCartViews();
  });
})();