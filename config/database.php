<?php

declare(strict_types=1);

$getEnvValue = static function (string $key, string $default): string {
    if (function_exists('env')) {
        $value = env($key, $default);
        return $value === null ? $default : (string) $value;
    }

    if (array_key_exists($key, $_ENV)) {
        return (string) $_ENV[$key];
    }

    $value = getenv($key);
    return $value === false ? $default : (string) $value;
};

return [
    'host'     => $getEnvValue('DB_HOST', 'db'),
    'port'     => $getEnvValue('DB_PORT', '3306'),
    'name'     => $getEnvValue('DB_NAME', 'verde_sana_db'),
    'user'     => $getEnvValue('DB_USER', 'root'),
    'password' => $getEnvValue('DB_PASS', ''),
    'charset'  => 'utf8mb4',
];