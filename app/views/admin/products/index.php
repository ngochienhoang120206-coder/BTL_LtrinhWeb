<?php
declare(strict_types=1);

$isProductsTab = ($activeTab ?? 'products') !== 'ingredients';
$groupLabels = [
    'base'    => 'Base (Nền rau)',
    'protein' => 'Protein',
    'topping' => 'Topping',
    'sauce'   => 'Sauce',
];
$goalOptions = [
    'light'   => 'Bữa ăn nhẹ',
    'protein' => 'Giàu đạm',
    'energy'  => 'Bổ sung năng lượng',
    'detox'   => 'Thanh lọc',
];
$hasProductFilter = ($productFilters['keyword'] ?? '') !== ''
    || ($productFilters['category'] ?? '') !== ''
    || ($productFilters['status'] ?? '') !== '';
$hasIngredientFilter = ($ingredientFilters['ing_keyword'] ?? '') !== ''
    || ($ingredientFilters['ing_group'] ?? '') !== '';
?>
<div class="admin-page-head">
  <div>
    <h1 class="admin-page-title">Sản phẩm & Bảng giá</h1>
    <p class="products-admin-intro">Quản lý danh mục kinh doanh, chỉ số dinh dưỡng, thẻ SEO và bảng giá nguyên liệu Tự trộn Salad.</p>
  </div>
  <div class="admin-actions">
    <button id="newProductButton" class="admin-btn admin-btn--primary" type="button">+ Thêm sản phẩm</button>
    <button id="newIngredientButton" class="admin-btn admin-btn--info" type="button">+ Thêm nguyên liệu</button>
  </div>
</div>

<!-- 2 Tab chuyển đổi: Sản phẩm & Nguyên liệu Salad -->
<div class="products-admin-tabs" role="tablist" aria-label="Quản lý danh mục kinh doanh">
  <button
    id="productsTab"
    class="products-admin-tab<?= $isProductsTab ? ' is-active' : '' ?>"
    type="button"
    role="tab"
    aria-selected="<?= $isProductsTab ? 'true' : 'false' ?>"
    aria-controls="productsPanel"
    data-products-tab="products"
  >Sản phẩm (<?= (int) $paginator->total ?>)</button>

  <button
    id="ingredientsTab"
    class="products-admin-tab<?= !$isProductsTab ? ' is-active' : '' ?>"
    type="button"
    role="tab"
    aria-selected="<?= !$isProductsTab ? 'true' : 'false' ?>"
    aria-controls="ingredientsPanel"
    data-products-tab="ingredients"
  >Nguyên liệu Salad & Sauce (<?= count($ingredients) ?>)</button>
</div>

