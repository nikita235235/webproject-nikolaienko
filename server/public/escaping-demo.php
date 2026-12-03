<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/Response.php';
// Лише фіксований навчальний текст, не дані користувача.
$sample = '<script>document.body.innerText = "Тег script виконався";</script>';
$safe = '<p>' . escapeHtml($sample) . '</p>';
$unsafe = '<p>' . $sample . '</p>';
?>
<!doctype html>
<html lang="uk">
<head><meta charset="utf-8"><title>Перевірка екранування</title><link rel="stylesheet" href="style.css"></head>
<body><main class="main-content">
<h1>Порівняння екранування</h1>
<p>Фіксований тестовий текст; виконання ізольовано в iframe.</p>
<h2>З htmlspecialchars</h2>
<iframe sandbox title="Екранований текст" width="600" height="90" srcdoc="<?= escapeHtml($safe) ?>"></iframe>
<h2>Без htmlspecialchars</h2>
<iframe sandbox="allow-scripts" title="Неекранований тестовий текст" width="600" height="90" srcdoc="<?= escapeHtml($unsafe) ?>"></iframe>
<p>Основна форма завжди екранує дані користувача.</p>
<a href="feedback.php" class="button button--secondary">До форми</a>
</main></body></html>
