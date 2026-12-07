<?php
declare(strict_types=1);

$baseItems = $groups['base'] ?? [];
$proteinItems = $groups['protein'] ?? [];
$toppingItems = $groups['topping'] ?? [];
$sauceItems = $groups['sauce'] ?? [];
?>
<div class="container products-container salad-builder-page">
  <nav class="products-breadcrumb" aria-label="Đường dẫn">
    <a href="<?= e(url('/')) ?>">Trang chủ</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">Tự trộn Salad & Bảng giá</span>
  </nav>

  <div class="products-hero builder-hero">
    <div>
      <p class="products-eyebrow">Tươi theo cách của bạn</p>
      <h1>Tự phối tô Salad</h1>
      <p>Chọn nền rau, thêm đạm, topping và Sauce yêu thích với định lượng, giá bán và năng lượng ước tính minh bạch.</p>
    </div>
    <a class="products-builder-link" href="#salad-builder-form">Bắt đầu chọn món <span aria-hidden="true">↓</span></a>
  </div>

  <form id="customSaladForm" action="<?= e(url('/gio-hang/them')) ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="item_type" value="custom_salad">
    <input type="hidden" name="quantity" value="1">

    <div class="builder-layout">
      <!-- Cột trái: 4 nhóm nguyên liệu từ MySQL -->
      <section class="builder-panel" aria-labelledby="builder-title">
        <div class="section-heading">
          <div>
            <p class="products-eyebrow">Chọn nguyên liệu</p>
            <h2 id="builder-title">Tạo tô Salad của bạn</h2>
          </div>
          <span class="builder-step">Tùy chỉnh theo khẩu vị</span>
        </div>

        <div id="salad-builder-form">
          <!-- 01. Nền rau (Base - radio bắt buộc) -->
          <fieldset class="ingredient-group">
            <legend><span>01</span> Nền rau (Base) <small>Bắt buộc chọn 1 loại</small></legend>
            <div class="ingredient-table-wrap">
              <table class="ingredient-table">
                <thead>
                  <tr>
                    <th scope="col">Nguyên liệu</th>
                    <th scope="col">Định lượng</th>
                    <th scope="col">Năng lượng</th>
                    <th scope="col">Đơn giá</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($baseItems as $idx => $ing): ?>
                    <tr>
                      <td>
                        <label class="ingredient-choice">
                          <input
                            type="radio"
                            name="base_id"
                            value="<?= (int) $ing['id'] ?>"
                            data-builder-input="base"
                            data-name="<?= e((string) $ing['name']) ?>"
                            data-price="<?= (int) $ing['price'] ?>"
                            data-kcal="<?= (int) $ing['kcal'] ?>"
                            <?= $idx === 0 ? 'checked' : '' ?>
                          >
                          <span><?= e((string) $ing['name']) ?></span>
                        </label>
                      </td>
                      <td><?= (int) $ing['amount'] ?> <?= e((string) $ing['unit']) ?></td>
                      <td><?= (int) $ing['kcal'] ?> kcal</td>
                      <td><strong><?= e(format_vnd($ing['price'])) ?></strong></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </fieldset>

          <!-- 02. Protein (radio tùy chọn) -->
          <fieldset class="ingredient-group">
            <legend><span>02</span> Protein <small>Tùy chọn (chọn tối đa 1)</small></legend>
            <div class="ingredient-table-wrap">
              <table class="ingredient-table">
                <thead>
                  <tr>
                    <th scope="col">Nguyên liệu</th>
                    <th scope="col">Định lượng</th>
                    <th scope="col">Năng lượng</th>
                    <th scope="col">Đơn giá</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      <label class="ingredient-choice">
                        <input type="radio" name="protein_id" value="0" data-builder-input="protein" data-name="Không thêm Protein" data-price="0" data-kcal="0" checked>
                        <span>Không thêm Protein</span>
                      </label>
                    </td>
                    <td>—</td>
                    <td>0 kcal</td>
                    <td>0₫</td>
                  </tr>
                  <?php foreach ($proteinItems as $ing): ?>
                    <tr>
                      <td>
                        <label class="ingredient-choice">
                          <input
                            type="radio"
                            name="protein_id"
                            value="<?= (int) $ing['id'] ?>"
                            data-builder-input="protein"
                            data-name="<?= e((string) $ing['name']) ?>"
                            data-price="<?= (int) $ing['price'] ?>"
                            data-kcal="<?= (int) $ing['kcal'] ?>"
                          >
                          <span><?= e((string) $ing['name']) ?></span>
                        </label>
                      </td>
                      <td><?= (int) $ing['amount'] ?> <?= e((string) $ing['unit']) ?></td>
                      <td><?= (int) $ing['kcal'] ?> kcal</td>
                      <td><strong><?= e(format_vnd($ing['price'])) ?></strong></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </fieldset>

          <!-- 03. Topping (checkbox chọn nhiều) -->
          <fieldset class="ingredient-group">
            <legend><span>03</span> Topping <small>Chọn nhiều tùy thích</small></legend>
            <div class="ingredient-table-wrap">
              <table class="ingredient-table">
                <thead>
                  <tr>
                    <th scope="col">Nguyên liệu</th>
                    <th scope="col">Định lượng</th>
                    <th scope="col">Năng lượng</th>
                    <th scope="col">Đơn giá</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($toppingItems as $ing): ?>
                    <tr>
                      <td>
                        <label class="ingredient-choice">
                          <input
                            type="checkbox"
                            name="topping_ids[]"
                            value="<?= (int) $ing['id'] ?>"
                            data-builder-input="topping"
                            data-name="<?= e((string) $ing['name']) ?>"
                            data-price="<?= (int) $ing['price'] ?>"
                            data-kcal="<?= (int) $ing['kcal'] ?>"
                          >
                          <span><?= e((string) $ing['name']) ?></span>
                        </label>
                      </td>
                      <td><?= (int) $ing['amount'] ?> <?= e((string) $ing['unit']) ?></td>
                      <td><?= (int) $ing['kcal'] ?> kcal</td>
                      <td><strong><?= e(format_vnd($ing['price'])) ?></strong></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </fieldset>

          <!-- 04. Sauce (radio không bắt buộc) -->
          <fieldset class="ingredient-group">
            <legend><span>04</span> Sauce <small>Không bắt buộc</small></legend>
            <div class="ingredient-table-wrap">
              <table class="ingredient-table">
                <thead>
                  <tr>
                    <th scope="col">Loại Sauce</th>
                    <th scope="col">Định lượng</th>
                    <th scope="col">Năng lượng</th>
                    <th scope="col">Đơn giá</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      <label class="ingredient-choice">
                        <input type="radio" name="sauce_id" value="0" data-builder-input="sauce" data-name="Không dùng Sauce" data-price="0" data-kcal="0" checked>
                        <span>Không dùng Sauce</span>
                      </label>
                    </td>
                    <td>—</td>
                    <td>0 kcal</td>
                    <td>0₫</td>
                  </tr>
                  <?php foreach ($sauceItems as $ing): ?>
                    <tr>
                      <td>
                        <label class="ingredient-choice">
                          <input
                            type="radio"
                            name="sauce_id"
                            value="<?= (int) $ing['id'] ?>"
                            data-builder-input="sauce"
                            data-name="<?= e((string) $ing['name']) ?>"
                            data-price="<?= (int) $ing['price'] ?>"
                            data-kcal="<?= (int) $ing['kcal'] ?>"
                          >
                          <span><?= e((string) $ing['name']) ?></span>
                        </label>
                      </td>
                      <td><?= (int) $ing['amount'] ?> <?= e((string) $ing['unit']) ?></td>
                      <td><?= (int) $ing['kcal'] ?> kcal</td>
                      <td><strong><?= e(format_vnd($ing['price'])) ?></strong></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </fieldset>
        </div>
      </section>

      <!-- Cột phải: Tóm tắt tính giá & kcal thời gian thực -->
      <aside class="builder-summary" aria-labelledby="builder-summary-title">
        <div class="builder-summary__top">
          <p class="products-eyebrow">Tô Salad tùy chỉnh</p>
          <h2 id="builder-summary-title">Tóm tắt lựa chọn</h2>
          <ul id="builderSelection" class="builder-selection">
            <li>Chưa chọn nguyên liệu</li>
          </ul>
        </div>
        <dl class="builder-totals">
          <div><dt>Tổng năng lượng</dt><dd id="builderCalories">0 kcal</dd></div>
          <div class="builder-total-price"><dt>Tổng giá</dt><dd id="builderPrice">0₫</dd></div>
        </dl>
        <p id="builderFeedback" class="builder-feedback" role="status" aria-live="polite"></p>
        <button id="addCustomSalad" class="products-filter-button builder-add-button" type="submit">Thêm tô Salad vào giỏ</button>
        <p class="builder-note">Bạn cần chọn nền rau trước khi thêm vào giỏ. Protein và Sauce có thể bỏ qua.</p>
      </aside>
    </div>
  </form>

  <!-- Bảng giá 3 gói Detox -->
  <section class="detox-pricing" aria-labelledby="detox-pricing-title">
    <div class="section-heading">
      <div>
        <p class="products-eyebrow">Liệu trình xanh</p>
        <h2 id="detox-pricing-title">Bảng giá gói Detox</h2>
      </div>
      <p>Tham khảo ba gói mẫu 1, 3 và 7 ngày chuẩn ép lạnh Cold-Pressed của Verde Sana.</p>
    </div>

    <div class="detox-table-wrap">
      <table class="detox-table">
        <thead>
          <tr>
            <th scope="col">Liệu trình</th>
            <th scope="col">Thông tin gói</th>
            <th scope="col">Giá gói</th>
            <th scope="col">Chọn gói</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($detoxPlans as $plan): ?>
            <tr>
              <th scope="row"><?= e($plan['name']) ?></th>
              <td style="white-space:normal;min-width:260px;"><?= e($plan['description']) ?></td>
              <td class="detox-plan-price"><?= e(format_vnd($plan['price'])) ?></td>
              <td>
                <form action="<?= e(url('/gio-hang/them')) ?>" method="post" style="margin:0;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="item_type" value="detox_plan">
                  <input type="hidden" name="plan_code" value="<?= e($plan['code']) ?>">
                  <input type="hidden" name="quantity" value="1">
                  <button type="submit" class="products-filter-button detox-add-button">+ Thêm vào giỏ</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<script>
