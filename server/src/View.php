<?php
declare(strict_types=1);
require_once __DIR__ . '/Response.php';
function pageStart(string $title): void {
    echo '<!doctype html><html lang="uk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.escapeHtml($title).'</title><link rel="stylesheet" href="style.css"></head><body><header class="header"><a class="header__logo" href="index.php">SneakerDrop</a><a class="button button--secondary" href="index.php">Головна</a></header><main class="main-content"><section class="feedback"><h1>'.escapeHtml($title).'</h1>';
}
function pageEnd(): void { echo '</section></main></body></html>'; }
function field(string $name, string $label, string $value='', string $type='text', string $error=''): void {
    echo '<div class="field'.($error !== '' ? ' field--invalid':'').'"><label class="field__label" for="'.$name.'">'.escapeHtml($label).'</label><input class="field__input" id="'.$name.'" name="'.$name.'" type="'.$type.'" value="'.escapeHtml($value).'" required><span class="field__error">'.escapeHtml($error).'</span></div>';
}
function notice(string $message, string $kind='error'): void { echo '<div class="alert alert--'.$kind.'">'.escapeHtml($message).'</div>'; }
