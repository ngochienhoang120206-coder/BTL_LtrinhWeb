<?php
declare(strict_types=1);

class AuthMiddleware
{
    public static function user(): ?array
    {
        return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user !== null ? (int) $user['id'] : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        $user = self::user();
        return $user !== null && ($user['role'] ?? '') === 'admin';
    }

    public static function login(array $user): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        $_SESSION['user'] = [
            'id'                    => (int) $user['id'],
            'user_code'             => (string) ($user['user_code'] ?? ''),
            'name'                  => (string) ($user['name'] ?? ''),
            'email'                 => (string) ($user['email'] ?? ''),
            'phone'                 => (string) ($user['phone'] ?? ''),
            'role'                  => (string) ($user['role'] ?? 'member'),
            'avatar'                => (string) ($user['avatar'] ?? 'assets/images/avatars/avatar-default.png'),
            'address_street'        => (string) ($user['address_street'] ?? ''),
            'address_ward'          => (string) ($user['address_ward'] ?? ''),
            'address_city'          => (string) ($user['address_city'] ?? ''),
            'force_password_change' => (int) ($user['force_password_change'] ?? 0),
        ];
    }

    public static function refreshSessionUser(array $user): void
    {
        if (!self::check()) {
            return;
        }
        $_SESSION['user'] = array_merge($_SESSION['user'], [
            'name'           => (string) ($user['name'] ?? $_SESSION['user']['name']),
            'email'          => (string) ($user['email'] ?? $_SESSION['user']['email']),
            'phone'          => (string) ($user['phone'] ?? $_SESSION['user']['phone']),
            'role'           => (string) ($user['role'] ?? $_SESSION['user']['role']),
            'avatar'         => (string) ($user['avatar'] ?? $_SESSION['user']['avatar']),
            'address_street' => (string) ($user['address_street'] ?? $_SESSION['user']['address_street']),
            'address_ward'   => (string) ($user['address_ward'] ?? $_SESSION['user']['address_ward']),
            'address_city'   => (string) ($user['address_city'] ?? $_SESSION['user']['address_city']),
        ]);
    }

    public static function logout(): void
    {
        unset($_SESSION['user']);
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    /** Bắt buộc đã đăng nhập và tài khoản chưa bị khóa */
    public static function requireLogin(bool $isAjax = false): void
    {
        $user = self::user();
        if ($user !== null) {
            try {
                $stmt = Database::getInstance()->prepare('SELECT role, is_locked FROM users WHERE id = :id LIMIT 1');
                $stmt->execute([':id' => (int) $user['id']]);
                $fresh = $stmt->fetch();
                if (!$fresh || (int) $fresh['is_locked'] === 1) {
                    self::logout();
                    $user = null;
                    set_flash('error', 'Tài khoản của bạn đã bị khóa hoặc không còn tồn tại.');
                } else {
                    $_SESSION['user']['role'] = (string) $fresh['role'];
                }
            } catch (Throwable $e) {
                // Giữ nguyên phiên nếu lỗi kết nối tạm thời
            }
        }

        if ($user !== null) {
            return;
        }

        if ($isAjax) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'ok'      => false,
                'message' => 'Vui lòng đăng nhập để thực hiện thao tác này.',
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $currentUri = $_SERVER['REQUEST_URI'] ?? '/';
        if (!str_starts_with($currentUri, '/dang-nhap')) {
            $_SESSION['_intended_url'] = $currentUri;
        }
        if (empty($_SESSION['_flash']['error'])) {
            set_flash('error', 'Vui lòng đăng nhập để tiếp tục.');
        }
        header('Location: ' . url('/dang-nhap'));
        exit;
    }

    /** Bắt buộc quyền Quản trị viên (admin) */
    public static function requireAdmin(bool $isAjax = false): void
    {
        self::requireLogin($isAjax);

        if (self::isAdmin()) {
            return;
        }

        if ($isAjax) {
            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'ok'      => false,
                'message' => 'Bạn không có quyền truy cập khu vực quản trị.',
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        http_response_code(403);
        set_flash('error', 'Bạn không có quyền truy cập khu vực quản trị.');
        header('Location: ' . url('/'));
        exit;
    }

    /** Chỉ cho phép khách chưa đăng nhập (trang Đăng nhập / Đăng ký) */
    public static function requireGuest(): void
    {
        if (!self::check()) {
            return;
        }
        header('Location: ' . url(self::isAdmin() ? '/admin' : '/tai-khoan/ho-so'));
        exit;
    }
}