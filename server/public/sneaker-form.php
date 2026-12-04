<?php
declare(strict_types=1);
require_once __DIR__.'/../src/Auth.php';
require_once __DIR__.'/../src/View.php';
require_once __DIR__.'/../src/SneakerRepository.php';
$user=requireLogin();
$repo=new SneakerRepository(Database::connection());
$id=max(0,(int)($_GET['id']??0));
$old=$id?$repo->findById($id):null;
if($id && !$old){http_response_code(404);exit('Товар не знайдено');}
if($old && $user['role']!=='admin' && (string)$old['author_id']!==$user['id']){http_response_code(403);exit('Доступ заборонено');}
$brands=$repo->countByBrand();
$data=['name'=>$old['name']??'','brand_id'=>(string)($old['brand_id']??''),'price'=>(string)($old['price']??''),'image_url'=>$old['image_url']??''];
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
    checkCsrf();
    foreach($data as $key=>$value) $data[$key]=postText($key);
    if(mb_strlen($data['name'])<2 || mb_strlen($data['name'])>200) $errors['name']='Назва: від 2 до 200 символів';
    if(!in_array($data['brand_id'],array_map(fn($b)=>(string)$b['id'],$brands),true)) $errors['brand_id']='Оберіть бренд';
    if(!preg_match('/^\d{1,8}(\.\d{1,2})?$/D',$data['price'])) $errors['price']='Вкажіть невід’ємну ціну (до 2 десяткових знаків)';
    if(mb_strlen($data['image_url'])>500) $errors['image_url']='URL надто довгий';
    if(!$errors){
        $payload=$data; $payload['author_id']=(int)$user['id']; $payload['image_url']=$data['image_url']!==''?$data['image_url']:null;
        if($id) $repo->update($id,$payload);
        else $id=isset($_POST['favorite'])?$repo->createWithFavorite($payload,(int)$user['id']):$repo->create($payload);
        header('Location: catalog.php?saved='.$id); exit;
    }
    http_response_code(422);
}
pageStart($id?'Редагування товару #'.$id:'Додавання товару');
echo '<form method="post" class="feedback__form">'; csrfInput();
field('name','Назва',$data['name'],'text',$errors['name']??'');
echo '<label for="brand_id">Бренд</label><select class="field__input" id="brand_id" name="brand_id" required><option value="">Оберіть</option>';
foreach($brands as $brand) echo '<option value="'.(int)$brand['id'].'"'.($data['brand_id']===(string)$brand['id']?' selected':'').'>'.escapeHtml($brand['name']).'</option>';
echo '</select><span class="field__error">'.escapeHtml($errors['brand_id']??'').'</span>';
field('price','Ціна, грн',$data['price'],'text',$errors['price']??'');
echo '<label for="image_url">URL зображення (необов’язково)</label><input class="field__input" id="image_url" name="image_url" value="'.escapeHtml($data['image_url']).'"><span>'.escapeHtml($errors['image_url']??'').'</span>';
if(!$id) echo '<label><input type="checkbox" name="favorite" value="1"> Одразу додати в обране (транзакція)</label>';
echo '<button class="button button--primary">Зберегти</button></form><a href="catalog.php">До каталогу</a>';pageEnd();
