<?php
declare(strict_types=1);
require_once __DIR__.'/../src/Auth.php';
require_once __DIR__.'/../src/SneakerRepository.php';
$user=requireLogin(); postOnly();
$repo=new SneakerRepository(Database::connection());
$id=(int)postText('id');
$row=$repo->findById($id);
if(!$row){http_response_code(404);exit('Товар не знайдено');}
if($user['role']!=='admin' && (string)$row['author_id']!==$user['id']){http_response_code(403);exit('Доступ заборонено');}
$repo->delete($id);
header('Location: catalog.php?deleted='.$id);exit;
