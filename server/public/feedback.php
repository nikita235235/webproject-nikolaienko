<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/Response.php';
require_once __DIR__ . '/../src/Validator.php';

$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'GET' && $method !== 'POST') {
    header('Allow: GET, POST');
    http_response_code(405);
    exit('Метод не підтримується');
}

$data = ['name' => '', 'email' => '', 'size' => '', 'message' => ''];
$errors = [];
$success = false;
if ($method === 'POST') {
    foreach (array_keys($data) as $key) {
        $data[$key] = postText($key);
    }
    $errors = validateFeedback($data);
    $success = $errors === [];
    http_response_code($success ? 200 : 422);
}
$fields = [
    'name' => 'Ім’я',
    'email' => 'Електронна пошта',
    'size' => 'Розмір взуття (EU)',
    'message' => 'Повідомлення',
];
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SneakerDrop — Зворотний зв'язок</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header"><a class="header__logo" href="index.php">SneakerDrop</a><a class="button button--secondary" href="index.php">Головна</a></header>
<main class="main-content">
    <section class="feedback">
        <h1 class="feedback__title">Зворотний зв’язок</h1>
        <form class="feedback__form" action="feedback.php" method="post" id="feedback-form">
            <?php foreach ($fields as $key => $label): ?>
            <div class="field<?= isset($errors[$key]) ? ' field--invalid' : '' ?>">
                <label class="field__label" for="<?= $key ?>"><?= escapeHtml($label) ?></label>
                <?php $value = $success ? '' : $data[$key]; ?>
                <?php if ($key === 'message'): ?>
                    <textarea class="field__input" id="<?= $key ?>" name="<?= $key ?>" rows="4" required minlength="10"><?= escapeHtml($value) ?></textarea>
                <?php else: ?>
                    <input class="field__input" id="<?= $key ?>" name="<?= $key ?>" type="<?= $key === 'email' ? 'email' : 'text' ?>" value="<?= escapeHtml($value) ?>" required<?= $key === 'name' ? ' minlength="2"' : '' ?>>
                <?php endif; ?>
                <span class="field__error" id="<?= $key ?>-error"><?= escapeHtml($errors[$key] ?? '') ?></span>
            </div>
            <?php endforeach; ?>
            <button class="button button--primary" type="submit">Надіслати</button>
        </form>
        <?php if ($success): ?>
            <div class="alert alert--success" role="status">Дякуємо! Повідомлення прийнято.</div>
            <div class="received">
                <h2>Отримані дані</h2>
                <?php foreach ($fields as $key => $label): ?>
                <p><strong><?= escapeHtml($label) ?>:</strong> <?= escapeHtml($data[$key]) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
<script type="module" src="feedback.js"></script>
</body>
</html>
