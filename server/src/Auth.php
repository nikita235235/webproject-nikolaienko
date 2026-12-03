<?php
declare(strict_types=1);
require_once __DIR__ . '/UserRepository.php';
require_once __DIR__ . '/Response.php';
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly'=>true, 'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite'=>'Lax', 'path'=>'/']);
session_start();
function currentUser(): ?array {
    return isset($_SESSION['user_id']) ? (new UserRepository())->findById($_SESSION['user_id']) : null;
}
function requireLogin(): array {
    $user = currentUser();
    if (!$user) { header('Location: login.php'); exit; }
    return $user;
}
function requireRole(string $role): array {
    $user = requireLogin();
    if ($user['role'] !== $role) { http_response_code(403); exit('403 — Доступ заборонено. Потрібна роль admin.'); }
    return $user;
}
function csrfToken(): string {
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function checkCsrf(): void {
    if (!hash_equals(csrfToken(), postText('csrf'))) { http_response_code(403); exit('Недійсний токен форми'); }
}
function csrfInput(): void {
    echo '<input type="hidden" name="csrf" value="'.escapeHtml(csrfToken()).'">';
}
function postOnly(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Allow: POST'); http_response_code(405); exit; }
    checkCsrf();
}
