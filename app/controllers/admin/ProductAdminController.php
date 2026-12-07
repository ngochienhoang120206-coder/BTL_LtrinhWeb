<?php
declare(strict_types=1);

class ProductAdminController extends Controller
{
    private ProductModel $productModel;
    private SaladIngredientModel $ingredientModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->ingredientModel = new SaladIngredientModel();
    }

    public function index(): void
    {
        AuthMiddleware::requireAdmin();

        $activeTab = ($_GET['tab'] ?? 'products') === 'ingredients' ? 'ingredients' : 'products';

        // 1. Lọc & phân trang Sản phẩm
        $productFilters = [
            'keyword'  => trim((string) ($_GET['keyword'] ?? '')),
            'category' => trim((string) ($_GET['category'] ?? '')),
            'status'   => trim((string) ($_GET['status'] ?? '')),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $initial = $this->productModel->paginate($productFilters, ADMIN_PER_PAGE, ($page - 1) * ADMIN_PER_PAGE, false);
        $paginator = new Paginator($initial['total'], ADMIN_PER_PAGE, $page);

        $products = $initial['items'];
        if ($page !== $paginator->currentPage) {
            $reloaded = $this->productModel->paginate($productFilters, $paginator->perPage, $paginator->offset, false);
            $products = $reloaded['items'];
        }

        // 2. Lọc danh sách Nguyên liệu Tự trộn Salad
        $ingredientGroup = trim((string) ($_GET['ing_group'] ?? ''));
        $ingredientKeyword = trim((string) ($_GET['ing_keyword'] ?? ''));
        $ingredients = $this->ingredientModel->getAll(
            $ingredientGroup !== '' ? $ingredientGroup : null,
            $ingredientKeyword
        );

        $categories = $this->productModel->getCategories();

        $this->view('admin/products/index', [
            'pageTitle'          => 'Sản phẩm & Bảng giá',
            'breadcrumb'         => 'Sản phẩm & Bảng giá',
            'activeMenu'         => 'products',
            'extraCss'           => ['assets/css/products.css'],
            'publicPreviewUrl'   => url('/san-pham'),
            'publicPreviewLabel' => 'Xem thực đơn khách',
            'activeTab'          => $activeTab,
            'categories'         => $categories,
            'products'           => $products,
            'productFilters'     => $productFilters,
            'paginator'          => $paginator,
            'ingredients'        => $ingredients,
            'ingredientFilters'  => [
                'ing_group'   => $ingredientGroup,
                'ing_keyword' => $ingredientKeyword,
            ],
        ], 'layouts/admin_layout');
    }

    public function store(): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/products');

        $payload = $this->validateProductPayload($_POST);
        if (!$payload['ok']) {
            $this->flash('error', (string) $payload['error']);
            $this->redirect('/admin/products#productEditor');
        }

        $upload = Uploader::uploadImage($_FILES['image'] ?? [], 'products', 5 * 1024 * 1024, false);
        if (!$upload['ok']) {
            $this->flash('error', (string) ($upload['error'] ?? 'Vui lòng chọn ảnh cho sản phẩm mới.'));
            $this->redirect('/admin/products#productEditor');
        }

        $data = $payload['data'];
        $data['slug'] = $this->productModel->generateUniqueSlug($data['name']);
        $data['image'] = (string) $upload['path'];

        $this->productModel->create($data);
        $this->flash('success', 'Đã thêm sản phẩm "' . $data['name'] . '" thành công.');
        $this->redirect('/admin/products');
    }

    public function update(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/products');

        $productId = (int) $id;
        $existing = $this->productModel->findById($productId);
        if ($existing === null) {
            $this->flash('error', 'Không tìm thấy sản phẩm cần chỉnh sửa.');
            $this->redirect('/admin/products');
        }

        $payload = $this->validateProductPayload($_POST);
        if (!$payload['ok']) {
            $this->flash('error', (string) $payload['error']);
            $this->redirect('/admin/products#productEditor');
        }

        $imagePath = (string) ($existing['image'] ?? '');
        $file = $_FILES['image'] ?? null;
        if (is_array($file) && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $upload = Uploader::uploadImage($file, 'products', 5 * 1024 * 1024, false);
            if (!$upload['ok']) {
                $this->flash('error', (string) ($upload['error'] ?? 'Không thể tải ảnh sản phẩm mới lên.'));
                $this->redirect('/admin/products#productEditor');
            }
            Uploader::delete($imagePath);
            $imagePath = (string) $upload['path'];
        }

        $data = $payload['data'];
        $data['slug'] = $this->productModel->generateUniqueSlug(
            $data['name'],
            $data['name'] === (string) $existing['name'] ? (string) $existing['slug'] : null,
            $productId
        );
        $data['image'] = $imagePath;
        $data['variants_json'] = $existing['variants_json'] ?? null;

        $this->productModel->update($productId, $data);
        $this->flash('success', 'Đã cập nhật sản phẩm ' . $existing['product_code'] . ' (' . $data['name'] . ').');
        $this->redirect('/admin/products');
    }

    public function delete(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/products');

        $productId = (int) $id;
        $existing = $this->productModel->findById($productId);
        if ($existing === null) {
            $this->flash('error', 'Không tìm thấy sản phẩm cần xóa.');
            $this->redirect('/admin/products');
        }

        $this->productModel->delete($productId);
        Uploader::delete((string) ($existing['image'] ?? ''));

        $this->flash('success', 'Đã xóa sản phẩm ' . $existing['product_code'] . ' (' . $existing['name'] . ').');
        $this->redirect('/admin/products');
    }

    public function storeIngredient(): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/products?tab=ingredients');

        $payload = $this->validateIngredientPayload($_POST);
        if (!$payload['ok']) {
            $this->flash('error', (string) $payload['error']);
            $this->redirect('/admin/products?tab=ingredients#ingredientEditor');
        }

        $this->ingredientModel->create($payload['data']);
        $this->flash('success', 'Đã thêm nguyên liệu "' . $payload['data']['name'] . '" vào bảng giá Tự trộn Salad.');
        $this->redirect('/admin/products?tab=ingredients');
    }

    public function updateIngredient(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/products?tab=ingredients');

        $ingId = (int) $id;
        $existing = $this->ingredientModel->findById($ingId);
        if ($existing === null) {
            $this->flash('error', 'Không tìm thấy nguyên liệu cần chỉnh sửa.');
            $this->redirect('/admin/products?tab=ingredients');
        }

        $payload = $this->validateIngredientPayload($_POST);
        if (!$payload['ok']) {
            $this->flash('error', (string) $payload['error']);
            $this->redirect('/admin/products?tab=ingredients#ingredientEditor');
        }

        $this->ingredientModel->update($ingId, $payload['data']);
        $this->flash('success', 'Đã cập nhật nguyên liệu ' . $existing['ingredient_code'] . ' (' . $payload['data']['name'] . ').');
        $this->redirect('/admin/products?tab=ingredients');
    }

    public function deleteIngredient(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/products?tab=ingredients');

        $ingId = (int) $id;
        $existing = $this->ingredientModel->findById($ingId);
        if ($existing === null) {
            $this->flash('error', 'Không tìm thấy nguyên liệu cần xóa.');
            $this->redirect('/admin/products?tab=ingredients');
        }

        $this->ingredientModel->delete($ingId);
        $this->flash('success', 'Đã xóa nguyên liệu ' . $existing['ingredient_code'] . ' (' . $existing['name'] . ').');
        $this->redirect('/admin/products?tab=ingredients');
    }

    /** @return array{ok: bool, data?: array, error?: string} */
    private function validateProductPayload(array $post): array
    {
        $name = trim((string) ($post['name'] ?? ''));
        $categoryId = trim((string) ($post['category_id'] ?? ''));
        $price = trim((string) ($post['price'] ?? ''));
        $serving = trim((string) ($post['serving'] ?? ''));
        $kcal = trim((string) ($post['kcal'] ?? ''));
        $protein = trim((string) ($post['protein'] ?? ''));
        $carbs = trim((string) ($post['carbs'] ?? ''));
        $fat = trim((string) ($post['fat'] ?? ''));
        $description = trim((string) ($post['description'] ?? ''));
        $longDescription = trim((string) ($post['long_description'] ?? ''));
        $ingredients = trim((string) ($post['ingredients'] ?? ''));
        $sauceOptions = trim((string) ($post['sauce_options'] ?? ''));
        $metaTitle = trim((string) ($post['meta_title'] ?? ''));
        $metaDescription = trim((string) ($post['meta_description'] ?? ''));
        $metaKeywords = trim((string) ($post['meta_keywords'] ?? ''));
        $isFeatured = !empty($post['is_featured']) ? 1 : 0;
        $isActive = (string) ($post['is_active'] ?? '1') === '0' ? 0 : 1;

        $selectedGoals = [];
        if (isset($post['goals']) && is_array($post['goals'])) {
            foreach ($post['goals'] as $g) {
                $g = trim((string) $g);
                if (in_array($g, ['light', 'protein', 'energy', 'detox'], true)) {
                    $selectedGoals[] = $g;
                }
            }
        }

        $validator = new Validator([
            'name'             => $name,
            'category_id'      => $categoryId,
            'price'            => $price,
            'kcal'             => $kcal,
            'protein'          => $protein,
            'carbs'            => $carbs,
            'fat'              => $fat,
            'description'      => $description,
            'meta_title'       => $metaTitle,
            'meta_description' => $metaDescription,
            'meta_keywords'    => $metaKeywords,
        ]);

        $validator
            ->required('name', 'Vui lòng nhập tên sản phẩm.')
            ->minLength('name', 2, 'Tên sản phẩm cần tối thiểu 2 ký tự.')
            ->maxLength('name', 150)
            ->required('category_id', 'Vui lòng chọn danh mục sản phẩm.')
            ->numeric('category_id', 1, 999, 'Danh mục sản phẩm không hợp lệ.')
            ->required('price', 'Vui lòng nhập giá bán sản phẩm.')
            ->numeric('price', 1000, 50000000, 'Giá bán phải từ 1.000₫ trở lên.')
            ->numeric('kcal', 0, 5000, 'Năng lượng (kcal) không hợp lệ.')
            ->numeric('protein', 0, 500, 'Chỉ số Protein không hợp lệ.')
            ->numeric('carbs', 0, 500, 'Chỉ số Carb không hợp lệ.')
            ->numeric('fat', 0, 500, 'Chỉ số Fat không hợp lệ.')
            ->required('description', 'Vui lòng nhập mô tả ngắn sản phẩm.')
            ->maxLength('description', 500)
            ->maxLength('meta_title', 255)
            ->maxLength('meta_description', 500)
            ->maxLength('meta_keywords', 255);

        if ($validator->fails()) {
            return ['ok' => false, 'error' => (string) $validator->firstError()];
        }

        return [
            'ok'   => true,
            'data' => [
                'category_id'      => (int) $categoryId,
                'name'             => $name,
                'description'      => $description,
                'long_description' => $longDescription,
                'ingredients'      => $ingredients,
                'sauce_options'    => $sauceOptions,
                'serving'          => $serving,
                'goals'            => implode(',', array_unique($selectedGoals)),
                'price'            => (int) $price,
                'kcal'             => $kcal !== '' ? (int) $kcal : null,
                'protein'          => $protein !== '' ? (float) $protein : null,
                'carbs'            => $carbs !== '' ? (float) $carbs : null,
                'fat'              => $fat !== '' ? (float) $fat : null,
                'meta_title'       => $metaTitle !== '' ? $metaTitle : ($name . ' — Verde Sana'),
                'meta_description' => $metaDescription !== '' ? $metaDescription : $description,
                'meta_keywords'    => $metaKeywords,
                'is_featured'      => $isFeatured,
                'is_active'        => $isActive,
            ],
        ];
    }

    /** @return array{ok: bool, data?: array, error?: string} */
    private function validateIngredientPayload(array $post): array
    {
        $name = trim((string) ($post['name'] ?? ''));
        $groupType = trim((string) ($post['group_type'] ?? ''));
        $amount = trim((string) ($post['amount'] ?? ''));
        $unit = trim((string) ($post['unit'] ?? 'g'));
        $price = trim((string) ($post['price'] ?? ''));
        $kcal = trim((string) ($post['kcal'] ?? ''));
        $isActive = (string) ($post['is_active'] ?? '1') === '0' ? 0 : 1;

        $validator = new Validator([
            'name'       => $name,
            'group_type' => $groupType,
            'amount'     => $amount,
            'unit'       => $unit,
            'price'      => $price,
            'kcal'       => $kcal,
        ]);

        $validator
            ->required('name', 'Vui lòng nhập tên nguyên liệu.')
            ->minLength('name', 2, 'Tên nguyên liệu cần tối thiểu 2 ký tự.')
            ->maxLength('name', 150)
            ->required('group_type', 'Vui lòng chọn nhóm thành phần.')
            ->in('group_type', ['base', 'protein', 'topping', 'sauce'], 'Nhóm thành phần không hợp lệ.')
            ->required('amount', 'Vui lòng nhập định lượng.')
            ->numeric('amount', 1, 2000, 'Định lượng phải là số nguyên dương.')
            ->required('unit', 'Vui lòng nhập đơn vị tính (g, ml...).')
            ->maxLength('unit', 30)
            ->required('price', 'Vui lòng nhập giá thêm.')
            ->numeric('price', 0, 1000000, 'Giá nguyên liệu không hợp lệ.')
            ->required('kcal', 'Vui lòng nhập năng lượng (kcal).')
            ->numeric('kcal', 0, 2000, 'Năng lượng (kcal) không hợp lệ.');

        if ($validator->fails()) {
            return ['ok' => false, 'error' => (string) $validator->firstError()];
        }

        return [
            'ok'   => true,
            'data' => [
                'name'       => $name,
                'group_type' => $groupType,
                'amount'     => (int) $amount,
                'unit'       => $unit,
                'price'      => (int) $price,
                'kcal'       => (int) $kcal,
                'is_active'  => $isActive,
            ],
        ];
    }
}