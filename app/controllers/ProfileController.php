<?php
declare(strict_types=1);

class ProfileController extends Controller
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function showProfile(): void
    {
        AuthMiddleware::requireLogin();
        $user = $this->userModel->findById((int) AuthMiddleware::id());
        if ($user === null) {
            AuthMiddleware::logout();
            $this->redirect('/dang-nhap');
        }

        $this->view('member/profile', [
            'pageTitle'       => 'Hồ sơ cá nhân',
            'metaDescription' => 'Cập nhật thông tin cá nhân, ảnh đại diện và địa chỉ giao hàng mặc định của thành viên Công ty TNHH Verde Sana.',
            'metaKeywords'    => 'hồ sơ cá nhân Verde Sana, tài khoản thành viên, đổi avatar',
            'activeNav'       => '',
            'extraCss'        => ['assets/css/member.css'],
            'extraJs'         => ['assets/js/upload-preview.js'],
            'user'            => $user,
        ]);
    }

    public function updateProfile(): void
    {
        AuthMiddleware::requireLogin();
        Csrf::requireValid(false, '/tai-khoan/ho-so');

        $userId = (int) AuthMiddleware::id();
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = preg_replace('/\s+/', '', trim((string) ($_POST['phone'] ?? ''))) ?? '';
        $street = trim((string) ($_POST['address_street'] ?? ''));
        $ward = trim((string) ($_POST['address_ward'] ?? ''));
        $city = trim((string) ($_POST['address_city'] ?? ''));

        $this->setOldInput([
            'name'           => $name,
            'email'          => $email,
            'phone'          => $phone,
            'address_street' => $street,
            'address_ward'   => $ward,
            'address_city'   => $city,
        ]);

        $validator = new Validator([
            'name'           => $name,
            'email'          => $email,
            'phone'          => $phone,
            'address_street' => $street,
            'address_ward'   => $ward,
            'address_city'   => $city,
        ]);

        $validator
            ->required('name', 'Vui lòng nhập họ và tên.')
            ->minLength('name', 2, 'Họ và tên phải có tối thiểu 2 ký tự.')
            ->maxLength('name', 100, 'Họ và tên không vượt quá 100 ký tự.')
            ->required('email', 'Vui lòng nhập địa chỉ email.')
            ->email('email', 'Định dạng email không hợp lệ.')
            ->maxLength('email', 150)
            ->required('phone', 'Vui lòng nhập số điện thoại.')
            ->phone('phone', 'Số điện thoại Việt Nam phải gồm 10 chữ số (bắt đầu bằng 0 hoặc +84).')
            ->required('address_street', 'Vui lòng nhập số nhà, tên đường giao hàng mặc định.')
            ->minLength('address_street', 4, 'Địa chỉ đường phải có tối thiểu 4 ký tự.')
            ->maxLength('address_street', 150)
            ->maxLength('address_ward', 100)
            ->required('address_city', 'Vui lòng nhập tỉnh/thành phố.')
            ->maxLength('address_city', 100);

        if ($validator->fails()) {
            $this->flash('error', (string) $validator->firstError());
            $this->redirect('/tai-khoan/ho-so');
        }

        if ($this->userModel->emailExists($email, $userId)) {
            $this->flash('error', 'Địa chỉ email này đã được sử dụng bởi tài khoản khác.');
            $this->redirect('/tai-khoan/ho-so');
        }

        $this->userModel->updateProfile($userId, [
            'name'           => $name,
            'email'          => $email,
            'phone'          => $phone,
            'address_street' => $street,
            'address_ward'   => $ward,
            'address_city'   => $city,
        ]);

        $freshUser = $this->userModel->findById($userId);
        if ($freshUser !== null) {
            AuthMiddleware::refreshSessionUser($freshUser);
        }

        $this->flash('success', 'Thông tin hồ sơ đã được cập nhật.');
        $this->redirect('/tai-khoan/ho-so');
    }

    public function updateAvatar(): void
    {
        AuthMiddleware::requireLogin();
        Csrf::requireValid(false, '/tai-khoan/ho-so');

        $userId = (int) AuthMiddleware::id();
        $user = $this->userModel->findById($userId);
        if ($user === null) {
            $this->redirect('/dang-nhap');
        }

        $oldAvatar = (string) ($user['avatar'] ?? '');

        // Trường hợp bấm nút "Dùng ảnh mặc định"
        if (($_POST['reset_default'] ?? '') === '1') {
            $defaultPath = 'assets/images/avatars/avatar-default.png';
            $this->userModel->updateAvatar($userId, $defaultPath);
            Uploader::delete($oldAvatar);

            $freshUser = $this->userModel->findById($userId);
            if ($freshUser !== null) {
                AuthMiddleware::refreshSessionUser($freshUser);
            }

            $this->flash('success', 'Đã khôi phục ảnh đại diện mặc định.');
            $this->redirect('/tai-khoan/ho-so');
        }

        $upload = Uploader::uploadImage($_FILES['avatar'] ?? [], 'avatars', 5 * 1024 * 1024, false);
        if (!$upload['ok']) {
            $this->flash('error', (string) ($upload['error'] ?? 'Không thể tải ảnh đại diện lên.'));
            $this->redirect('/tai-khoan/ho-so');
        }

        $newPath = (string) $upload['path'];
        $this->userModel->updateAvatar($userId, $newPath);
        Uploader::delete($oldAvatar);

        $freshUser = $this->userModel->findById($userId);
        if ($freshUser !== null) {
            AuthMiddleware::refreshSessionUser($freshUser);
        }

        $this->flash('success', 'Ảnh đại diện đã được cập nhật.');
        $this->redirect('/tai-khoan/ho-so');
    }

    public function showChangePassword(): void
    {
        AuthMiddleware::requireLogin();
        $user = $this->userModel->findById((int) AuthMiddleware::id());
        if ($user === null) {
            AuthMiddleware::logout();
            $this->redirect('/dang-nhap');
        }

        $this->view('member/change_password', [
            'pageTitle'       => 'Đổi mật khẩu',
            'metaDescription' => 'Thay đổi mật khẩu tài khoản thành viên Công ty TNHH Verde Sana để tăng cường bảo mật.',
            'metaKeywords'    => 'đổi mật khẩu Verde Sana, bảo mật tài khoản thành viên',
            'activeNav'       => '',
            'extraCss'        => ['assets/css/member.css'],
            'user'            => $user,
        ]);
    }

    public function changePassword(): void
    {
        AuthMiddleware::requireLogin();
        Csrf::requireValid(false, '/tai-khoan/doi-mat-khau');

        $userId = (int) AuthMiddleware::id();
        $user = $this->userModel->findById($userId);
        if ($user === null) {
            AuthMiddleware::logout();
            $this->redirect('/dang-nhap');
        }

        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');

        $validator = new Validator($_POST);
        $validator
            ->required('current_password', 'Vui lòng nhập mật khẩu hiện tại.')
            ->required('new_password', 'Vui lòng nhập mật khẩu mới.')
            ->minLength('new_password', 8, 'Mật khẩu mới phải có tối thiểu 8 ký tự.')
            ->maxLength('new_password', 64, 'Mật khẩu mới không vượt quá 64 ký tự.')
            ->required('confirm_password', 'Vui lòng nhập lại mật khẩu mới.')
            ->match('confirm_password', 'new_password', 'Mật khẩu mới và xác nhận chưa khớp.');

        if ($validator->fails()) {
            $this->flash('error', (string) $validator->firstError());
            $this->redirect('/tai-khoan/doi-mat-khau');
        }

        if (!password_verify($currentPassword, (string) $user['password_hash'])) {
            $this->flash('error', 'Mật khẩu hiện tại chưa chính xác.');
            $this->redirect('/tai-khoan/doi-mat-khau');
        }

        if ($currentPassword === $newPassword) {
            $this->flash('error', 'Mật khẩu mới không được trùng với mật khẩu hiện tại.');
            $this->redirect('/tai-khoan/doi-mat-khau');
        }

        $this->userModel->updatePassword($userId, $newPassword, 0);
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        $_SESSION['user']['force_password_change'] = 0;

        $this->flash('success', 'Mật khẩu đã được cập nhật.');
        $this->redirect('/tai-khoan/doi-mat-khau');
    }
}