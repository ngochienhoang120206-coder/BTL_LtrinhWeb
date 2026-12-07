<?php
declare(strict_types=1);

class Router
{
    /** @var array<int, array{method: string, pattern: string, regex: string, handler: callable|array}> */
    private array $routes = [];

    public function get(string $pattern, callable|array $handler): void
    {
        $this->addRoute('GET', $pattern, $handler);
    }

    public function post(string $pattern, callable|array $handler): void
    {
        $this->addRoute('POST', $pattern, $handler);
    }

    private function addRoute(string $method, string $pattern, callable|array $handler): void
    {
        $normalized = $this->normalizePath($pattern);
        $regex = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[^/]+)', $normalized);
        $this->routes[] = [
            'method'  => strtoupper($method),
            'pattern' => $normalized,
            'regex'   => '#^' . $regex . '$#u',
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $requestUri): void
    {
        $method = strtoupper($method);
        $path = parse_url($requestUri, PHP_URL_PATH) ?: '/';

        // Cắt tiền tố thư mục nếu chạy trong thư mục con (XAMPP)
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        if ($scriptDir !== '/' && $scriptDir !== '.' && str_starts_with($path, $scriptDir)) {
            $path = substr($path, strlen($scriptDir)) ?: '/';
        }

        $path = $this->normalizePath($path);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (preg_match($route['regex'], $path, $matches)) {
                $params = [];
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $params[] = urldecode($value);
                    }
                }
                $this->invoke($route['handler'], $params);
                return;
            }
        }

        $this->notFound($path);
    }

    private function invoke(callable|array $handler, array $params): void
    {
        if (is_callable($handler)) {
            call_user_func_array($handler, $params);
            return;
        }

        [$className, $action] = $handler;
        if (!class_exists($className)) {
            throw new RuntimeException("Không tìm thấy Controller: {$className}");
        }

        $controller = new $className();
        if (!method_exists($controller, $action)) {
            throw new RuntimeException("Không tìm thấy phương thức {$action} trong {$className}");
        }

        call_user_func_array([$controller, $action], $params);
    }

    private function normalizePath(string $path): string
    {
        $trimmed = '/' . trim($path, '/');
        return $trimmed === '' ? '/' : $trimmed;
    }

    private function notFound(string $path): void
    {
        http_response_code(404);
        $errorView = VIEW_PATH . '/errors/404.php';
        if (is_file($errorView)) {
            require $errorView;
            return;
        }
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><title>404 — Không tìm thấy trang</title></head>';
        echo '<body style="font-family:sans-serif;padding:48px;text-align:center;">';
        echo '<h1>404 — Không tìm thấy trang</h1>';
        echo '<p>Đường dẫn <code>' . e($path) . '</code> không tồn tại.</p>';
        echo '<p><a href="' . e(url('/')) . '">Quay về trang chủ Verde Sana</a></p></body></html>';
    }
}