<?php
declare(strict_types=1);

class SaladBuilderController extends Controller
{
    public const DETOX_PLANS = [
        [
            'code'        => 'detox-1-day',
            'name'        => 'Gói Detox 1 ngày',
            'description' => 'Bộ 4 chai Cold-Pressed & Detox theo thực đơn ngày, phù hợp trải nghiệm làm mới thực đơn.',
            'price'       => 199000,
            'image'       => 'assets/images/products/detox-combo-1-ngay.jpg',
        ],
        [
            'code'        => 'detox-3-day',
            'name'        => 'Gói Detox 3 ngày',
            'description' => '12 chai ép lạnh giao tươi mỗi sáng, phối hợp hài hòa giữa nhóm rau xanh và trái cây thanh nhẹ.',
            'price'       => 549000,
            'image'       => 'assets/images/products/detox-combo-3-ngay.jpg',
        ],
        [
            'code'        => 'detox-7-day',
            'name'        => 'Gói Detox 7 ngày',
            'description' => '28 chai ép lạnh trọn tuần kèm gợi ý khung giờ dùng và hướng dẫn bảo quản chuỗi lạnh 2–5°C.',
            'price'       => 1199000,
            'image'       => 'assets/images/products/detox-combo-7-ngay.jpg',
        ],
    ];

    public function index(): void
    {
        $ingredientModel = new SaladIngredientModel();
        $groups = $ingredientModel->getActiveGrouped();

        $this->view('client/salad_builder/index', [
            'pageTitle'       => 'Tự trộn Salad & Bảng giá',
            'metaDescription' => 'Tự phối tô Salad Verde Sana theo 4 nhóm Base, Protein, Topping, Sauce với bảng giá, định lượng và năng lượng minh bạch cùng bảng giá 3 gói Detox.',
            'metaKeywords'    => 'tự trộn salad Verde Sana, build-your-own salad, bảng giá salad, gói detox 1 3 7 ngày',
            'activeNav'       => 'salad-builder',
            'extraCss'        => ['assets/css/products.css'],
            'groups'          => $groups,
            'detoxPlans'      => self::DETOX_PLANS,
        ]);
    }
}