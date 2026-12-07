<?php
declare(strict_types=1);

class OrderController extends Controller
{
    public const DELIVERY_SLOTS = [
        '08:00–10:00',
        '10:00–12:00',
        '12:00–15:00',
        '15:00–18:00',
        '18:00–20:00',
    ];

    private CartModel $cartModel;
    private OrderModel $orderModel;
    private UserModel $userModel;

    public function __construct()
    {
        $this->cartModel = new CartModel();
        $this->orderModel = new OrderModel();
        $this->userModel = new UserModel();
    }

    public function showCheckout(): void
    {
        $summary = $this->cartModel->getCurrentCartSummary();
        if (empty($summary['items'])) {
            $this->flash('error', 'Giỏ hàng của bạn đang trống. Vui lòng chọn ít nhất 1 món trước khi thanh toán.');
            $this->redirect('/gio-hang');
        }

        $prefill = [
            'name'    => '',
            'phone'   => '',
            'email'   => '',
            'address' => '',
        ];

        $userId = AuthMiddleware::id();
        if ($userId !== null) {
            $user = $this->userModel->findById($userId);
            if ($user !== null) {
                $addressParts = array_filter([
                    trim((string) ($user['address_street'] ?? '')),
                    trim((string) ($user['address_ward'] ?? '')),
                    trim((string) ($user['address_city'] ?? '')),
                ]);
                $prefill = [
                    'name'    => (string) ($user['name'] ?? ''),
                    'phone'   => (string) ($user['phone'] ?? ''),
                    'email'   => (string) ($user['email'] ?? ''),
                    'address' => implode(', ', $addressParts),
                ];
            }
        }

        $this->view('client/cart/checkout', [
            'pageTitle'       => 'Thanh toán',
            'metaDescription' => 'Nhập thông tin nhận hàng, khung giờ giao tươi và thanh toán đơn hàng Công ty TNHH Verde Sana.',
            'metaKeywords'    => 'thanh toán Verde Sana, đặt giao salad, cold-pressed juice, smoothie, detox',
            'activeNav'       => '',
            'extraCss'        => ['assets/css/cart-orders.css'],
            'cartSummary'     => $summary,
            'cartBadgeCount'  => (int) $summary['item_count'],
            'prefill'         => $prefill,
            'deliverySlots'   => self::DELIVERY_SLOTS,
        ]);
    }

