<?php
declare(strict_types=1);
require_once __DIR__.'/../../src/SneakerRepository.php';
require_once __DIR__.'/../../src/Validator.php';
require_once __DIR__.'/../../src/ApiAuth.php';

function json(int $status, array $payload): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}
function jsonError(int $status, string $message, array $fields = []): never {
    json($status, ['error' => ['message' => $message, 'fields' => (object)$fields]]);
}
function noContent(): never { http_response_code(204); exit; }

set_exception_handler(function (Throwable $error): void {
    error_log($error->getMessage());
    jsonError(500, 'Не вдалося обробити запит');
});

// Дозволяємо лише відомі джерела; cookie передаються з credentials.
$allowedOrigins = ['http://localhost:5173', 'http://127.0.0.1:5173'];
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
header('Vary: Origin');
if ($origin !== '') {
    if (!in_array($origin, $allowedOrigins, true)) jsonError(403, 'Джерело не дозволено');
    header('Access-Control-Allow-Origin: '.$origin);
    header('Access-Control-Allow-Methods: GET, POST, PATCH, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-CSRF-Token');
    header('Access-Control-Allow-Credentials: true');
}
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = preg_replace('~^/api(?:/index\\.php)?(?:/|$)~', '', $path);
$parts = explode('/', trim($path, '/'));
$resource = $parts[0] ?? '';
$action = $resource === 'auth' ? ($parts[1] ?? '') : '';
$id = isset($parts[1]) && ctype_digit($parts[1]) && (int)$parts[1] > 0 ? (int)$parts[1] : null;
if ($resource === 'auth') {
    if (count($parts) !== 2 || !in_array($action,['register','login','logout','me'],true))
        jsonError(404, 'Ресурс не знайдено');
} elseif (count($parts) > 2 || (count($parts) === 2 && $id === null) ||
    !in_array($resource, ['sneakers','brands','feedback'], true) ||
    ($resource !== 'sneakers' && $id !== null)) jsonError(404, 'Ресурс не знайдено');

$methods = match ($resource) {
    'auth' => $action === 'me' ? ['GET','OPTIONS'] : ['POST','OPTIONS'],
    'sneakers' => $id === null ? ['GET','POST','OPTIONS'] : ['GET','PATCH','DELETE','OPTIONS'],
    'brands' => ['GET','OPTIONS'],
    'feedback' => ['POST','OPTIONS'],
};
header('Allow: '.implode(', ', $methods));
if (!in_array($method, $methods, true)) jsonError(405, 'Метод не підтримується');
if ($method === 'OPTIONS') noContent();

// Запити з JSON повинні мати правильний Content-Type.
if (in_array($method,['POST','PATCH'],true) && !($resource === 'auth' && $action === 'logout')
    && strtolower(trim(explode(';',$_SERVER['CONTENT_TYPE'] ?? '')[0])) !== 'application/json')
    jsonError(415, 'Очікується application/json');

function readJson(): array {
    $raw = file_get_contents('php://input', false, null, 0, 65537);
    if ($raw === false || strlen($raw) > 65536) jsonError(413, 'Завелике тіло запиту');
    try { $value = json_decode($raw, false, 512, JSON_THROW_ON_ERROR); }
    catch (JsonException $e) { jsonError(400, 'Некоректний JSON'); }
    if (!is_object($value)) jsonError(400, 'Очікується JSON-об’єкт');
    return (array)$value;
}
function queryText(string $name, string $default = ''): string {
    $value = $_GET[$name] ?? $default;
    if (!is_string($value)) jsonError(422, 'Некоректний параметр', [$name=>'Очікується рядок']);
    return trim($value);
}
function queryInt(string $name, int $default, int $min, int $max): int {
    $value = queryText($name, (string)$default);
    if (!ctype_digit($value) || (float)$value < $min || (float)$value > $max)
        jsonError(422, 'Некоректний параметр', [$name=>'Значення поза межами']);
    return (int)$value;
}
if ($resource === 'auth') handleAuth($action);
if ($resource === 'feedback') {
    $body = readJson();
    $data = [];
    foreach (['name','email','size','message'] as $key) {
        $data[$key] = is_scalar($body[$key] ?? null) ? trim((string)$body[$key]) : '';
    }
    $errors = validateFeedback($data);
    if ($errors) jsonError(422, 'Помилка валідації', $errors);
    // Як у ПР13, підтверджуємо прийняття валідної форми (без постійного збереження).
    if (queryText('fail') === '1') jsonError(500, 'Тестова помилка сервера');
    json(201, ['data'=>['success'=>true]]);
}

$actor = null;
if ($resource === 'sneakers' && $method !== 'GET') {
    $actor = requireAuth();
    requireCsrf();
}
$repo = new SneakerRepository(Database::connection());
$brands = $repo->countByBrand();
if ($resource === 'brands') json(200, ['data'=>$brands]);
if ($method === 'GET' && $id === null) {
    $page = queryInt('page', 1, 1, 1000000);
    $limit = queryInt('limit', 5, 1, 100);
    $category = queryInt('category', 0, 0, 2147483647);
    $query = queryText('q');
    $sort = queryText('sort', 'title');
    if (!in_array($sort, ['title','price-asc','price-desc','newest'], true))
        jsonError(422, 'Некоректне сортування', ['sort'=>'Невідомий варіант']);
    $result = $repo->findPage($category ?: null, $query, $sort, $limit, ($page-1)*$limit);
    json(200, ['data'=>$result['data'], 'meta'=>[
        'page'=>$page, 'limit'=>$limit, 'total'=>$result['total'],
        'pages'=>max(1, (int)ceil($result['total']/$limit)), 'brands'=>$brands,
    ]]);
}
$old = $id !== null ? $repo->findById($id) : null;
if ($id !== null && !$old) jsonError(404, 'Товар не знайдено');
if ($method === 'GET') json(200, ['data'=>$old]);
// Власник або адміністратор може редагувати та видаляти.
if ($old && $actor) requireOwnerOrAdmin($actor, $old);
if ($method === 'DELETE') { $repo->delete($id); noContent(); }
$body = readJson();
$body = array_intersect_key($body, array_flip(['name','brand_id','price','image_url']));
$data = array_replace($old ?? [], $body);
$errors = validateSneaker($data, $brands);
if ($errors) jsonError(422, 'Помилка валідації', $errors);
$data['name'] = trim($data['name']);
$data['brand_id'] = (int)$data['brand_id'];
$data['image_url'] = ($data['image_url'] ?? '') !== '' ? $data['image_url'] : null;
if ($method === 'POST') {
    $data['author_id'] = (int)$actor['id']; // Автор лише з серверної сесії.
    $id = $repo->create($data);
    header('Location: /api/sneakers/'.$id);
    json(201, ['data'=>$repo->findById($id)]);
}
$repo->update($id, $data);
json(200, ['data'=>$repo->findById($id)]);
