<?php
declare(strict_types=1);
require_once __DIR__.'/../src/Auth.php';
require_once __DIR__.'/../src/View.php';
$user=requireRole('admin');
pageStart('Адміністрування');
notice('Доступ дозволено. Роль: admin','success');
echo '<p>Користувачів: '.count((new UserRepository())->all()).'</p><a href="account.php">До кабінету</a>';
pageEnd();
