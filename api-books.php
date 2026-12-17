<?php
require __DIR__ . '/config.php';
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');

function json_out(array $payload, int $code = 200): void {
    http_response_code($code);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    try {
        $rows = $pdo->query(
            'SELECT id,title,content,created_at,genre FROM books ORDER BY created_at DESC, id DESC'
        )->fetchAll();
        json_out(['ok' => true, 'data' => $rows]);
    } catch (Throwable $e) {
        json_out(['ok' => false, 'error' => 'db_error'], 500);
    }
}

$me = current_user();
if (!$me)                       json_out(['ok' => false, 'error' => 'unauthorized'], 401);
if ($me['role'] !== 'admin')    json_out(['ok' => false, 'error' => 'forbidden'], 403);

$csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!hash_equals($_SESSION['csrf'], $csrf)) json_out(['ok' => false, 'error' => 'csrf'], 403);

$body = file_get_contents('php://input');
$in = json_decode($body ?: 'null', true);
if (!is_array($in)) $in = $_POST;

$id      = isset($in['id']) ? (int)$in['id'] : 0;
$title   = trim((string)($in['title']   ?? ''));
$content = trim((string)($in['content'] ?? ''));
$genre   = (string)($in['genre'] ?? '');

if ($method === 'POST') {
    $errors = validate_book($title, $content, $genre);
    if ($errors) json_out(['ok' => false, 'error' => 'validation', 'fields' => $errors], 422);
    $st = $pdo->prepare('INSERT INTO books (title, content, created_at, genre) VALUES (?,?,NOW(),?)');
    $st->execute([$title, $content, $genre]);
    json_out(['ok' => true, 'id' => (int)$pdo->lastInsertId()], 201);
}

if ($method === 'PUT' || $method === 'PATCH') {
    if ($id <= 0) json_out(['ok' => false, 'error' => 'bad_id'], 400);
    $errors = validate_book($title, $content, $genre);
    if ($errors) json_out(['ok' => false, 'error' => '