(function () {
  'use strict';

  const formatVnd = function (amount) {
    return new Intl.NumberFormat('vi-VN').format(amount) + '₫';
  };

  document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('customSaladForm');
    const selectionList = document.getElementById('builderSelection');
    const caloriesEl = document.getElementById('builderCalories');
    const priceEl = document.getElementById('builderPrice');
    const feedbackEl = document.getElementById('builderFeedback');

    function recalculate() {
      if (!form) return;
      const checked = form.querySelectorAll('[data-builder-input]:checked');
      let totalKcal = 0;
      let totalPrice = 0;
      const labels = [];

      checked.forEach(function (input) {
        const val = parseInt(input.value || '0', 10);
        if (val <= 0) return;
        const name = input.getAttribute('data-name') || '';
        const price = parseInt(input.getAttribute('data-price') || '0', 10);
        const kcal = parseInt(input.getAttribute('data-kcal') || '0', 10);
        totalPrice += price;
        totalKcal += kcal;
        labels.push(name + ' (' + formatVnd(price) + ' • ' + kcal + ' kcal)');
      });

      if (selectionList) {
        selectionList.innerHTML = '';
        if (labels.length === 0) {
          const li = document.createElement('li');
          li.textContent = 'Chưa chọn nguyên liệu';
          selectionList.appendChild(li);
        } else {
          labels.forEach(function (text) {
            const li = document.createElement('li');
            li.textContent = text;
            selectionList.appendChild(li);
          });
        }
      }

      if (caloriesEl) caloriesEl.textContent = totalKcal + ' kcal';
      if (priceEl) priceEl.textContent = formatVnd(totalPrice);
      if (feedbackEl) {
        feedbackEl.textContent = '';
        feedbackEl.classList.remove('is-error');
      }
    }

    if (form) {
      form.addEventListener('change', recalculate);
      form.addEventListener('submit', function (event) {
        const baseChecked = form.querySelector('input[name="base_id"]:checked');
        if (!baseChecked || parseInt(baseChecked.value || '0', 10) <= 0) {
          event.preventDefault();
          if (feedbackEl) {
            feedbackEl.textContent = 'Vui lòng chọn ít nhất 1 loại nền rau (Base).';
            feedbackEl.classList.add('is-error');
          }
        }
      });
      recalculate();
    }
  });
})();
</script>