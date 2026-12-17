<?php
require __DIR__ . '/config.php';
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');

try {
    $rows = $pdo->query(
        'SELECT id, title, content, created_at, genre FROM books ORDER BY created_at DESC, id DESC'
    )->fetchAll();
    echo json_encode(['ok' => true, 'data' => $rows], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'db_error'], JSON_UNESCAPED_UNICODE);
}