<?php
declare(strict_types=1);
// Only disposable accounts created by the local PR18 audit script.
if (PHP_SAPI !== 'cli') exit;
require_once __DIR__.'/../src/Database.php';
$email = $argv[2] ?? '';
$action = $argv[1] ?? '';
if (!preg_match('/^pr18-audit-[a-f0-9]{12}@example\.test$/D',$email)) exit("Invalid audit account\n");
$pdo=Database::connection();
$stmt=$pdo->prepare('SELECT id, password_hash, role FROM users WHERE email=:email');
$stmt->execute(['email'=>$email]);$user=$stmt->fetch();
if (!$user) exit("Audit user not found\n");
if ($action==='status') {
    echo "Password hash stored: ".(password_get_info($user['password_hash'])['algo']!==null?'yes':'no').PHP_EOL;
    echo "Role: ".$user['role'].PHP_EOL;
} elseif ($action==='promote') {
    $stmt=$pdo->prepare("UPDATE users SET role='admin' WHERE id=:id");
    $stmt->execute(['id'=>$user['id']]);echo "Disposable audit account: admin".PHP_EOL;
} elseif ($action==='cleanup') {
    $pdo->beginTransaction();
    try {
        $stmt=$pdo->prepare('DELETE FROM sneakers WHERE author_id=:id');
        $stmt->execute(['id'=>$user['id']]);
        $stmt=$pdo->prepare('DELETE FROM users WHERE id=:id');
        $stmt->execute(['id'=>$user['id']]);
        $pdo->commit();echo "Disposable audit account and its test products removed".PHP_EOL;
    } catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
} else exit("Unknown action\n");
