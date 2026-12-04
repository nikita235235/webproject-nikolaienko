<?php
declare(strict_types=1);
// Маршрутизація для вбудованого PHP-сервера. Для Apache — api/.htaccess.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($path === '/api' || str_starts_with($path, '/api/')) {
    require __DIR__.'/public/api/index.php';
    return true;
}
return false;
