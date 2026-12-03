<?php
declare(strict_types=1);
require_once __DIR__.'/../src/Auth.php';
require_once __DIR__.'/../src/View.php';
$email=''; $error='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $email=postText('email');
    $password=is_string($_POST['password']??null)?$_POST['password']:'';
    $user=(new UserRepository())->findByEmail($email);
    if ($user && password_verify($password,$user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']=$user['id']; $_SESSION['role']=$user['role'];
        unset($_SESSION['csrf']);
        header('Location: account.php'); exit;
    }
    http_response_code(401); $error='Неправильна пошта або пароль';
}
pageStart('Вхід');
if (isset($_GET['registered'])) notice('Реєстрація успішна. Увійдіть.','success');
if (isset($_GET['logout'])) notice('Ви вийшли з акаунта.','success');
if ($error) notice($error);
echo '<form method="post" class="feedback__form">'; csrfInput();
field('email','Електронна пошта',$email,'email'); field('password','Пароль','','password');
echo '<button class="button button--primary">Увійти</button></form><a href="register.php">Реєстрація</a>';
pageEnd();