<!-- ==================== TAB 1: QUẢN LÝ SẢN PHẨM ==================== -->
<div id="productsPanel" class="products-admin-panel" role="tabpanel" aria-labelledby="productsTab"<?= $isProductsTab ? '' : ' hidden' ?>>
  <section class="admin-card" aria-labelledby="adminProductsListTitle">
    <h2 id="adminProductsListTitle" class="visually-hidden">Danh sách sản phẩm</h2>

    <div class="admin-toolbar">
      <form class="admin-filter-form" action="<?= e(url('/admin/products')) ?>" method="get">
        <input type="hidden" name="tab" value="products">
        <input
          class="admin-input"
          type="search"
          name="keyword"
          value="<?= e($productFilters['keyword'] ?? '') ?>"
          placeholder="Tên, mã SP, nguyên liệu hoặc thẻ SEO..."
          aria-label="Tìm kiếm sản phẩm"
        >
        <select class="admin-select" name="category" aria-label="Lọc theo danh mục">
          <option value="">Tất cả danh mục</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>"<?= (string) ($productFilters['category'] ?? '') === (string) $cat['id'] ? ' selected' : '' ?>>
              <?= e((string) $cat['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <select class="admin-select" name="status" aria-label="Lọc theo trạng thái">
          <option value="">Tất cả trạng thái</option>
          <option value="1"<?= ($productFilters['status'] ?? '') === '1' ? ' selected' : '' ?>>Đang hiển thị</option>
          <option value="0"<?= ($productFilters['status'] ?? '') === '0' ? ' selected' : '' ?>>Tạm ẩn</option>
        </select>
        <button class="admin-btn admin-btn--primary" type="submit">Tìm kiếm</button>
        <?php if ($hasProductFilter): ?>
          <a class="admin-btn admin-btn--info" href="<?= e(url('/admin/products')) ?>">Đặt lại</a>
        <?php endif; ?>
      </form>
    </div>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th scope="col">Sản phẩm</th>
            <th scope="col">Danh mục</th>
            <th scope="col">Giá</th>
            <th scope="col">Kcal</th>
            <th scope="col">Trạng thái</th>
            <th scope="col">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($products)): ?>
            <tr>
              <td colspan="6" style="text-align:center;padding:28px;color:var(--text-muted);">
                Không tìm thấy sản phẩm nào phù hợp với bộ lọc hiện tại.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($products as $p): ?>
              <?php
                $pid = (int) $p['id'];
                $isActive = (int) ($p['is_active'] ?? 1) === 1;
                $isFeatured = (int) ($p['is_featured'] ?? 0) === 1;
                $imgUrl = asset((string) ($p['image'] ?: 'assets/images/products/salad-garden-fresh.jpg'));
                $catCss = 'product-category--' . (string) ($p['category_css'] ?? 'salad');
              ?>
              <tr>
                <td>
                  <div style="display:flex;align-items:center;gap:12px;">
                    <img src="<?= e($imgUrl) ?>" alt="<?= e((string) $p['name']) ?>" width="54" height="42" style="width:54px;height:42px;object-fit:cover;border-radius:8px;flex-shrink:0;" loading="lazy">
                    <div>
                      <strong><?= e((string) $p['name']) ?></strong>
                      <?php if ($isFeatured): ?>
                        <span class="admin-badge admin-badge--info" style="margin-left:6px;">Bán chạy</span>
                      <?php endif; ?>
                      <div style="font-size:12px;color:var(--text-muted);">
                        <?= e((string) $p['product_code']) ?> • /san-pham/<?= e((string) $p['slug']) ?>
                      </div>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="product-category <?= e($catCss) ?>"><?= e((string) ($p['category_name'] ?? 'Chưa phân loại')) ?></span>
                </td>
                <td><strong><?= e(format_vnd($p['price'])) ?></strong></td>
                <td><?= $p['kcal'] !== null ? (int) $p['kcal'] . ' kcal' : '—' ?></td>
                <td>
                  <?php if ($isActive): ?>
                    <span class="admin-badge admin-badge--success">Đang hiển thị</span>
                  <?php else: ?>
                    <span class="admin-badge admin-badge--warning">Tạm ẩn</span>
                  <?php endif; ?>
                </td>
                <td>
                  <div class="admin-actions">
                    <button
                      type="button"
                      class="admin-btn admin-btn--info admin-btn--sm"
                      data-edit-product
                      data-id="<?= $pid ?>"
                      data-code="<?= e((string) $p['product_code']) ?>"
                      data-name="<?= e((string) $p['name']) ?>"
                      data-category-id="<?= (int) ($p['category_id'] ?? 0) ?>"
                      data-price="<?= (int) $p['price'] ?>"
                      data-serving="<?= e((string) ($p['serving'] ?? '')) ?>"
                      data-kcal="<?= e((string) ($p['kcal'] ?? '')) ?>"
                      data-protein="<?= e((string) ($p['protein'] ?? '')) ?>"
                      data-carbs="<?= e((string) ($p['carbs'] ?? '')) ?>"
                      data-fat="<?= e((string) ($p['fat'] ?? '')) ?>"
                      data-description="<?= e((string) ($p['description'] ?? '')) ?>"
                      data-long-description="<?= e((string) ($p['long_description'] ?? '')) ?>"
                      data-ingredients="<?= e((string) ($p['ingredients'] ?? '')) ?>"
                      data-sauce-options="<?= e((string) ($p['sauce_options'] ?? '')) ?>"
                      data-goals="<?= e((string) ($p['goals'] ?? '')) ?>"
                      data-meta-title="<?= e((string) ($p['meta_title'] ?? '')) ?>"
                      data-meta-description="<?= e((string) ($p['meta_description'] ?? '')) ?>"
                      data-meta-keywords="<?= e((string) ($p['meta_keywords'] ?? '')) ?>"
                      data-featured="<?= $isFeatured ? '1' : '0' ?>"
                      data-active="<?= $isActive ? '1' : '0' ?>"
                      data-img="<?= e($imgUrl) ?>"
                    >Sửa</button>

                    <form action="<?= e(url('/admin/products/' . $pid . '/delete')) ?>" method="post" style="margin:0;">
                      <?= csrf_field() ?>
                      <button
                        type="submit"
                        class="admin-btn admin-btn--danger admin-btn--sm"
                        data-confirm="Bạn có chắc chắn muốn xóa sản phẩm '<?= e((string) $p['name']) ?>' (<?= e((string) $p['product_code']) ?>)?"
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
      <p class="admin-pagination-info"><?= e($paginator->summary('sản phẩm')) ?></p>
      <nav aria-label="Phân trang sản phẩm">
        <?= $paginator->render('/admin/products', array_merge($productFilters, ['tab' => 'products']), 'admin') ?>
      </nav>
    </div>
  </section>

  <!-- Biểu mẫu Thêm / Sửa Sản phẩm -->
  <section id="productEditor" class="admin-card product-editor-card" aria-labelledby="productEditorTitle">
    <div class="product-editor-heading">
      <div>
        <p class="products-eyebrow">Thông tin danh mục & SEO</p>
        <h2 id="productEditorTitle">Thêm sản phẩm mới</h2>
      </div>
      <button id="cancelProductEdit" class="admin-btn admin-btn--info" type="button" hidden>Hủy chỉnh sửa</button>
    </div>

    <form id="adminProductForm" class="product-admin-form" action="<?= e(url('/admin/products/store')) ?>" method="post" enctype="multipart/form-data" data-validate="true">
      <?= csrf_field() ?>

      <div class="product-form-grid">
        <label class="product-form-field">
          <span>Tên sản phẩm *</span>
          <input id="adminProductName" name="name" class="admin-input" type="text" minlength="2" maxlength="150" required data-msg-required="Vui lòng nhập tên sản phẩm.">
        </label>

        <label class="product-form-field">
          <span>Danh mục *</span>
          <select id="adminProductFormCategory" name="category_id" class="admin-select" required data-msg-required="Vui lòng chọn danh mục.">
            <option value="">Chọn danh mục</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= (int) $cat['id'] ?>"><?= e((string) $cat['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <label class="product-form-field">
          <span>Giá bán (₫) *</span>
          <input id="adminProductPrice" name="price" class="admin-input" type="number" min="1000" step="1000" required data-msg-required="Vui lòng nhập giá bán.">
        </label>

        <label class="product-form-field">
          <span>Khẩu phần / Dung tích</span>
          <input id="adminProductServing" name="serving" class="admin-input" type="text" maxlength="60" placeholder="Ví dụ: Phần tiêu chuẩn hoặc 350 ml">
        </label>

        <label class="product-form-field">
          <span>Năng lượng (kcal)</span>
          <input id="adminProductKcal" name="kcal" class="admin-input" type="number" min="0" step="1">
        </label>

        <label class="product-form-field">
          <span>Protein (g)</span>
          <input id="adminProductProtein" name="protein" class="admin-input" type="number" min="0" step="0.1">
        </label>

        <label class="product-form-field">
          <span>Carb (g)</span>
          <input id="adminProductCarbs" name="carbs" class="admin-input" type="number" min="0" step="0.1">
        </label>

        <label class="product-form-field">
          <span>Fat (g)</span>
          <input id="adminProductFat" name="fat" class="admin-input" type="number" min="0" step="0.1">
        </label>

        <label class="product-form-field product-form-field--wide">
          <span>Mô tả ngắn *</span>
          <textarea id="adminProductDescription" name="description" rows="2" maxlength="500" required data-msg-required="Vui lòng nhập mô tả ngắn sản phẩm."></textarea>
        </label>

        <label class="product-form-field product-form-field--wide">
          <span>Mô tả chi tiết</span>
          <textarea id="adminProductLongDesc" name="long_description" rows="3" maxlength="2000" placeholder="Mô tả hương vị, nguồn nguyên liệu và gợi ý thưởng thức..."></textarea>
        </label>

        <label class="product-form-field">
          <span>Thành phần (ngăn cách bằng dấu phẩy)</span>
          <input id="adminProductIngredients" name="ingredients" class="admin-input" type="text" placeholder="Xà lách, Ức gà, Cà chua bi, Bắp ngọt">
        </label>

        <label class="product-form-field">
          <span>Tùy chọn Sauce (ngăn cách bằng dấu phẩy)</span>
          <input id="adminProductSauces" name="sauce_options" class="admin-input" type="text" placeholder="Sauce mè rang, Sauce Balsamic, Sauce chanh">
        </label>

        <div class="product-form-field product-form-field--wide">
          <span>Mục tiêu dinh dưỡng</span>
          <div style="display:flex;flex-wrap:wrap;gap:14px;padding-top:6px;">
            <?php foreach ($goalOptions as $gKey => $gLabel): ?>
              <label style="display:inline-flex;align-items:center;gap:6px;font-weight:500;cursor:pointer;">
                <input type="checkbox" name="goals[]" value="<?= e($gKey) ?>" data-product-goal="<?= e($gKey) ?>">
                <span><?= e($gLabel) ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <label class="product-form-field">
          <span>Tiêu đề SEO (Meta Title)</span>
          <input id="adminProductMetaTitle" name="meta_title" class="admin-input" type="text" maxlength="255" placeholder="Tự lấy tên sản phẩm nếu bỏ trống">
        </label>

        <label class="product-form-field">
          <span>Từ khóa SEO (Meta Keywords)</span>
          <input id="adminProductSeo" name="meta_keywords" class="admin-input" type="text" maxlength="255" placeholder="salad tươi, bữa trưa lành mạnh">
        </label>

        <label class="product-form-field product-form-field--wide">
          <span>Mô tả SEO (Meta Description)</span>
          <input id="adminProductMetaDesc" name="meta_description" class="admin-input" type="text" maxlength="500" placeholder="Mô tả ngắn gọn xuất hiện trên kết quả tìm kiếm">
        </label>

        <label class="product-form-field">
          <span>Trạng thái hiển thị</span>
          <select id="adminProductStatus" name="is_active" class="admin-select">
            <option value="1">Đang hiển thị</option>
            <option value="0">Tạm ẩn</option>
          </select>
        </label>

        <div class="product-form-field" style="justify-content:end;">
          <label style="display:inline-flex;align-items:center;gap:8px;padding:10px 0;font-weight:600;cursor:pointer;">
            <input id="adminProductFeatured" type="checkbox" name="is_featured" value="1">
            <span>Đánh dấu sản phẩm bán chạy (hiện ở Trang chủ)</span>
          </label>
        </div>

        <div class="product-form-field product-form-field--wide">
          <span>Ảnh sản phẩm <span id="productImageReqNote">*</span></span>
          <label id="productDropzone" class="product-dropzone">
            <input id="adminProductImage" name="image" type="file" accept="image/jpeg,image/png,image/webp">
            <span>Kéo thả ảnh vào đây hoặc <strong>chọn tệp</strong></span>
            <small>Định dạng JPG, PNG, WEBP • tối đa 5 MB (bắt buộc khi thêm mới, để trống khi sửa nếu giữ ảnh cũ)</small>
          </label>
          <img id="adminProductImagePreview" class="product-image-preview" src="<?= e(asset('assets/images/products/salad-garden-fresh.jpg')) ?>" alt="Ảnh xem trước sản phẩm" hidden>
        </div>
      </div>

      <div class="product-form-actions">
        <button id="productSubmitBtn" class="admin-btn admin-btn--primary" type="submit">Thêm sản phẩm</button>
        <button id="resetProductForm" class="admin-btn admin-btn--info" type="button">Làm mới biểu mẫu</button>
      </div>
    </form>
  </section>
</div>

<!-- ==================== TAB 2: QUẢN LÝ NGUYÊN LIỆU TỰ TRỘN SALAD ==================== -->
<div id="ingredientsPanel" class="products-admin-panel" role="tabpanel" aria-labelledby="ingredientsTab"<?= !$isProductsTab ? '' : ' hidden' ?>>
  <section class="admin-card" aria-labelledby="adminIngredientsListTitle">
    <h2 id="adminIngredientsListTitle" class="visually-hidden">Danh sách nguyên liệu</h2>

    <div class="admin-toolbar">
      <form class="admin-filter-form" action="<?= e(url('/admin/products')) ?>" method="get">
        <input type="hidden" name="tab" value="ingredients">
        <input
          class="admin-input"
          type="search"
          name="ing_keyword"
          value="<?= e($ingredientFilters['ing_keyword'] ?? '') ?>"
          placeholder="Tìm theo mã hoặc tên nguyên liệu..."
          aria-label="Tìm nguyên liệu"
        >
        <select class="admin-select" name="ing_group" aria-label="Lọc theo nhóm thành phần">
          <option value="">Tất cả nhóm</option>
          <?php foreach ($groupLabels as $gKey => $gLabel): ?>
            <option value="<?= e($gKey) ?>"<?= ($ingredientFilters['ing_group'] ?? '') === $gKey ? ' selected' : '' ?>><?= e($gLabel) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="admin-btn admin-btn--primary" type="submit">Lọc nguyên liệu</button>
        <?php if ($hasIngredientFilter): ?>
          <a class="admin-btn admin-btn--info" href="<?= e(url('/admin/products?tab=ingredients')) ?>">Đặt lại</a>
        <?php endif; ?>
      </form>
    </div>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th scope="col">Mã</th>
            <th scope="col">Nguyên liệu</th>
            <th scope="col">Nhóm</th>
            <th scope="col">Định lượng</th>
            <th scope="col">Giá thêm</th>
            <th scope="col">Kcal</th>
            <th scope="col">Trạng thái</th>
            <th scope="col">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($ingredients)): ?>
            <tr>
              <td colspan="8" style="text-align:center;padding:28px;color:var(--text-muted);">
                Không có nguyên liệu nào phù hợp với bộ lọc hiện tại.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($ingredients as $ing): ?>
              <?php
                $iid = (int) $ing['id'];
                $gType = (string) ($ing['group_type'] ?? 'base');
                $ingActive = (int) ($ing['is_active'] ?? 1) === 1;
              ?>
              <tr>
                <td><strong><?= e((string) $ing['ingredient_code']) ?></strong></td>
                <td><strong><?= e((string) $ing['name']) ?></strong></td>
                <td><span class="admin-badge admin-badge--info"><?= e($groupLabels[$gType] ?? $gType) ?></span></td>
                <td><?= (int) $ing['amount'] ?> <?= e((string) $ing['unit']) ?></td>
                <td><strong><?= e(format_vnd($ing['price'])) ?></strong></td>
                <td><?= (int) $ing['kcal'] ?> kcal</td>
                <td>
                  <?php if ($ingActive): ?>
                    <span class="admin-badge admin-badge--success">Đang dùng</span>
                  <?php else: ?>
                    <span class="admin-badge admin-badge--warning">Tạm ẩn</span>
                  <?php endif; ?>
                </td>
                <td>
                  <div class="admin-actions">
                    <button
                      type="button"
                      class="admin-btn admin-btn--info admin-btn--sm"
                      data-edit-ingredient
                      data-id="<?= $iid ?>"
                      data-code="<?= e((string) $ing['ingredient_code']) ?>"
                      data-name="<?= e((string) $ing['name']) ?>"
                      data-group="<?= e($gType) ?>"
                      data-amount="<?= (int) $ing['amount'] ?>"
                      data-unit="<?= e((string) $ing['unit']) ?>"
                      data-price="<?= (int) $ing['price'] ?>"
                      data-kcal="<?= (int) $ing['kcal'] ?>"
                      data-active="<?= $ingActive ? '1' : '0' ?>"
                    >Sửa</button>

                    <form action="<?= e(url('/admin/ingredients/' . $iid . '/delete')) ?>" method="post" style="margin:0;">
                      <?= csrf_field() ?>
                      <button
                        type="submit"
                        class="admin-btn admin-btn--danger admin-btn--sm"
                        data-confirm="Bạn có chắc chắn muốn xóa nguyên liệu '<?= e((string) $ing['name']) ?>' (<?= e((string) $ing['ingredient_code']) ?>)?"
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
  </section>

  <!-- Biểu mẫu Thêm / Sửa Nguyên liệu Tự trộn Salad -->
  <section id="ingredientEditor" class="admin-card product-editor-card" aria-labelledby="ingredientEditorTitle">
    <div class="product-editor-heading">
      <div>
        <p class="products-eyebrow">Công thức Build-Your-Own Salad</p>
        <h2 id="ingredientEditorTitle">Thêm nguyên liệu mới</h2>
      </div>
      <button id="cancelIngredientEdit" class="admin-btn admin-btn--info" type="button" hidden>Hủy chỉnh sửa</button>
    </div>

    <form id="adminIngredientForm" class="product-admin-form" action="<?= e(url('/admin/ingredients/store')) ?>" method="post" data-validate="true">
      <?= csrf_field() ?>

      <div class="product-form-grid">
        <label class="product-form-field">
          <span>Tên nguyên liệu *</span>
          <input id="adminIngredientName" name="name" class="admin-input" type="text" minlength="2" maxlength="150" required data-msg-required="Vui lòng nhập tên nguyên liệu.">
        </label>

        <label class="product-form-field">
          <span>Nhóm thành phần *</span>
          <select id="adminIngredientGroup" name="group_type" class="admin-select" required data-msg-required="Vui lòng chọn nhóm thành phần.">
            <option value="">Chọn nhóm</option>
            <option value="base">Base (Nền rau)</option>
            <option value="protein">Protein</option>
            <option value="topping">Topping</option>
            <option value="sauce">Sauce</option>
          </select>
        </label>

        <label class="product-form-field">
          <span>Định lượng *</span>
          <input id="adminIngredientAmount" name="amount" class="admin-input" type="number" min="1" step="1" required data-msg-required="Vui lòng nhập định lượng.">
        </label>

        <label class="product-form-field">
          <span>Đơn vị tính *</span>
          <input id="adminIngredientUnit" name="unit" class="admin-input" type="text" value="g" maxlength="30" placeholder="g, ml, quả (60g)..." required data-msg-required="Vui lòng nhập đơn vị tính.">
        </label>

        <label class="product-form-field">
          <span>Giá thêm (₫) *</span>
          <input id="adminIngredientPrice" name="price" class="admin-input" type="number" min="0" step="1000" required data-msg-required="Vui lòng nhập giá thêm.">
        </label>

        <label class="product-form-field">
          <span>Năng lượng (kcal) *</span>
          <input id="adminIngredientKcal" name="kcal" class="admin-input" type="number" min="0" step="1" required data-msg-required="Vui lòng nhập mức năng lượng.">
        </label>

        <label class="product-form-field">
          <span>Trạng thái</span>
          <select id="adminIngredientStatus" name="is_active" class="admin-select">
            <option value="1">Đang dùng</option>
            <option value="0">Tạm ẩn</option>
          </select>
        </label>
      </div>

      <div class="product-form-actions">
        <button id="ingredientSubmitBtn" class="admin-btn admin-btn--primary" type="submit">Thêm nguyên liệu</button>
        <button id="resetIngredientForm" class="admin-btn admin-btn--info" type="button">Làm mới biểu mẫu</button>
      </div>
    </form>
  </section>
