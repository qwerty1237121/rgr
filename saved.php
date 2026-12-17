<?php
require __DIR__ . '/config.php';
$pageTitle = 'Избранное';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        http_response_code(403); exit('CSRF');
    }
    $action = $_POST['action'] ?? '';
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id === false || $id === null) { http_response_code(400); exit('Bad id'); }

    $_SESSION['favorites'] ??= [];
    if ($action === 'add' && !in_array($id, $_SESSION['favorites'], true)) {
        $_SESSION['favorites'][] = $id;
    } elseif ($action === 'remove') {
        $_SESSION['favorites'] = array_values(array_diff($_SESSION['favorites'], [$id]));
    }
    header('Location: saved.php', true, 303);
    exit;
}

$ids = $_SESSION['favorites'] ?? [];
$books = [];
if ($ids) {
    $ph = implode(',', array_fill(0, count($ids), '?'));
    $st = $pdo->prepare("SELECT * FROM books WHERE id IN ($ph) ORDER BY created_at DESC, id DESC");
    $st->execute($ids);
    $books = $st->fetchAll();
    $found = array_map('intval', array_column($books, 'id'));
    $_SESSION['favorites'] = array_values(array_intersect($ids, $found));
}

include __DIR__ . '/includes/header.php';
?>
<h1>Избранное</h1>
<?php if (!$books): ?>
  <p>Пусто. Добавьте книги из <a href="catalog.php">каталога</a>.</p>
<?php else: ?>
  <ul>
  <?php foreach ($books as $b): ?>
    <li>
      <a href="detail.php?id=<?= (int)$b['id'] ?>"><?= e($b['title']) ?></a>
      (<?= e($b['genre']) ?>)
      <form method="post" action="saved.php" style="display:inline">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <input type="hidden" name="action" value="remove">
        <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
        <button type="submit">Убрать</button>
      </form>
    </li>
  <?php endforeach; ?>
  </ul>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>