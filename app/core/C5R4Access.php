<?php

declare(strict_types=1);

/**
 * Access/flash adapter riêng cho C5-R4.
 * Ưu tiên AuthMiddleware của C4 nếu C4 đã cung cấp requireRole(); nếu chưa,
 * dùng session contract phổ biến để C5/R4 vẫn hoạt động độc lập trong lúc tích hợp.
 */
class C5R4Access
{
    public static function userId(): ?int
    {
        $userId = $_SESSION['user_id']
            ?? ($_SESSION['user']['id'] ?? null)
            ?? ($_SESSION['auth']['user_id'] ?? null);

        if (!is_scalar($userId) || (int) $userId < 1) {
            return null;
        }

        return (int) $userId;
    }

    public static function role(): string
    {
        $role = $_SESSION['user_role']
            ?? ($_SESSION['role'] ?? null)
            ?? ($_SESSION['user']['role'] ?? null)
            ?? ($_SESSION['auth']['role'] ?? '');

        return strtolower(trim((string) $role));
    }

    public static function isMember(): bool
    {
        return self::userId() !== null && self::role() === 'member';
    }

    public static function requireMember(): int
    {
        return self::requireRole('member');
    }

    public static function requireAdmin(): int
    {
        return self::requireRole('admin');
    }

    private static function requireRole(string $requiredRole): int
    {
        if (class_exists('AuthMiddleware')) {
            $middleware = new AuthMiddleware();
            if (method_exists($middleware, 'requireRole')) {
                $middleware->requireRole($requiredRole);
            } elseif ($requiredRole === 'member' && method_exists($middleware, 'requireMember')) {
                $middleware->requireMember();
            } elseif ($requiredRole === 'admin' && method_exists($middleware, 'requireAdmin')) {
                $middleware->requireAdmin();
            }
        }

        $userId = self::userId();
        if ($userId === null || self::role() !== $requiredRole) {
            $returnTo = $_SERVER['REQUEST_URI'] ?? ($requiredRole === 'admin' ? '/admin' : '/tai-khoan/ho-so');
            $loginUrl = BASE_URL . '/dang-nhap?redirect=' . rawurlencode($returnTo);
            header('Location: ' . $loginUrl, true, 302);
            exit;
        }

        return $userId;
    }

    public static function verifyCsrf(): bool
    {
        return Csrf::verify(isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : null);
    }

    public static function setFlash(string $message, string $type = 'success'): void
    {
        $_SESSION['_flash_c5r4'] = [
            'message' => $message,
            'type' => in_array($type, ['success', 'error', 'warning', 'info'], true) ? $type : 'info',
        ];
    }

    public static function pullFlash(): ?array
    {
        $flash = $_SESSION['_flash_c5r4'] ?? null;
        unset($_SESSION['_flash_c5r4']);
        return is_array($flash) ? $flash : null;
    }

    public static function syncMemberName(string $name): void
    {
        if (isset($_SESSION['user']) && is_array($_SESSION['user'])) {
            $_SESSION['user']['name'] = $name;
        }
        if (array_key_exists('user_name', $_SESSION)) {
            $_SESSION['user_name'] = $name;
        }
    }
}
