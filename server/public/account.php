<?php
declare(strict_types=1);
require_once __DIR__.'/../src/Auth.php';
require_once __DIR__.'/../src/View.php';
require_once __DIR__.'/../src/Upload.php';
$user=requireLogin(); $message=''; $kind='success';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    try {
        $name=saveImage($_FILES['image']??[]);
        (new UserRepository())->update($user['id'],['image'=>$name]);
        $old=$user['image']??null;
        if (is_string($old) && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D',$old)) @unlink(__DIR__.'/../uploads/'.$old);
        $user=currentUser(); $message='Зображення завантажено: '.$name;
    } catch (DomainException $e) { http_response_code(422); $message=$e->getMessage(); $kind='error'; }
}
pageStart('Особистий кабінет');
echo '<p>Користувач: '.escapeHtml($user['name']).'</p><p>Роль: '.escapeHtml($user['role']).'</p>';
if (!empty($user['image'])) echo '<img alt="Фото профілю" style="max-width:180px;max-height:180px;object-fit:contain" src="image.php">';
if ($message) notice($message,$kind);
echo '<form method="post" enctype="multipart/form-data" class="feedback__form">'; csrfInput();
echo '<label for="image">Завантаження зображення (до 2 МБ)</label><input id="image" name="image" type="file" required><button class="button button--primary">Завантажити</button></form>';
echo '<a href="admin.php">Адміністрування</a><form method="post" action="logout.php">'; csrfInput();
echo '<button class="button button--secondary">Вийти</button></form>'; pageEnd();
