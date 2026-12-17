<?php
require __DIR__ . '/config.php';
$pageTitle = 'Книга';

$raw = $_GET['id'] ?? null;
if (!is_string($raw) && !is_int($raw)) {
    http_response_code(400); exit('Bad Request');
}
if (!ctype_digit((string)$raw) || (int)$raw < 1) {
    http_response_code(400); exit('Bad Request');
}
$id = (int)$raw;

$stmt = $pdo->prepare('SELECT * FROM books WHERE id = ?');
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    http_response_code(404);
    include __DIR__ . '/includes/header.php';
    echo '<h1>404 — Книга не найдена</h1><p><a href="catalog.php">← Каталог</a></p>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

include __DIR__ . '/includes/header.php';
?>
<article>
  <h1><?= e($book['title']) ?></h1>
  <p><span class="genre"><?= e($book['genre']) ?></span>
     · <time><?= e($book['created_at']) ?></time></p>
  <p><?= nl2br(e($book['content'])) ?></p>
</article>

<form method="post" action="saved.php">
  <input type="hidden" name="csrf"   value="<?= e($_SESSION['csrf']) ?>">
  <input type="hidden" name="action" value="add">
  <input type="hidden" name="id"     value="<?= (int)$book['id'] ?>">
  <button type="submit">В избранное</button>
</form>

<p><a href="catalog.php">← Каталог</a></p>
<?php include __DIR__ . '/includes/footer.php'; ?>