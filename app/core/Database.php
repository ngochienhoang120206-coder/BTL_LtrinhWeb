<?php
declare(strict_types=1);

class Database
{
    private static ?PDO $instance = null;

    private function __construct()
    {
    }

    public static function getInstance(): PDO
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $cfg = [];
        $cfgFile = ROOT_PATH . '/config/database.php';
        if (is_file($cfgFile)) {
            $loaded = require $cfgFile;
            if (is_array($loaded)) {
                $cfg = $loaded;
            }
        }

        $host = (string) ($cfg['host'] ?? env('DB_HOST', 'db'));
        $port = (string) ($cfg['port'] ?? env('DB_PORT', '3306'));
        $name = (string) ($cfg['dbname'] ?? $cfg['database'] ?? $cfg['name'] ?? env('DB_NAME', 'verde_sana_db'));
        $user = (string) ($cfg['username'] ?? $cfg['user'] ?? env('DB_USER', 'verdesana_user'));
        $pass = (string) ($cfg['password'] ?? $cfg['pass'] ?? env('DB_PASS', 'VerdeSana@2026'));
        $charset = (string) ($cfg['charset'] ?? 'utf8mb4');

        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset={$charset}";

        self::$instance = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$charset} COLLATE utf8mb4_unicode_ci",
        ]);

        return self::$instance;
    }
}