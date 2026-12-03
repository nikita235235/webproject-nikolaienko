<?php
declare(strict_types=1);
require __DIR__ . '/../src/Validator.php';
$valid = ['name' => 'Нікіта', 'email' => 'test@example.com', 'size' => '43', 'message' => 'Чи є взуття в наявності?'];
$cases = [
    'valid' => [$valid, []],
    'empty' => [array_fill_keys(array_keys($valid), ''), ['name','email','size','message']],
    'wrong' => [array_replace($valid, ['name'=>'Н', 'email'=>'bad', 'size'=>'49', 'message'=>'short']), ['name','email','size','message']],
    'fraction' => [array_replace($valid, ['size'=>'42.5']), ['size']],
    'unicode' => [array_replace($valid, ['name'=>'Я']), ['name']],
];
foreach ($cases as $name => [$data, $expected]) {
    $actual = array_keys(validateFeedback($data));
    if ($actual !== $expected) { echo "FAIL: $name\n"; exit(1); }
    echo "PASS: $name\n";
}
