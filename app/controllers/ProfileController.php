<?php

declare(strict_types=1);

class ProfileController extends Controller
{
    private MemberProfileModel $profiles;

    public function __construct()
    {
        $this->profiles = new MemberProfileModel(Database::getConnection());
    }

    public function index(): void
    {
        $memberId = C5R4Access::requireMember();
        $profile = $this->profiles->findById($memberId);

        if (!$profile || (int) $profile['is_locked'] === 1) {
            http_response_code(403);
            echo 'Tài khoản không được phép truy cập chức năng này.';
            return;
        }

        $this->view('member/profile', [
            'title' => 'Hồ sơ cá nhân',
            'profile' => $profile,
            'flash' => C5R4Access::pullFlash(),
        ], 'client_layout');
    }

    public function update(): void
    {
        $memberId = C5R4Access::requireMember();
        if (!C5R4Access::verifyCsrf()) {
            http_response_code(419);
            echo 'Phiên biểu mẫu đã hết hạn. Vui lòng tải lại trang và thử lại.';
            return;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $address = trim((string) ($_POST['address'] ?? ''));

        $errors = [];
        if (C5R4Text::length($name) < 2 || C5R4Text::length($name) > 100) {
            $errors[] = 'Họ và tên phải từ 2 đến 100 ký tự.';
        }
        if (!preg_match('/^(0\d{9}|\+84\d{9})$/', $phone)) {
            $errors[] = 'Số điện thoại phải gồm 10 chữ số bắt đầu bằng 0 hoặc mã quốc gia +84.';
        }
        if (C5R4Text::length($address) > 500) {
            $errors[] = 'Địa chỉ không được vượt quá 500 ký tự.';
        }

        if ($errors !== []) {
            C5R4Access::setFlash(implode(' ', $errors), 'error');
            $this->redirect('tai-khoan/ho-so');
        }

        try {
            $saved = $this->profiles->updateDetails($memberId, $name, $phone, $address);
            if (!$saved) {
                throw new RuntimeException('Không thể cập nhật hồ sơ. Vui lòng kiểm tra trạng thái tài khoản.');
            }
            C5R4Access::syncMemberName($name);
            C5R4Access::setFlash('Thông tin hồ sơ đã được cập nhật thành công.', 'success');
        } catch (Throwable $exception) {
            C5R4Access::setFlash('Không thể cập nhật hồ sơ. Vui lòng thử lại.', 'error');
        }

        $this->redirect('tai-khoan/ho-so');
    }

    public function uploadAvatar(): void
    {
        $memberId = C5R4Access::requireMember();
        if (!C5R4Access::verifyCsrf()) {
            http_response_code(419);
            echo 'Phiên biểu mẫu đã hết hạn. Vui lòng tải lại trang và thử lại.';
            return;
        }

        $file = $_FILES['avatar'] ?? null;
        if (!$file || (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            C5R4Access::setFlash('Vui lòng chọn ảnh đại diện trước khi tải lên.', 'error');
            $this->redirect('tai-khoan/ho-so');
        }

        try {
            $oldProfile = $this->profiles->findById($memberId);
            if (!$oldProfile) {
                throw new RuntimeException('Không tìm thấy tài khoản thành viên.');
            }
            if ((int) ($file['size'] ?? 0) > 2 * 1024 * 1024) {
                throw new RuntimeException('Ảnh đại diện không được vượt quá 2 MB.');
            }

            $avatarPath = Uploader::uploadImage($file, 'avatars');
            if (!$this->profiles->updateAvatar($memberId, $avatarPath)) {
                $this->deleteUploadedAvatar($avatarPath);
                throw new RuntimeException('Không thể cập nhật ảnh đại diện.');
            }

            $this->deleteUploadedAvatar((string) ($oldProfile['avatar'] ?? ''));
            C5R4Access::setFlash('Ảnh đại diện đã được cập nhật thành công.', 'success');
        } catch (Throwable $exception) {
            C5R4Access::setFlash($exception instanceof RuntimeException ? $exception->getMessage() : 'Tải ảnh đại diện thất bại. Vui lòng thử lại.', 'error');
        }

        $this->redirect('tai-khoan/ho-so');
    }

    public function changePassword(): void
    {
        C5R4Access::requireMember();
        $this->view('member/change_password', [
            'title' => 'Đổi mật khẩu',
            'flash' => C5R4Access::pullFlash(),
        ], 'client_layout');
    }

    public function updatePassword(): void
    {
        $memberId = C5R4Access::requireMember();
        if (!C5R4Access::verifyCsrf()) {
            http_response_code(419);
            echo 'Phiên biểu mẫu đã hết hạn. Vui lòng tải lại trang và thử lại.';
            return;
        }

        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            C5R4Access::setFlash('Vui lòng nhập đầy đủ các trường mật khẩu.', 'error');
            $this->redirect('tai-khoan/doi-mat-khau');
        }
        if (strlen($newPassword) < 8 || strlen($newPassword) > 72) {
            C5R4Access::setFlash('Mật khẩu mới phải có từ 8 đến 72 ký tự.', 'error');
            $this->redirect('tai-khoan/doi-mat-khau');
        }
        if ($newPassword !== $confirmPassword) {
            C5R4Access::setFlash('Mật khẩu mới và xác nhận mật khẩu không khớp.', 'error');
            $this->redirect('tai-khoan/doi-mat-khau');
        }
        if ($currentPassword === $newPassword) {
            C5R4Access::setFlash('Mật khẩu mới phải khác mật khẩu hiện tại.', 'error');
            $this->redirect('tai-khoan/doi-mat-khau');
        }

        try {
            $currentHash = $this->profiles->getPasswordHash($memberId);
            if (!$currentHash || !password_verify($currentPassword, $currentHash)) {
                C5R4Access::setFlash('Mật khẩu hiện tại chưa chính xác.', 'error');
                $this->redirect('tai-khoan/doi-mat-khau');
            }

            $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
            if (!$this->profiles->updatePasswordHash($memberId, $newHash)) {
                throw new RuntimeException('Không thể cập nhật mật khẩu.');
            }
            C5R4Access::setFlash('Mật khẩu đã được cập nhật thành công.', 'success');
        } catch (Throwable $exception) {
            C5R4Access::setFlash('Đã xảy ra lỗi khi cập nhật mật khẩu. Vui lòng thử lại.', 'error');
        }

        $this->redirect('tai-khoan/doi-mat-khau');
    }

    private function deleteUploadedAvatar(string $relativePath): void
    {
        if ($relativePath === '' || strpos($relativePath, 'uploads/avatars/') !== 0) {
            return;
        }

        $absolutePath = PUBLIC_PATH . '/' . ltrim($relativePath, '/');
        $uploadRoot = realpath(UPLOAD_PATH . '/avatars');
        $realFile = realpath($absolutePath);
        if ($uploadRoot && $realFile && strpos($realFile, $uploadRoot . DIRECTORY_SEPARATOR) === 0 && is_file($realFile)) {
            @unlink($realFile);
        }
    }
}
