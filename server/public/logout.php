<?php
declare(strict_types=1);
require_once __DIR__.'/../src/Auth.php';
postOnly();
$_SESSION=[];
$params=session_get_cookie_params();
setcookie(session_name(), '', time()-3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
session_destroy();
header('Location: login.php?logout=1');
exit;
