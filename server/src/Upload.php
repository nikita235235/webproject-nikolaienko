<?php
declare(strict_types=1);
function saveImage(array $file): string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new DomainException('Помилка завантаження файлу або перевищено розмір');
    }
    if ($file['size'] > 2 * 1024 * 1024) throw new DomainException('Файл більший за 2 МБ');
    $types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    $mime=mime_content_type($file['tmp_name']);
    if (!isset($types[$mime]) || getimagesize($file['tmp_name']) === false) throw new DomainException('Недозволений тип файлу. Оберіть JPEG, PNG або WebP.');
    $name=bin2hex(random_bytes(16)).'.'.$types[$mime];
    $dir=__DIR__.'/../uploads';
    if (!is_dir($dir)) mkdir($dir,0700,true);
    if (!move_uploaded_file($file['tmp_name'],$dir.'/'.$name)) throw new RuntimeException('Не вдалося зберегти файл');
    return $name;
}
