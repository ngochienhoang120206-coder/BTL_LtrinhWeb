<?php
declare(strict_types=1);

class UserAdminController extends Controller
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index(): void
    {
        AuthMiddleware::requireAdmin();

        $filters = [
            'keyword' => trim((string) ($_GET['keyword'] ?? '')),
            'role'    => trim((string) ($_GET['role'] ?? '')),
            'status'  => trim((string) ($_GET['status'] ?? '')),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));

        // Đếm tổng số bản ghi theo bộ lọc trước để tính trang hợp lệ
        $initial = $this->userModel->paginate($filters, ADMIN_PER_PAGE, ($page - 1) * ADMIN_PER_PAGE);
        $paginator = new Paginator($initial['total'], ADMIN_PER_PAGE, $page);

        $users = $initial['items'];
        if ($page !== $paginator->currentPage) {
            $reloaded = $this->userModel->paginate($filters, $paginator->perPage, $paginator->offset);
            $users = $reloaded['items'];
        }

        $summary = $this->userModel->countSummary();

        $this->view('admin/users/index', [
            'pageTitle'          => 'Quản lý người dùng',
            'breadcrumb'         => 'Quản lý người dùng',
            'activeMenu'         => 'users',
            'extraCss'           => ['assets/css/admin-users.css'],
            'publicPreviewUrl'   => url('/'),
            'publicPreviewLabel' => 'Xem trang khách',
            'users'              => $users,
            'summary'            => $summary,
            'filters'            => $filters,
            'paginator'          => $paginator,
            'currentAdminId'     => (int) AuthMiddleware::id(),
        ], 'layouts/admin_layout');
    }

    public function update(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/users');

        $userId = (int) $id;
        $target = $this->userModel->findById($userId);
        if ($target === null) {
            $this->flash('error', 'Không tìm thấy tài khoản cần cập nhật.');
            $this->redirect('/admin/users');
        }

        $currentAdminId = (int) AuthMiddleware::id();
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = preg_replace('/\s+/', '', trim((string) ($_POST['phone'] ?? ''))) ?? '';
        $role = trim((string) ($_POST['role'] ?? 'member'));
        $street = trim((string) ($_POST['address_street'] ?? ''));
        $ward = trim((string) ($_POST['address_ward'] ?? ''));
        $city = trim((string) ($_POST['address_city'] ?? ''));

        $validator = new Validator([
            'name'           => $name,
            'email'          => $email,
            'phone'          => $phone,
            'role'           => $role,
            'address_street' => $street,
            'address_ward'   => $ward,
            'address_city'   => $city,
        ]);

        $validator
            ->required('name', 'Vui lòng nhập họ và tên.')
            ->minLength('name', 2, 'Họ và tên phải có tối thiểu 2 ký tự.')
            ->maxLength('name', 100)
            ->required('email', 'Vui lòng nhập email.')
            ->email('email', 'Định dạng email không hợp lệ.')
            ->maxLength('email', 150)
            ->phone('phone', 'Số điện thoại Việt Nam phải gồm 10 chữ số (bắt đầu bằng 0 hoặc +84).')
            ->in('role', ['member', 'admin'], 'Vai trò người dùng không hợp lệ.')
            ->maxLength('address_street', 150)
            ->maxLength('address_ward', 100)
            ->maxLength('address_city', 100);

        if ($validator->fails()) {
            $this->flash('error', (string) $validator->firstError());
            $this->redirect('/admin/users');
        }

        if ($userId === $currentAdminId && $role !== 'admin') {
            $this->flash('error', 'Bạn không thể tự hạ quyền quản trị của chính tài khoản đang đăng nhập.');
            $this->redirect('/admin/users');
        }

        if ($this->userModel->emailExists($email, $userId)) {
            $this->flash('error', 'Email này đã được sử dụng bởi tài khoản khác.');
            $this->redirect('/admin/users');
        }

        $this->userModel->adminUpdate($userId, [
            'name'           => $name,
            'email'          => $email,
            'phone'          => $phone,
            'role'           => $role,
            'address_street' => $street,
            'address_ward'   => $ward,
            'address_city'   => $city,
        ]);

        if ($userId === $currentAdminId) {
            $fresh = $this->userModel->findById($userId);
            if ($fresh !== null) {
                AuthMiddleware::refreshSessionUser($fresh);
            }
        }

        $this->flash('success', 'Đã cập nhật thông tin tài khoản ' . $target['user_code'] . ' (' . $name . ').');
        $this->redirect('/admin/users');
    }

    public function resetPassword(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/users');

        $userId = (int) $id;
        $target = $this->userModel->findById($userId);
        if ($target === null) {
            $this->flash('error', 'Không tìm thấy tài khoản cần đặt lại mật khẩu.');
            $this->redirect('/admin/users');
        }

        $newPassword = (string) ($_POST['new_password'] ?? '');
        $forceChange = !empty($_POST['force_password_change']) ? 1 : 0;

        $validator = new Validator($_POST);
        $validator
            ->required('new_password', 'Vui lòng nhập mật khẩu mới.')
            ->minLength('new_password', 8, 'Mật khẩu mới phải có tối thiểu 8 ký tự.')
            ->maxLength('new_password', 64, 'Mật khẩu mới không vượt quá 64 ký tự.');

        if ($validator->fails()) {
            $this->flash('error', (string) $validator->firstError());
            $this->redirect('/admin/users');
        }

        $this->userModel->updatePassword($userId, $newPassword, $forceChange);

        $this->flash('success', 'Đã đặt lại mật khẩu cho tài khoản ' . $target['user_code'] . ' (' . $target['name'] . ').');
        $this->redirect('/admin/users');
    }

    public function toggleLock(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/users');

        $userId = (int) $id;
        $target = $this->userModel->findById($userId);
        if ($target === null) {
            $this->flash('error', 'Không tìm thấy tài khoản.');
            $this->redirect('/admin/users');
        }

        if ($userId === (int) AuthMiddleware::id()) {
            $this->flash('error', 'Bạn không thể tự khóa tài khoản quản trị đang đăng nhập.');
            $this->redirect('/admin/users');
        }

        $action = trim((string) ($_POST['action'] ?? ''));
        $shouldLock = $action === 'lock'
            ? true
            : ($action === 'unlock' ? false : (int) $target['is_locked'] === 0);

        if ($shouldLock) {
            $reason = trim((string) ($_POST['lock_reason'] ?? 'other'));
            $note = trim((string) ($_POST['lock_note'] ?? ''));

            $validator = new Validator(['lock_reason' => $reason, 'lock_note' => $note]);
            $validator
                ->in('lock_reason', ['spam', 'violation', 'request', 'other'], 'Lý do khóa tài khoản không hợp lệ.')
                ->maxLength('lock_note', 500, 'Ghi chú không vượt quá 500 ký tự.');

            if ($validator->fails()) {
                $this->flash('error', (string) $validator->firstError());
                $this->redirect('/admin/users');
            }

            $this->userModel->setLockStatus($userId, true, $reason, $note);
            $this->flash('success', 'Đã khóa tài khoản ' . $target['user_code'] . ' (' . $target['name'] . ').');
        } else {
            $this->userModel->setLockStatus($userId, false, null, null);
            $this->flash('success', 'Đã mở khóa tài khoản ' . $target['user_code'] . ' (' . $target['name'] . ').');
        }

        $this->redirect('/admin/users');
    }

    public function delete(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/users');

        $userId = (int) $id;
        $target = $this->userModel->findById($userId);
        if ($target === null) {
            $this->flash('error', 'Không tìm thấy tài khoản cần xóa.');
            $this->redirect('/admin/users');
        }

        if ($userId === (int) AuthMiddleware::id()) {
            $this->flash('error', 'Bạn không thể tự xóa tài khoản quản trị đang đăng nhập.');
            $this->redirect('/admin/users');
        }

        $oldAvatar = (string) ($target['avatar'] ?? '');
        $this->userModel->delete($userId);
        Uploader::delete($oldAvatar);

        $this->flash('success', 'Đã xóa vĩnh viễn tài khoản ' . $target['user_code'] . ' (' . $target['name'] . ').');
        $this->redirect('/admin/users');
    }
}