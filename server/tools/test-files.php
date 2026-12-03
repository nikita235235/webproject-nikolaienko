<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') exit;
$dir=__DIR__.'/../data';
if (!is_dir($dir)) mkdir($dir,0700,true);
file_put_contents($dir.'/fake.jpg', '<?php echo "TEST"; ?>');
file_put_contents($dir.'/large.jpg', str_repeat('x', 2*1024*1024+1));
file_put_contents($dir.'/valid.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAKAAAAB4CAIAAAD6wG44AAABMElEQVR4nO3RwQnAIADAwNq3S7m6kzmFCOFugkDGXvOj638dwF0GxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcZ3CcwXEGxxkcdwBSjwH/jEVcEwAAAABJRU5ErkJggg=='));
echo "Created data/valid.png, data/fake.jpg and data/large.jpg\n";
