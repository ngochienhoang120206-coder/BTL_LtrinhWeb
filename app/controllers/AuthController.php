<?php
declare(strict_types=1);

class AuthController extends Controller
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function showLogin(): void
    {
        AuthMiddleware::requireGuest();

        $this->view('auth/login', [
            'pageTitle'       => 'Đăng nhập',
            'metaDescription' => 'Đăng nhập tài khoản thành viên Công ty TNHH Verde Sana để đặt Build-Your-Own Salad, Cold-Pressed Juice và theo dõi lịch sử đơn hàng.',
            'metaKeywords'    => 'đăng nhập Verde Sana, tài khoản thành viên, salad tự trộn, nước ép lạnh',
            'activeNav'       => '',
            'extraCss'        => ['assets/css/auth.css'],
        ]);
    }

    public function login(): void
    {
        AuthMiddleware::requireGuest();
        Csrf::requireValid(false, '/dang-nhap');

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $remember = !empty($_POST['remember']);

        $this->setOldInput(['email' => $email, 'remember' => $remember ? '1' : '']);

        $validator = new Validator($_POST);
        $validator
            ->required('email', 'Vui lòng nhập email.')
            ->email('email', 'Định dạng email không hợp lệ.')
            ->required('password', 'Vui lòng nhập mật khẩu.');

        if ($validator->fails()) {
            $this->flash('error', (string) $validator->firstError());
            $this->redirect('/dang-nhap');
        }

        $user = $this->userModel->findByEmail($email);
        if ($user === null || !password_verify($password, (string) $user['password_hash'])) {
            $this->flash('error', 'Email hoặc mật khẩu chưa chính xác. Vui lòng kiểm tra lại.');
            $this->redirect('/dang-nhap');
        }

        if ((int) $user['is_locked'] === 1) {
            $this->flash('error', 'Tài khoản của bạn hiện đang bị khóa. Vui lòng liên hệ Verde Sana để được hỗ trợ.');
            $this->redirect('/dang-nhap');
        }

        AuthMiddleware::login($user);

        // Nếu chọn "Ghi nhớ đăng nhập", kéo dài cookie phiên 7 ngày
        if ($remember && session_id() !== '') {
            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || ((int) ($_SERVER['SERVER_PORT'] ?? 80) === 443);
            setcookie(session_name(), session_id(), [
                'expires'  => time() + 60 * 60 * 24 * 7,
                'path'     => '/',
                'secure'   => $isHttps,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        $intended = $_SESSION['_intended_url'] ?? '';
        unset($_SESSION['_intended_url']);

        $this->flash('success', 'Đăng nhập thành công! Chào mừng ' . $user['name'] . ' quay trở lại.');

        if ($intended !== '' && str_starts_with($intended, '/') && !str_starts_with($intended, '//')) {
            $this->redirect($intended);
        }

        $this->redirect(($user['role'] ?? 'member') === 'admin' ? '/admin' : '/tai-khoan/ho-so');
    }

    public function showRegister(): void
    {
        AuthMiddleware::requireGuest();

        $this->view('auth/register', [
            'pageTitle'       => 'Đăng ký tài khoản',
            'metaDescription' => 'Đăng ký tài khoản thành viên Công ty TNHH Verde Sana để trải nghiệm Build-Your-Own Salad, nước ép lạnh và quản lý đơn hàng tiện lợi.',
            'metaKeywords'    => 'đăng ký Verde Sana, tạo tài khoản thành viên, salad tự trộn, cold-pressed juice',
            'activeNav'       => '',
            'extraCss'        => ['assets/css/auth.css'],
        ]);
    }

    public function register(): void
    {
        AuthMiddleware::requireGuest();
        Csrf::requireValid(false, '/dang-ky');

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = preg_replace('/\s+/', '', trim((string) ($_POST['phone'] ?? ''))) ?? '';
        $password = (string) ($_POST['password'] ?? '');
        $termsAccepted = !empty($_POST['terms']);

        $this->setOldInput([
            'name'  => $name,
            'email' => $email,
            'phone' => $phone,
        ]);

        $validator = new Validator(array_merge($_POST, ['phone' => $phone]));
        $validator
            ->required('name', 'Vui lòng nhập họ và tên.')
            ->minLength('name', 2, 'Họ và tên phải có tối thiểu 2 ký tự.')
            ->maxLength('name', 100, 'Họ và tên không vượt quá 100 ký tự.')
            ->required('email', 'Vui lòng nhập email.')
            ->email('email', 'Định dạng email không hợp lệ.')
            ->required('phone', 'Vui lòng nhập số điện thoại.')
            ->phone('phone', 'Số điện thoại Việt Nam phải gồm 10 chữ số (bắt đầu bằng 0 hoặc +84).')
            ->required('password', 'Vui lòng tạo mật khẩu.')
            ->minLength('password', 8, 'Mật khẩu phải có tối thiểu 8 ký tự.')
            ->required('password_confirmation', 'Vui lòng xác nhận mật khẩu.')
            ->match('password_confirmation', 'password', 'Mật khẩu xác nhận chưa khớp.');

        if ($validator->fails()) {
            $this->flash('error', (string) $validator->firstError());
            $this->redirect('/dang-ky');
        }

        if (!$termsAccepted) {
            $this->flash('error', 'Vui lòng đồng ý với điều khoản sử dụng để tiếp tục.');
            $this->redirect('/dang-ky');
        }

        if ($this->userModel->emailExists($email)) {
            $this->flash('error', 'Email này đã được đăng ký tài khoản. Vui lòng đăng nhập hoặc chọn email khác.');
            $this->redirect('/dang-ky');
        }

        $newId = $this->userModel->create([
            'name'     => $name,
            'email'    => $email,
            'phone'    => $phone,
            'password' => $password,
            'role'     => 'member',
        ]);

        $user = $this->userModel->findById($newId);
        if ($user !== null) {
            AuthMiddleware::login($user);
        }

        $this->flash('success', 'Đăng ký tài khoản thành công! Chào mừng bạn đến với Verde Sana.');
        $this->redirect('/tai-khoan/ho-so');
    }

    public function logout(): void
    {
        Csrf::requireValid(false, '/');
        AuthMiddleware::logout();
        $this->flash('success', 'Bạn đã đăng xuất khỏi hệ thống.');
        $this->redirect('/dang-nhap');
    }
}