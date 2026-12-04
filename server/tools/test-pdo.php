<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli') exit;
require_once __DIR__.'/../src/SneakerRepository.php';
$pdo=Database::connection();
$repo=new SneakerRepository($pdo);
$stmt=$pdo->prepare('SELECT DATABASE() AS db, CURRENT_USER() AS account');
$stmt->execute();
$info=$stmt->fetch();
echo "PDO: OK | ".$info['db']." | ".$info['account'].PHP_EOL;
echo "Products: ".$repo->count()." | Page 1: ".count($repo->findAll(5,0))." | Page 2: ".count($repo->findAll(5,5)).PHP_EOL;
echo "Find by ID 1: ".($repo->findById(1)['name']??'not found').PHP_EOL;
echo "Search Nike: ".count($repo->search('Nike')).PHP_EOL;
if (isset($argv[1])) {
    require_once __DIR__.'/../src/UserRepository.php';
    $user=(new UserRepository())->findByEmail($argv[1]);
    echo $user ? "User in DB: ID ".$user['id']." | ".$user['email']." | role ".$user['role']." | password hash stored: ".(password_get_info($user['password_hash'])['algo']!==null?'yes':'no').PHP_EOL : "User not found".PHP_EOL;
}
