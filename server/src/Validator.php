<?php
declare(strict_types=1);

function validateFeedback(array $data): array
{
    $errors = [];
    if ($data['name'] === '') {
        $errors['name'] = 'Вкажіть ім’я';
    } elseif (mb_strlen($data['name'], 'UTF-8') < 2 || mb_strlen($data['name'], 'UTF-8') > 100) {
        $errors['name'] = 'Ім’я закоротке (мінімум 2 символи)';
    }

    if (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false
        || preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/uD', $data['email']) !== 1) {
        $errors['email'] = 'Некоректна адреса пошти (приклад: name@example.com)';
    }

    $size = $data['size'];
    if ($size === '') {
        $errors['size'] = 'Вкажіть розмір взуття';
    } elseif (!is_numeric($size) || (float)$size < 35 || (float)$size > 48
        || floor((float)$size) !== (float)$size) {
        $errors['size'] = 'Розмір має бути цілим числом від 35 до 48';
    }

    if (mb_strlen($data['message'], 'UTF-8') < 10) {
        $errors['message'] = 'Повідомлення закоротке (мінімум 10 символів)';
    }
    return $errors;
}

function validateRegistration(array $data): array {
    $errors = [];
    if (mb_strlen($data['name'], 'UTF-8') < 2 || mb_strlen($data['name'], 'UTF-8') > 100) $errors['name'] = 'Ім’я має містити від 2 до 100 символів';
    if (strlen($data['email']) > 255 || filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) $errors['email'] = 'Некоректна адреса пошти';
    if (mb_strlen($data['password'], 'UTF-8') < 8 || strlen($data['password']) > 72 || str_contains($data['password'], "\0")) $errors['password'] = 'Пароль: мінімум 8 символів, максимум 72 байти';
    if ($data['password'] !== $data['confirm']) $errors['confirm'] = 'Паролі не збігаються';
    return $errors;
}

function validateSneaker(array $data, array $brands): array {
    $errors = [];
    if (!is_string($data['name'] ?? null) || mb_strlen(trim($data['name'])) < 2 || mb_strlen(trim($data['name'])) > 200)
        $errors['name'] = 'Назва: від 2 до 200 символів';
    $brand = $data['brand_id'] ?? null;
    if ((!is_int($brand) && !is_string($brand)) || !in_array((string)$brand, array_map(fn($b) => (string)$b['id'], $brands), true))
        $errors['brand_id'] = 'Оберіть наявний бренд';
    $price = $data['price'] ?? null;
    if ((!is_int($price) && !is_float($price) && !is_string($price)) || !preg_match('/^\d{1,8}(\.\d{1,2})?$/D', (string)$price))
        $errors['price'] = 'Ціна має бути невід’ємною, до 2 десяткових знаків';
    $image = $data['image_url'] ?? null;
    if ($image !== null && (!is_string($image) || mb_strlen($image) > 500))
        $errors['image_url'] = 'URL зображення: максимум 500 символів';
    return $errors;
}
