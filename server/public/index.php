<?php
declare(strict_types=1);
$config = require __DIR__ . '/../config.php';
?>
<!doctype html>
<html lang="uk">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>SneakerDrop — PHP</title><link rel="stylesheet" href="style.css"></head>
<body>
<header class="header"><a class="header__logo" href="index.php">SneakerDrop</a></header>
<main class="main-content">
    <h1><?= htmlspecialchars($config['app_name'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p>Серверна частина проєкту працює. PHP <?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8') ?></p>
    <p>Практична робота №16 — каталог товарів через PDO.</p>
    <a class="button button--primary" href="catalog.php">Каталог PDO</a>
    <a class="button button--secondary" href="register.php">Реєстрація</a><a class="button button--secondary" href="login.php">Вхід</a><a class="button button--secondary" href="account.php">Кабінет</a><a class="button button--secondary" href="admin.php">Адміністрування</a><a class="button button--primary" href="feedback.php">Зворотний зв'язок</a>
</main>
</body>
</html>
