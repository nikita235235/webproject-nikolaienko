<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli') exit;
require_once __DIR__.'/../src/SneakerRepository.php';
$pdo=Database::connection();
$repo=new SneakerRepository($pdo);
$stmt=$pdo->prepare('SELECT id FROM brands ORDER BY id LIMIT 1');$stmt->execute();$brand=$stmt->fetchColumn();
$stmt=$pdo->prepare('SELECT id FROM users ORDER BY id LIMIT 1');$stmt->execute();$user=$stmt->fetchColumn();
if(!$brand||!$user) exit("Run PR15 seed first.".PHP_EOL);
$data=['brand_id'=>(int)$brand,'author_id'=>(int)$user,'name'=>'PR16 transaction '.bin2hex(random_bytes(4)),'price'=>'1234.00','image_url'=>null];
$id=$repo->createWithFavorite($data,(int)$user);
$stmt=$pdo->prepare('SELECT COUNT(*) FROM favorites WHERE user_id=:user AND sneaker_id=:id');
$stmt->execute(['user'=>$user,'id'=>$id]);
echo "COMMIT: sneaker #$id, favorite rows = ".$stmt->fetchColumn().PHP_EOL;
$repo->delete($id);
$before=$repo->count();
try {
    // user_id 0 does not exist in PR15: the second INSERT must fail.
    $repo->createWithFavorite($data,0);
    echo "FAIL: expected FK error".PHP_EOL;
} catch(PDOException $e) {
    if(($e->errorInfo[1]??null)!==1452) throw $e;
    echo "Second INSERT: foreign key rejected (1452)".PHP_EOL;
}
$after=$repo->count();
echo "Sneakers before: $before | after: $after".PHP_EOL;
echo "ROLLBACK: ".($before===$after && !$repo->search($data['name'])?'PASS':'FAIL').PHP_EOL;
