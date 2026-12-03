<?php
declare(strict_types=1);
require_once __DIR__.'/../src/Auth.php';
require_once __DIR__.'/../src/View.php';
require_once __DIR__.'/../src/Validator.php';
$name = $email = ''; $errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $name = postText('name'); $email = postText('email');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirm = is_string($_POST['confirm'] ?? null) ? $_POST['confirm'] : '';
    $errors = validateRegistration(compact('name','email','password','confirm'));
    if (!$errors) {
        try { (new UserRepository())->add($name, $email, $password); header('Location: login.php?registered=1'); exit; }
        catch (DomainException $e) { $errors['email'] = $e->getMessage(); }
    }
    http_response_code(422);
}
pageStart('Реєстрація');
echo '<form class="feedback__form" method="post">'; csrfInput();
field('name','Ім’я',$name,'text',$errors['name']??'');
field('email','Електронна пошта',$email,'email',$errors['email']??'');
field('password','Пароль','','password',$errors['password']??'');
field('confirm','Підтвердження пароля','','password',$errors['confirm']??'');
echo '<button class="button button--primary">Зареєструватися</button></form><a href="login.php">Вже є акаунт? Увійти</a>';
pageEnd();
