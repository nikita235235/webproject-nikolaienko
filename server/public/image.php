<?php
declare(strict_types=1);
require_once __DIR__.'/../src/Auth.php';
$user=requireLogin();
$name=$user['image']??'';
if (!preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D',$name)) { http_response_code(404); exit; }
$path=__DIR__.'/../uploads/'.$name;
if (!is_file($path)) { http_response_code(404); exit; }
header('Content-Type: '.mime_content_type($path));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($path);
