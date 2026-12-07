<?php
declare(strict_types=1);

class DashboardController extends Controller
{
    public function index(): void
    {
        AuthMiddleware::requireAdmin();
        $pdo = Database::getInstance();

        // 1. Thống kê đơn hàng & doanh thu hoàn thành
        $orderRow = $pdo->query(
            'SELECT
                COUNT(*) AS total_orders,
                SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) AS pending_orders,
                COALESCE(SUM(CASE WHEN status = "completed" THEN total ELSE 0 END), 0) AS completed_revenue
             FROM orders'
        )->fetch() ?: [];

        // 2. Thống kê sản phẩm & nguyên liệu Salad
        $totalProducts = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
        $activeProducts = (int) $pdo->query('SELECT COUNT(*) FROM products WHERE is_active = 1')->fetchColumn();
        $totalIngredients = (int) $pdo->query('SELECT COUNT(*) FROM salad_ingredients WHERE is_active = 1')->fetchColumn();

        // 3. Thống kê thành viên, liên hệ, bình luận & bài viết
        $totalMembers = (int) $pdo->query('SELECT COUNT(*) FROM users WHERE role = "member"')->fetchColumn();
        $unreadContacts = (int) $pdo->query('SELECT COUNT(*) FROM contacts WHERE status = "unread"')->fetchColumn();
        $pendingComments = (int) $pdo->query('SELECT COUNT(*) FROM comments WHERE status = "pending"')->fetchColumn();
        $publishedPosts = (int) $pdo->query('SELECT COUNT(*) FROM posts WHERE is_published = 1')->fetchColumn();

        // 4. 5 đơn hàng gần đây nhất
        $recentOrders = $pdo->query(
            'SELECT id, order_code, customer_name, customer_phone, total, status, created_at
             FROM orders
             ORDER BY created_at DESC, id DESC
             LIMIT 5'
        )->fetchAll();

        // 5. 5 liên hệ gần đây nhất
        $recentContacts = $pdo->query(
            'SELECT id, contact_code, name, subject, status, created_at
             FROM contacts
             ORDER BY CASE WHEN status = "unread" THEN 0 ELSE 1 END, created_at DESC, id DESC
             LIMIT 5'
        )->fetchAll();

        $this->view('admin/dashboard/index', [
            'pageTitle'          => 'Bảng điều khiển',
            'breadcrumb'         => 'Bảng điều khiển',
            'activeMenu'         => 'dashboard',
            'publicPreviewUrl'   => url('/'),
            'publicPreviewLabel' => 'Xem trang khách',
            'stats'              => [
                'total_orders'      => (int) ($orderRow['total_orders'] ?? 0),
                'pending_orders'    => (int) ($orderRow['pending_orders'] ?? 0),
                'completed_revenue' => (int) ($orderRow['completed_revenue'] ?? 0),
                'total_products'    => $totalProducts,
                'active_products'   => $activeProducts,
                'total_ingredients' => $totalIngredients,
                'total_members'     => $totalMembers,
                'unread_contacts'   => $unreadContacts,
                'pending_comments'  => $pendingComments,
                'published_posts'   => $publishedPosts,
            ],
            'recentOrders'       => $recentOrders,
            'recentContacts'     => $recentContacts,
        ], 'layouts/admin_layout');
    }
}