</div>

<script>
(function () {
  'use strict';

  const productStoreUrl = <?= json_encode(url('/admin/products/store'), JSON_UNESCAPED_SLASHES) ?>;
  const productUpdateBase = <?= json_encode(url('/admin/products/'), JSON_UNESCAPED_SLASHES) ?>;
  const ingStoreUrl = <?= json_encode(url('/admin/ingredients/store'), JSON_UNESCAPED_SLASHES) ?>;
  const ingUpdateBase = <?= json_encode(url('/admin/ingredients/'), JSON_UNESCAPED_SLASHES) ?>;

  document.addEventListener('DOMContentLoaded', function () {
    // 1. Chuyển đổi 2 Tab (Sản phẩm / Nguyên liệu)
    const tabBtns = document.querySelectorAll('[data-products-tab]');
    const productsPanel = document.getElementById('productsPanel');
    const ingredientsPanel = document.getElementById('ingredientsPanel');

    function activateTab(tabName) {
      const isProducts = tabName !== 'ingredients';
      tabBtns.forEach(function (btn) {
        const active = btn.getAttribute('data-products-tab') === (isProducts ? 'products' : 'ingredients');
        btn.classList.toggle('is-active', active);
        btn.setAttribute('aria-selected', String(active));
      });
      if (productsPanel) productsPanel.hidden = !isProducts;
      if (ingredientsPanel) ingredientsPanel.hidden = isProducts;
    }

    tabBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        activateTab(btn.getAttribute('data-products-tab'));
      });
    });

    // 2. Quản lý Form Sản phẩm (Thêm / Sửa + Xem trước ảnh)
    const pForm = document.getElementById('adminProductForm');
    const pTitle = document.getElementById('productEditorTitle');
    const pSubmit = document.getElementById('productSubmitBtn');
    const pCancel = document.getElementById('cancelProductEdit');
    const pImgInput = document.getElementById('adminProductImage');
    const pImgPreview = document.getElementById('adminProductImagePreview');
    const pImgReqNote = document.getElementById('productImageReqNote');
    const pEditor = document.getElementById('productEditor');

    function resetProductToCreate() {
      pForm.action = productStoreUrl;
      pForm.reset();
      document.getElementById('adminProductStatus').value = '1';
      document.getElementById('adminProductFeatured').checked = false;
      pForm.querySelectorAll('[data-product-goal]').forEach(function (cb) { cb.checked = false; });
      if (pImgInput) pImgInput.value = '';
      if (pImgPreview) pImgPreview.hidden = true;
      if (pImgReqNote) pImgReqNote.hidden = false;
      if (pTitle) pTitle.textContent = 'Thêm sản phẩm mới';
      if (pSubmit) pSubmit.textContent = 'Thêm sản phẩm';
      if (pCancel) pCancel.hidden = true;
    }

    if (pImgInput && pImgPreview) {
      pImgInput.addEventListener('change', function () {
        const file = pImgInput.files && pImgInput.files[0];
        if (!file) return;
        pImgPreview.src = URL.createObjectURL(file);
        pImgPreview.hidden = false;
      });
    }

    document.querySelectorAll('[data-edit-product]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const d = btn.dataset;
        activateTab('products');
        pForm.action = productUpdateBase + d.id + '/update';
        document.getElementById('adminProductName').value = d.name || '';
        document.getElementById('adminProductFormCategory').value = d.categoryId || '';
        document.getElementById('adminProductPrice').value = d.price || '';
        document.getElementById('adminProductServing').value = d.serving || '';
        document.getElementById('adminProductKcal').value = d.kcal || '';
        document.getElementById('adminProductProtein').value = d.protein || '';
        document.getElementById('adminProductCarbs').value = d.carbs || '';
        document.getElementById('adminProductFat').value = d.fat || '';
        document.getElementById('adminProductDescription').value = d.description || '';
        document.getElementById('adminProductLongDesc').value = d.longDescription || '';
        document.getElementById('adminProductIngredients').value = d.ingredients || '';
        document.getElementById('adminProductSauces').value = d.sauceOptions || '';
        document.getElementById('adminProductMetaTitle').value = d.metaTitle || '';
        document.getElementById('adminProductMetaDesc').value = d.metaDescription || '';
        document.getElementById('adminProductSeo').value = d.metaKeywords || '';
        document.getElementById('adminProductStatus').value = d.active || '1';
        document.getElementById('adminProductFeatured').checked = d.featured === '1';

        const goalList = (d.goals || '').split(',').map(function (s) { return s.trim(); });
        pForm.querySelectorAll('[data-product-goal]').forEach(function (cb) {
          cb.checked = goalList.indexOf(cb.value) !== -1;
        });

        if (pImgInput) pImgInput.value = '';
        if (pImgPreview && d.img) {
          pImgPreview.src = d.img;
          pImgPreview.hidden = false;
        }
        if (pImgReqNote) pImgReqNote.hidden = true;
        if (pTitle) pTitle.textContent = 'Chỉnh sửa sản phẩm ' + (d.code || '') + ' — ' + (d.name || '');
        if (pSubmit) pSubmit.textContent = 'Lưu cập nhật sản phẩm';
        if (pCancel) pCancel.hidden = false;
        if (pEditor) pEditor.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    });

    const newProductBtn = document.getElementById('newProductButton');
    if (newProductBtn) {
      newProductBtn.addEventListener('click', function () {
        activateTab('products');
        resetProductToCreate();
        if (pEditor) pEditor.scrollIntoView({ behavior: 'smooth', block: 'start' });
        document.getElementById('adminProductName').focus();
      });
    }
    if (pCancel) pCancel.addEventListener('click', resetProductToCreate);
    const resetPBtn = document.getElementById('resetProductForm');
    if (resetPBtn) resetPBtn.addEventListener('click', resetProductToCreate);

    // 3. Quản lý Form Nguyên liệu Salad (Thêm / Sửa)
    const iForm = document.getElementById('adminIngredientForm');
    const iTitle = document.getElementById('ingredientEditorTitle');
    const iSubmit = document.getElementById('ingredientSubmitBtn');
    const iCancel = document.getElementById('cancelIngredientEdit');
    const iEditor = document.getElementById('ingredientEditor');

    function resetIngredientToCreate() {
      iForm.action = ingStoreUrl;
      iForm.reset();
      document.getElementById('adminIngredientUnit').value = 'g';
      document.getElementById('adminIngredientStatus').value = '1';
      if (iTitle) iTitle.textContent = 'Thêm nguyên liệu mới';
      if (iSubmit) iSubmit.textContent = 'Thêm nguyên liệu';
      if (iCancel) iCancel.hidden = true;
    }

    document.querySelectorAll('[data-edit-ingredient]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const d = btn.dataset;
        activateTab('ingredients');
        iForm.action = ingUpdateBase + d.id + '/update';
        document.getElementById('adminIngredientName').value = d.name || '';
        document.getElementById('adminIngredientGroup').value = d.group || '';
        document.getElementById('adminIngredientAmount').value = d.amount || '';
        document.getElementById('adminIngredientUnit').value = d.unit || 'g';
        document.getElementById('adminIngredientPrice').value = d.price || '0';
        document.getElementById('adminIngredientKcal').value = d.kcal || '0';
        document.getElementById('adminIngredientStatus').value = d.active || '1';
        if (iTitle) iTitle.textContent = 'Chỉnh sửa nguyên liệu ' + (d.code || '') + ' — ' + (d.name || '');
        if (iSubmit) iSubmit.textContent = 'Lưu cập nhật nguyên liệu';
        if (iCancel) iCancel.hidden = false;
        if (iEditor) iEditor.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    });

    const newIngBtn = document.getElementById('newIngredientButton');
    if (newIngBtn) {
      newIngBtn.addEventListener('click', function () {
        activateTab('ingredients');
        resetIngredientToCreate();
        if (iEditor) iEditor.scrollIntoView({ behavior: 'smooth', block: 'start' });
        document.getElementById('adminIngredientName').focus();
      });
    }
    if (iCancel) iCancel.addEventListener('click', resetIngredientToCreate);
    const resetIBtn = document.getElementById('resetIngredientForm');
    if (resetIBtn) resetIBtn.addEventListener('click', resetIngredientToCreate);
  });
})();
</script>