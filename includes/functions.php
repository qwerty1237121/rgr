<?php
declare(strict_types=1);

function e(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function current_user(): ?array {
    global $pdo;
    if (empty($_SESSION['user_id'])) return null;
    $stmt = $pdo->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
    $stmt->execute([(int)$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}

function require_admin(): array {
    $u = current_user();
    if (!$u) { http_response_code(401); exit('Unauthorized'); }
    if ($u['role'] !== 'admin') { http_response_code(403); exit('Forbidden'); }
    return $u;
}

function require_login(): array {
    $u = current_user();
    if (!$u) { header('Location: login.php', true, 303); exit; }
    return $u;
}

function count_books(array $books): int { return count($books); }

function avg_title_length(array $books): float {
    if (!$books) return 0.0;
    $sum = 0;
    foreach ($books as $b) $sum += mb_strlen((string)$b['title'], 'UTF-8');
    return $sum / count($books);
}

function genre_stats(array $books): array {
    $out = [];
    foreach ($books as $b) {
        $g = $b['genre'];
        $out[$g] = ($out[$g] ?? 0) + 1;
    }
    arsort($out);
    return $out;
}

function max_genres(array $stats): array {
    if (!$stats) return ['genres' => [], 'max' => 0];
    $max = max($stats);
    $genres = [];
    foreach ($stats as $g => $n) if ($n === $max) $genres[] = $g;
    return ['genres' => $genres, 'max' => $max];
}

function validate_book(string $title, string $content, string $genre): array {
    $errors = [];
    $tlen = mb_strlen($title, 'UTF-8');
    if ($tlen < 3 || $tlen > 120)  $errors['title']   = 'Заголовок: от 3 до 120 символов.';
    $clen = mb_strlen($content, 'UTF-8');
    if ($clen < 20 || $clen > 3000) $errors['content'] = 'Описание: от 20 до 3000 символов.';
    if (!in_array($genre, ['Роман','Рассказ','Поэзия'], true))
        $errors['genre'] = 'Жанр должен быть одним из: Роман, Рассказ, Поэзия.';
    return $errors;
}