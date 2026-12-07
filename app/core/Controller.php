<?php
declare(strict_types=1);

abstract class Controller
{
    /** Render View bên trong Layout chung (truyền $layout = null nếu không dùng layout) */
    protected function view(string $viewPath, array $data = [], ?string $layout = 'layouts/client_layout'): void
    {
        $viewFile = VIEW_PATH . '/' . ltrim($viewPath, '/') . '.php';
        if (!is_file($viewFile)) {
            throw new RuntimeException("Không tìm thấy View: {$viewPath}");
        }

        $shared = [
            'currentUser' => $_SESSION['user'] ?? null,
            'flashSuccess' => get_flash('success'),
            'flashError' => get_flash('error'),
        ];

        $viewData = array_merge($shared, $data);
        extract($viewData, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = (string) ob_get_clean();

        if ($layout === null) {
            echo $content;
            clear_old_input();
            return;
        }

        $layoutFile = VIEW_PATH . '/' . ltrim($layout, '/') . '.php';
        if (!is_file($layoutFile)) {
            throw new RuntimeException("Không tìm thấy Layout: {$layout}");
        }

        require $layoutFile;
        clear_old_input();
    }

    protected function json(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    protected function redirect(string $path): void
    {
        $target = str_starts_with($path, 'http://') || str_starts_with($path, 'https://')
            ? $path
            : url($path);
        header('Location: ' . $target);
        exit;
    }

    protected function back(string $fallback = '/'): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        if ($referer !== '' && str_starts_with($referer, BASE_URL)) {
            header('Location: ' . $referer);
            exit;
        }
        $this->redirect($fallback);
    }

    protected function flash(string $type, string $message): void
    {
        set_flash($type, $message);
    }

    protected function setOldInput(array $input): void
    {
        $sanitized = $input;
        unset($sanitized['password'], $sanitized['current_password'], $sanitized['new_password'], $sanitized['confirm_password'], $sanitized['csrf_token']);
        $_SESSION['_old'] = $sanitized;
    }

    protected function isAjax(): bool
    {
        $requestedWith = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '');
        $accept = strtolower($_SERVER['HTTP_ACCEPT'] ?? '');
        return $requestedWith === 'xmlhttprequest' || str_contains($accept, 'application/json');
    }
}