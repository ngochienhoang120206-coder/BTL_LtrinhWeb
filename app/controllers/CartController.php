<?php
declare(strict_types=1);

class CartController extends Controller
{
    private CartModel $cartModel;
    private ProductModel $productModel;
    private SaladIngredientModel $ingredientModel;

    public function __construct()
    {
        $this->cartModel = new CartModel();
        $this->productModel = new ProductModel();
        $this->ingredientModel = new SaladIngredientModel();
    }

    public function index(): void
    {
        $summary = $this->cartModel->getCurrentCartSummary();

        $this->view('client/cart/index', [
            'pageTitle'       => 'Giỏ hàng',
            'metaDescription' => 'Xem và cập nhật giỏ hàng Verde Sana gồm các món Salad tự trộn, Cold-Pressed Juice, Smoothie và Detox trước khi thanh toán.',
            'metaKeywords'    => 'giỏ hàng Verde Sana, salad tự trộn, nước ép lạnh, smoothie, detox',
            'activeNav'       => '',
            'extraCss'        => ['assets/css/cart-orders.css'],
            'cartSummary'     => $summary,
            'cartBadgeCount'  => (int) $summary['item_count'],
        ]);
    }

    public function add(): void
    {
        Csrf::requireValid(false, '/gio-hang');

        $itemType = trim((string) ($_POST['item_type'] ?? 'product'));
        $quantity = max(1, min(50, (int) ($_POST['quantity'] ?? 1)));
        $cart = $this->cartModel->getOrCreateActiveCart();
        $cartId = (int) $cart['id'];

        if ($itemType === 'product') {
            $productId = (int) ($_POST['product_id'] ?? 0);
            $product = $this->productModel->findById($productId);
            if ($product === null || (int) $product['is_active'] !== 1) {
                $this->flash('error', 'Sản phẩm không tồn tại hoặc hiện đã tạm ngưng bán.');
                $this->back('/san-pham');
            }

            $requestedVariant = trim((string) ($_POST['variant_label'] ?? ''));
            $unitPrice = (int) $product['price'];
            $finalVariant = (string) ($product['serving'] ?? '');

            if (!empty($product['variants']) && is_array($product['variants'])) {
                $matched = $product['variants'][0];
                foreach ($product['variants'] as $v) {
                    if ($requestedVariant !== '' && (string) ($v['label'] ?? '') === $requestedVariant) {
                        $matched = $v;
                        break;
                    }
                }
                $finalVariant = (string) ($matched['label'] ?? $finalVariant);
                $unitPrice = (int) ($matched['price'] ?? $unitPrice);
            }

            $this->cartModel->addItem($cartId, [
                'product_id'    => (int) $product['id'],
                'item_type'     => 'product',
                'name'          => (string) $product['name'],
                'variant_label' => $finalVariant,
                'unit_price'    => $unitPrice,
                'quantity'      => $quantity,
                'image'         => (string) ($product['image'] ?? ''),
                'custom_data'   => null,
            ]);

            $this->flash('success', 'Đã thêm "' . $product['name'] . '" vào giỏ hàng.');
            $this->back('/gio-hang');
        }

        if ($itemType === 'custom_salad') {
            $baseId = (int) ($_POST['base_id'] ?? 0);
            $proteinId = (int) ($_POST['protein_id'] ?? 0);
            $sauceId = (int) ($_POST['sauce_id'] ?? 0);
            $toppingIds = isset($_POST['topping_ids']) && is_array($_POST['topping_ids'])
                ? array_map('intval', $_POST['topping_ids'])
                : [];

            if ($baseId <= 0) {
                $this->flash('error', 'Vui lòng chọn ít nhất 1 loại nền rau (Base) cho tô Salad tự trộn.');
                $this->redirect('/tu-tron-salad');
            }

            $allIds = array_merge([$baseId, $proteinId, $sauceId], $toppingIds);
            $rows = $this->ingredientModel->findActiveByIds($allIds);

            $baseRow = null;
            $proteinRow = null;
            $sauceRow = null;
            $toppingNames = [];
            $unitPrice = 0;
            $totalKcal = 0;

            foreach ($rows as $row) {
                $rid = (int) $row['id'];
                $g = (string) $row['group_type'];

                if ($rid === $baseId && $g === 'base') {
                    $baseRow = $row;
                    $unitPrice += (int) $row['price'];
                    $totalKcal += (int) $row['kcal'];
                } elseif ($proteinId > 0 && $rid === $proteinId && $g === 'protein') {
                    $proteinRow = $row;
                    $unitPrice += (int) $row['price'];
                    $totalKcal += (int) $row['kcal'];
                } elseif ($sauceId > 0 && $rid === $sauceId && $g === 'sauce') {
                    $sauceRow = $row;
                    $unitPrice += (int) $row['price'];
                    $totalKcal += (int) $row['kcal'];
                } elseif ($g === 'topping' && in_array($rid, $toppingIds, true)) {
                    $toppingNames[] = (string) $row['name'];
                    $unitPrice += (int) $row['price'];
                    $totalKcal += (int) $row['kcal'];
                }
            }

            if ($baseRow === null) {
                $this->flash('error', 'Nền rau (Base) bạn chọn không hợp lệ hoặc đã tạm ẩn.');
                $this->redirect('/tu-tron-salad');
            }

            $customData = [
                'base'     => (string) $baseRow['name'],
                'protein'  => $proteinRow !== null ? (string) $proteinRow['name'] : '',
                'toppings' => implode(', ', $toppingNames),
                'sauce'    => $sauceRow !== null ? (string) $sauceRow['name'] : 'Không dùng Sauce',
                'kcal'     => $totalKcal,
            ];

            $this->cartModel->addItem($cartId, [
                'product_id'    => null,
                'item_type'     => 'custom_salad',
                'name'          => 'Salad tự trộn (' . $baseRow['name'] . ')',
                'variant_label' => null,
                'unit_price'    => $unitPrice,
                'quantity'      => $quantity,
                'image'         => 'assets/images/banners/home-salad-builder.jpg',
                'custom_data'   => $customData,
            ]);

            $this->flash('success', 'Đã thêm tô Salad tự trộn (' . format_vnd($unitPrice) . ' • ' . $totalKcal . ' kcal) vào giỏ hàng.');
            $this->redirect('/gio-hang');
        }

        if ($itemType === 'detox_plan') {
            $planCode = trim((string) ($_POST['plan_code'] ?? ''));
            $selectedPlan = null;
            foreach (SaladBuilderController::DETOX_PLANS as $plan) {
                if ($plan['code'] === $planCode) {
                    $selectedPlan = $plan;
                    break;
                }
            }

            if ($selectedPlan === null) {
                $this->flash('error', 'Gói Detox không hợp lệ.');
                $this->redirect('/tu-tron-salad');
            }

            $this->cartModel->addItem($cartId, [
                'product_id'    => null,
                'item_type'     => 'detox_plan',
                'name'          => $selectedPlan['name'],
                'variant_label' => 'Liệu trình chuẩn ép lạnh',
                'unit_price'    => (int) $selectedPlan['price'],
                'quantity'      => $quantity,
                'image'         => (string) $selectedPlan['image'],
                'custom_data'   => ['plan_code' => $selectedPlan['code']],
            ]);

            $this->flash('success', 'Đã thêm "' . $selectedPlan['name'] . '" vào giỏ hàng.');
            $this->redirect('/gio-hang');
        }

        $this->flash('error', 'Loại sản phẩm thêm vào giỏ hàng không hợp lệ.');
        $this->redirect('/san-pham');
    }

