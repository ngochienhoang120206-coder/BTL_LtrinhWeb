<?php
declare(strict_types=1);

class HomeController extends Controller
{
    public function index(): void
    {
        $pdo = Database::getInstance();
        $settingModel = new SettingModel();
        $settings = SettingModel::getSettings();

        $banners = $settingModel->getActiveBanners();

        $categories = $pdo->query(
            'SELECT * FROM categories ORDER BY sort_order ASC, id ASC'
        )->fetchAll();

        $featuredProducts = $pdo->query(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.is_active = 1
             ORDER BY p.is_featured DESC, p.id ASC
             LIMIT 3'
        )->fetchAll();

        $latestPosts = $pdo->query(
            'SELECT id, post_code, title, slug, category, summary, cover_image, created_at
             FROM posts
             WHERE is_published = 1
             ORDER BY is_featured DESC, created_at DESC, id DESC
             LIMIT 3'
        )->fetchAll();

        $this->view('client/home/index', [
            'pageTitle'        => 'Trang chủ',
            'metaDescription'  => (string) ($settings['short_intro'] ?? 'Verde Sana mang đến các lựa chọn Salad trộn theo ý thích, nước ép lạnh Cold-Pressed Juice, Smoothie và Detox từ nguyên liệu tươi mỗi ngày.'),
            'metaKeywords'     => 'Verde Sana, salad tự trộn, build-your-own salad, nước ép lạnh, cold-pressed juice, smoothie, detox',
            'activeNav'        => 'home',
            'extraCss'         => ['assets/css/home-contact.css'],
            'settings'         => $settings,
            'banners'          => $banners,
            'categories'       => $categories,
            'featuredProducts' => $featuredProducts,
            'latestPosts'      => $latestPosts,
        ]);
    }
}