<?php
declare(strict_types=1);
require_once __DIR__.'/UserRepository.php';

function apiSession(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    ini_set('session.use_strict_mode', '1');
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'httponly'=>true, 'secure'=>$https, 'samesite'=>'Lax', 'path'=>'/',
    ]);
    session_start();
    header('Cache-Control: no-store');
}
function apiUser(): ?array {
    apiSession();
    $id = $_SESSION['user_id'] ?? null;
    return is_string($id) ? (new UserRepository())->findById($id) : null;
}
function publicUser(array $user): array {
    return ['id'=>(int)$user['id'], 'name'=>$user['name'], 'email'=>$user['email'], 'role'=>$user['role']];
}
function requireAuth(): array {
    $user = apiUser();
    if (!$user) jsonError(401, 'Потрібно увійти');
    return $user;
}
function requireRole(string $role): array {
    $user = requireAuth();
    if ($user['role'] !== $role) jsonError(403, 'Недостатньо прав');
    return $user;
}
function requireOwnerOrAdmin(array $user, array $record): void {
    if ($user['role'] !== 'admin' && (string)$record['author_id'] !== (string)$user['id'])
        jsonError(403, 'Недостатньо прав для зміни чужого товару');
}
function apiCsrfToken(): string {
    apiSession();
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function requireCsrf(): void {
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || !hash_equals(apiCsrfToken(), $token))
        jsonError(403, 'Недійсний CSRF-токен');
}
function authResponse(array $user): array {
    return ['data'=>publicUser($user), 'csrf'=>apiCsrfToken()];
}
function authText(array $body, string $key, bool $trim = true): string {
    $value = $body[$key] ?? '';
    if (!is_string($value)) return '';
    return $trim ? trim($value) : $value;
}
function handleAuth(string $action): never {
    apiSession();
    $repo = new UserRepository();
    if ($action === 'me') json(200, authResponse(requireAuth()));
    if ($action === 'logout') {
        requireAuth();
        requireCsrf();
        $_SESSION = [];
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'=>time()-3600, 'path'=>$params['path'],
            'secure'=>$params['secure'], 'httponly'=>true, 'samesite'=>'Lax',
        ]);
        session_destroy();
        noContent();
    }
    $body = readJson();
    $email = strtolower(authText($body, 'email'));
    $password = authText($body, 'password', false);
    if ($action === 'register') {
        $data = ['name'=>authText($body,'name'), 'email'=>$email, 'password'=>$password, 'confirm'=>authText($body,'confirm',false)];
        $errors = validateRegistration($data);
        if (mb_strlen($data['name']) > 100) $errors['name'] = 'Ім’я: максимум 100 символів';
        if (strlen($email) > 255) $errors['email'] = 'Пошта: максимум 255 символів';
        if ($errors) jsonError(422, 'Помилка валідації', $errors);
        try { $repo->add($data['name'], $email, $password); }
        catch (DomainException $e) { jsonError(422, 'Помилка валідації', ['email'=>'Ця пошта вже зареєстрована']); }
        json(201, ['data'=>publicUser($repo->findByEmail($email))]);
    }
    $user = $repo->findByEmail($email);
    // Однакова відповідь для неіснуючої пошти та неправильного пароля.
    $hash = $user['password_hash'] ?? '$2y$12$Lvy6iDHjU4L/yU3VFT3K9udbkDd7a806LV2jAfuW5AeCgJG5CLo7q';
    $valid = strlen($password) <= 72 && !str_contains($password, "\0") && password_verify($password, $hash);
    if (!$user || !$valid) jsonError(401, 'Неправильна пошта або пароль');
    session_regenerate_id(true);
    $_SESSION = ['user_id'=>$user['id'], 'role'=>$user['role'], 'csrf'=>bin2hex(random_bytes(32))];
    json(200, authResponse($user));
}