    public function update(): void
    {
        Csrf::requireValid(false, '/gio-hang');

        $cart = $this->cartModel->findCurrentActiveCart();
        if ($cart === null) {
            $this->redirect('/gio-hang');
        }

        $itemId = (int) ($_POST['item_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);

        if ($itemId > 0) {
            $this->cartModel->updateItemQuantity((int) $cart['id'], $itemId, $quantity);
            $this->flash('success', $quantity <= 0 ? 'Đã xóa món khỏi giỏ hàng.' : 'Đã cập nhật số lượng món trong giỏ.');
        }

        $this->redirect('/gio-hang');
    }

    public function remove(): void
    {
        Csrf::requireValid(false, '/gio-hang');

        $cart = $this->cartModel->findCurrentActiveCart();
        if ($cart !== null) {
            $itemId = (int) ($_POST['item_id'] ?? 0);
            if ($itemId > 0) {
                $this->cartModel->removeItem((int) $cart['id'], $itemId);
                $this->flash('success', 'Đã xóa món khỏi giỏ hàng.');
            }
        }

        $this->redirect('/gio-hang');
    }

    public function clear(): void
    {
        Csrf::requireValid(false, '/gio-hang');

        $cart = $this->cartModel->findCurrentActiveCart();
        if ($cart !== null) {
            $this->cartModel->clearCart((int) $cart['id']);
            $this->flash('success', 'Đã làm trống giỏ hàng của bạn.');
        }

        $this->redirect('/gio-hang');
    }
}