    public function placeOrder(): void
    {
        Csrf::requireValid(false, '/thanh-toan');

        $summary = $this->cartModel->getCurrentCartSummary();
        if (empty($summary['items'])) {
            $this->flash('error', 'Giỏ hàng hiện đang trống, không thể tạo đơn hàng.');
            $this->redirect('/gio-hang');
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $phone = preg_replace('/\s+/', '', trim((string) ($_POST['phone'] ?? ''))) ?? '';
        $email = trim((string) ($_POST['email'] ?? ''));
        $address = trim((string) ($_POST['address'] ?? ''));
        $deliverySlot = trim((string) ($_POST['delivery_slot'] ?? ''));
        $dietaryNote = trim((string) ($_POST['dietary_note'] ?? ''));
        $paymentMethod = trim((string) ($_POST['payment_method'] ?? ''));

        $this->setOldInput([
            'name'           => $name,
            'phone'          => $phone,
            'email'          => $email,
            'address'        => $address,
            'delivery_slot'  => $deliverySlot,
            'dietary_note'   => $dietaryNote,
            'payment_method' => $paymentMethod,
        ]);

        $validator = new Validator([
            'name'           => $name,
            'phone'          => $phone,
            'email'          => $email,
            'address'        => $address,
            'delivery_slot'  => $deliverySlot,
            'dietary_note'   => $dietaryNote,
            'payment_method' => $paymentMethod,
        ]);

        $validator
            ->required('name', 'Vui lòng nhập họ và tên người nhận.')
            ->minLength('name', 2, 'Họ và tên cần tối thiểu 2 ký tự.')
            ->maxLength('name', 100)
            ->required('phone', 'Vui lòng nhập số điện thoại nhận hàng.')
            ->phone('phone', 'Số điện thoại Việt Nam phải gồm 10 chữ số (bắt đầu bằng 0 hoặc +84).')
            ->required('email', 'Vui lòng nhập địa chỉ email nhận thông báo đơn hàng.')
            ->email('email', 'Định dạng email không hợp lệ.')
            ->maxLength('email', 150)
            ->required('address', 'Vui lòng nhập địa chỉ giao hàng chi tiết.')
            ->minLength('address', 8, 'Vui lòng nhập địa chỉ giao hàng đầy đủ hơn (tối thiểu 8 ký tự).')
            ->maxLength('address', 500)
            ->required('delivery_slot', 'Vui lòng chọn khung giờ giao tươi.')
            ->in('delivery_slot', self::DELIVERY_SLOTS, 'Khung giờ giao hàng không hợp lệ.')
            ->maxLength('dietary_note', 500, 'Ghi chú ăn kiêng không vượt quá 500 ký tự.')
            ->required('payment_method', 'Vui lòng chọn phương thức thanh toán.')
            ->in('payment_method', ['cod', 'bank_transfer'], 'Phương thức thanh toán không hợp lệ.');

        if ($validator->fails()) {
            $this->flash('error', (string) $validator->firstError());
            $this->redirect('/thanh-toan');
        }

        $userId = AuthMiddleware::id();

        try {
            $created = $this->orderModel->createFromCart($summary, [
                'name'           => $name,
                'phone'          => $phone,
                'email'          => $email,
                'address'        => $address,
                'delivery_slot'  => $deliverySlot,
                'dietary_note'   => $dietaryNote,
                'payment_method' => $paymentMethod,
            ], $userId);
        } catch (Throwable $e) {
            $this->flash('error', 'Không thể tạo đơn hàng lúc này. Vui lòng thử lại.');
            $this->redirect('/thanh-toan');
        }

        clear_old_input();

        $successText = 'Đặt hàng thành công! Mã đơn của bạn là ' . $created['order_code']
            . ' (Tổng thanh toán: ' . format_vnd($created['total']) . '). Verde Sana đang chờ xác nhận đơn.';
        $this->flash('success', $successText);

        if ($userId !== null) {
            $this->redirect('/tai-khoan/don-hang');
        }

        $this->redirect('/gio-hang');
    }

    public function myOrders(): void
    {
        AuthMiddleware::requireLogin();

        $userId = (int) AuthMiddleware::id();
        $user = $this->userModel->findById($userId);
        if ($user === null) {
            AuthMiddleware::logout();
            $this->redirect('/dang-nhap');
        }

        $status = trim((string) ($_GET['status'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 6;

        $initial = $this->orderModel->paginateByUser($userId, $status, $perPage, ($page - 1) * $perPage);
        $paginator = new Paginator($initial['total'], $perPage, $page);

        $orders = $initial['items'];
        if ($page !== $paginator->currentPage) {
            $reloaded = $this->orderModel->paginateByUser($userId, $status, $paginator->perPage, $paginator->offset);
            $orders = $reloaded['items'];
        }

        $this->view('member/my_orders', [
            'pageTitle'       => 'Lịch sử đơn hàng',
            'metaDescription' => 'Theo dõi trạng thái đơn hàng và tra cứu lịch sử mua sắm của thành viên Công ty TNHH Verde Sana.',
            'metaKeywords'    => 'đơn hàng của tôi Verde Sana, lịch sử đặt hàng, tài khoản thành viên',
            'activeNav'       => '',
            'extraCss'        => ['assets/css/cart-orders.css'],
            'user'            => $user,
            'orders'          => $orders,
            'selectedStatus'  => $status,
            'paginator'       => $paginator,
        ]);
    }
}