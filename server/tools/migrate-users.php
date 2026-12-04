<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli') exit;
require_once __DIR__.'/../src/Database.php';
$path=__DIR__.'/../data/users.json';
if(!is_file($path)) exit("No legacy users.json; nothing to import.".PHP_EOL);
$users=json_decode(file_get_contents($path),true,512,JSON_THROW_ON_ERROR);
$pdo=Database::connection();
$find=$pdo->prepare('SELECT id FROM users WHERE email=:email');
$insert=$pdo->prepare('INSERT INTO users (name,email,password_hash,role,image) VALUES (:name,:email,:hash,:role,:image)');
$added=0;$skipped=0;
$pdo->beginTransaction();
try {
    foreach($users as $u){
        $email=strtolower($u['email']);
        $find->execute(['email'=>$email]);
        if($find->fetchColumn()){++$skipped;continue;}
        $insert->execute(['name'=>$u['name'],'email'=>$email,'hash'=>$u['password_hash'],'role'=>$u['role']==='admin'?'admin':'user','image'=>$u['image']??null]);
        ++$added;
    }
    $pdo->commit();
} catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
echo "Imported: $added | existing emails skipped: $skipped".PHP_EOL;
