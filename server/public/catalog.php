<?php
declare(strict_types=1);
require_once __DIR__.'/../src/Auth.php';
require_once __DIR__.'/../src/View.php';
require_once __DIR__.'/../src/SneakerRepository.php';
$repo=new SneakerRepository(Database::connection());
$user=currentUser();
$q=is_string($_GET['q']??null)?trim($_GET['q']):'';
$total=$repo->count();
$pages=max(1,(int)ceil($total/5));
$page=max(1,min($pages,(int)($_GET['page']??1)));
$rows=$q!==''?$repo->search($q):$repo->findAll(5,($page-1)*5);
$brands=$repo->countByBrand();
pageStart('Каталог SneakerDrop — PDO');
echo '<p>Усього товарів: '.$total.'</p><p>';
foreach($brands as $brand) echo escapeHtml($brand['name']).': '.(int)$brand['total'].' &nbsp; ';
echo '</p><form method="get" class="feedback__form"><label>Пошук за назвою</label><input class="field__input" name="q" value="'.escapeHtml($q).'"><button class="button button--primary">Пошук</button></form><p><a href="catalog.php">Скинути пошук</a> | ';
echo $user?'<a href="sneaker-form.php">Додати товар</a> | <a href="account.php">Кабінет</a>':'<a href="login.php">Увійти</a>';
echo '</p>';
if(isset($_GET['saved'])) notice('Товар збережено. ID: '.(int)$_GET['saved'],'success');
if(isset($_GET['deleted'])) notice('Товар видалено. ID: '.(int)$_GET['deleted'],'success');
echo '<p>Знайдено на сторінці: '.count($rows).'</p><table style="width:100%;text-align:left"><thead><tr><th>ID</th><th>Назва</th><th>Бренд</th><th>Ціна, грн</th><th>Дії</th></tr></thead><tbody>';
foreach($rows as $r) {
    $id=(int)$r['id'];
    echo '<tr><td>'.$id.'</td><td>'.escapeHtml($r['name']).'</td><td>'.escapeHtml($r['brand_name']).'</td><td>'.escapeHtml((string)$r['price']).'</td><td>';
    if($user && ($user['role']==='admin'||(string)$r['author_id']===$user['id'])) {
        echo '<a href="sneaker-form.php?id='.$id.'">Редагувати</a><form method="post" action="sneaker-delete.php">';
        csrfInput(); echo '<input type="hidden" name="id" value="'.$id.'"><button type="submit">Видалити</button></form>';
    } else echo '—';
    echo '</td></tr>';
}
echo '</tbody></table>';
if($q==='') {
    echo '<p>Сторінка '.$page.' з '.$pages.' &nbsp; ';
    if($page>1) echo '<a href="?page='.($page-1).'">Назад</a> &nbsp; ';
    if($page<$pages) echo '<a href="?page='.($page+1).'">Далі</a>';
    echo '</p>';
}
pageEnd();
