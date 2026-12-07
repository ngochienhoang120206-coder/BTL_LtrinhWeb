<?php
declare(strict_types=1);

class OrderAdminController extends Controller
{
    private OrderModel $orderModel;
    private CartModel $cartModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->cartModel = new CartModel();
    }

    public function index(): void
    {
        AuthMiddleware::requireAdmin();

        $activeTab = ($_GET['tab'] ?? 'orders') === 'carts' ? 'carts' : 'orders';
        $requestedPage = max(1, (int) ($_GET['page'] ?? 1));

        // 1. Lọc & phân trang Đơn hàng
        $orderFilters = [
            'keyword' => trim((string) ($_GET['keyword'] ?? '')),
            'status'  => trim((string) ($_GET['status'] ?? '')),
        ];
        $orderPage = $activeTab === 'orders' ? $requestedPage : 1;

        $orderInitial = $this->orderModel->paginateAdmin(
            $orderFilters,
            ADMIN_PER_PAGE,
            ($orderPage - 1) * ADMIN_PER_PAGE
        );
        $orderPaginator = new Paginator($orderInitial['total'], ADMIN_PER_PAGE, $orderPage);
        $orders = $orderInitial['items'];
        if ($orderPage !== $orderPaginator->currentPage) {
            $reloaded = $this->orderModel->paginateAdmin(
                $orderFilters,
                $orderPaginator->perPage,
                $orderPaginator->offset
            );
            $orders = $reloaded['items'];
        }

        // 2. Lọc & phân trang Giỏ hàng
        $cartFilters = [
            'cart_keyword' => trim((string) ($_GET['cart_keyword'] ?? '')),
            'cart_status'  => trim((string) ($_GET['cart_status'] ?? '')),
        ];
        $cartPage = $activeTab === 'carts' ? $requestedPage : 1;

        $cartInitial = $this->cartModel->paginateAdmin(
            $cartFilters,
            ADMIN_PER_PAGE,
            ($cartPage - 1) * ADMIN_PER_PAGE
        );
        $cartPaginator = new Paginator($cartInitial['total'], ADMIN_PER_PAGE, $cartPage);
        $carts = $cartInitial['items'];
        if ($cartPage !== $cartPaginator->currentPage) {
            $reloaded = $this->cartModel->paginateAdmin(
                $cartFilters,
                $cartPaginator->perPage,
                $cartPaginator->offset
            );
            $carts = $reloaded['items'];
        }

        // 3. Thống kê nhanh đơn hàng & doanh thu hoàn thành
        $statsRow = Database::getInstance()->query(
            'SELECT
                COUNT(*) AS total_orders,
                SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) AS pending_orders,
                SUM(CASE WHEN status IN ("preparing", "delivering") THEN 1 ELSE 0 END) AS processing_orders,
                COALESCE(SUM(CASE WHEN status = "completed" THEN total ELSE 0 END), 0) AS completed_revenue
             FROM orders'
        )->fetch() ?: [];

        $this->view('admin/orders/index', [
            'pageTitle'          => 'Giỏ hàng & Đơn hàng',
            'breadcrumb'         => 'Giỏ hàng & Đơn hàng',
            'activeMenu'         => 'orders',
            'extraCss'           => ['assets/css/cart-orders.css'],
            'publicPreviewUrl'   => url('/gio-hang'),
            'publicPreviewLabel' => 'Xem giỏ hàng khách',
            'activeTab'          => $activeTab,
            'orders'             => $orders,
            'orderFilters'       => $orderFilters,
            'orderPaginator'     => $orderPaginator,
            'carts'              => $carts,
            'cartFilters'        => $cartFilters,
            'cartPaginator'      => $cartPaginator,
            'orderStats'         => [
                'total_orders'      => (int) ($statsRow['total_orders'] ?? 0),
                'pending_orders'    => (int) ($statsRow['pending_orders'] ?? 0),
                'processing_orders' => (int) ($statsRow['processing_orders'] ?? 0),
                'completed_revenue' => (int) ($statsRow['completed_revenue'] ?? 0),
            ],
        ], 'layouts/admin_layout');
    }

    public function updateStatus(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/orders');

        $orderId = (int) $id;
        $order = $this->orderModel->findById($orderId);
        if ($order === null) {
            $this->flash('error', 'Không tìm thấy đơn hàng cần cập nhật trạng thái.');
            $this->redirect('/admin/orders');
        }

        $newStatus = trim((string) ($_POST['status'] ?? ''));
        if (!isset(OrderModel::STATUS_META[$newStatus])) {
            $this->flash('error', 'Trạng thái đơn hàng không hợp lệ.');
            $this->redirect('/admin/orders');
        }

        $this->orderModel->updateStatus($orderId, $newStatus);
        $statusLabel = OrderModel::STATUS_META[$newStatus]['label'];

        $this->flash(
            'success',
            'Đã cập nhật trạng thái đơn hàng ' . $order['order_code'] . ' sang "' . $statusLabel . '".'
        );
        $this->redirect('/admin/orders');
    }

    public function updateCartStatus(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/orders?tab=carts');

        $cartId = (int) $id;
        $stmt = Database::getInstance()->prepare('SELECT id, cart_code FROM carts WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $cartId]);
        $cart = $stmt->fetch();

        if (!is_array($cart)) {
            $this->flash('error', 'Không tìm thấy giỏ hàng cần cập nhật.');
            $this->redirect('/admin/orders?tab=carts');
        }

        $statusLabels = [
            'active'    => 'Đang mua',
            'ordered'   => 'Đã đặt hàng',
            'abandoned' => 'Bỏ quên',
        ];
        $newStatus = trim((string) ($_POST['status'] ?? ''));
        if (!isset($statusLabels[$newStatus])) {
            $this->flash('error', 'Trạng thái giỏ hàng không hợp lệ.');
            $this->redirect('/admin/orders?tab=carts');
        }

        $this->cartModel->updateStatus($cartId, $newStatus);

        $this->flash(
            'success',
            'Đã chuyển giỏ hàng ' . $cart['cart_code'] . ' sang trạng thái "' . $statusLabels[$newStatus] . '".'
        );
        $this->redirect('/admin/orders?tab=carts');
    }
}