<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') exit;
require __DIR__.'/../src/UserRepository.php';
$repo=new UserRepository();
$user=$repo->findByEmail($argv[1]??'');
if (!$user) { exit("User not found\n"); }
$repo->update($user['id'],['role'=>'admin']);
echo "Role updated: admin\n";
