<?php
declare(strict_types=1);

final class Database {
    private static ?PDO $pdo = null;

    public static function connection(): PDO {
        if (self::$pdo === null) {
            if (!is_file(__DIR__ . '/../config.php')) throw new RuntimeException('Missing local config');
            $config = require __DIR__ . '/../config.php';
            $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['name']};charset=utf8mb4";
            self::$pdo = new PDO($dsn, $config['user'], $config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }
        return self::$pdo;
    }
}

ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Деталі лише в журналі, без розкриття SQL чи облікових даних у браузері.
set_exception_handler(static function (Throwable $e): void {
    error_log($e->getMessage());
    http_response_code(500);
    $message = "Не вдалося обробити запит. Спробуйте пізніше.";
    if (PHP_SAPI === 'cli') { fwrite(STDERR, $message . PHP_EOL); exit(1); }
    echo $message;
});
