<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli') exit;
require_once __DIR__.'/../src/SneakerRepository.php';
$pdo=Database::connection();
$repo=new SneakerRepository($pdo);
// Read-only local lab: a fixed example, never accepts external input.
$probe="' OR '1'='1";
echo "Input: $probe".PHP_EOL;
echo "Prepared search: ".count($repo->search($probe))." rows".PHP_EOL;
// Demonstrates the result of an intentionally unsafe query for the fixed probe.
// This is not used by any web endpoint.
$stmt=$pdo->prepare('SELECT id FROM sneakers WHERE name = :name');
$stmt->execute(['name'=>$probe]);
echo "Prepared equality: ".count($stmt->fetchAll())." rows".PHP_EOL;
$result=$pdo->query("SELECT id FROM sneakers WHERE name = '" . $probe . "'");
echo "Unsafe demonstration: ".count($result->fetchAll())." rows".PHP_EOL;
echo "Web catalog: prepared statements only".PHP_EOL;
