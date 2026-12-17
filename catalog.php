<?php
require __DIR__ . '/config.php';
$pageTitle = 'Каталог';

$PAGE_SIZE = 4;
$GENRES   = ['Роман','Рассказ','Поэзия'];
$SORTS    = [
    'new'   => 'created_at DESC, id DESC',
    'old'   => 'created_at ASC, id ASC',
    'title' => 'title ASC, id ASC',
];

$errors = [];

$q = $_GET['q'] ?? '';
if (!is_string($q))                $errors[] = 'q: должен быть строкой';
else { $q = trim($q); if (mb_strlen($q, 'UTF-8') > 100) $errors[] = 'q: максимум 100 символов'; }

$genre = $_GET['genre'] ?? '';
if (!is_string($genre))                 $errors[] = 'genre: некорректный';
elseif ($genre !== '' && !in_array($genre, $GENRES, true)) $errors[] = 'genre: недопустимое значение';

$sort = $_GET['sort'] ?? 'new';
if (!is_string($sort) || !array_key_exists($sort, $SORTS)) {
    http_response_code(400);
    include __DIR__ . '/includes/header.php';
    echo '<h1>400 — Некорректный sort</h1>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$page = $_GET['page'] ?? '1';
if (!is_string($page) || !ctype_digit($page) || (int)$page < 1) {
    $errors[] = 'page: должен быть целым ≥ 1';
} else {
    $page = (int)$page;
}

if ($errors) {
    http_response_code(400);
    include __DIR__ . '/includes/header.php';
    echo '<h1>400 — Некорректные параметры</h1><ul>';
    foreach ($errors as $er) echo '<li>' . e($er) . '</li>';
    echo '</ul>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$where = []; $params = [];
if ($q !== '')      { $where[] = 'title LIKE ?'; $params[] = '%' . $q . '%'; }
if ($genre !== '')  { $where[] = 'genre = ?';    $params[] = $genre; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM books $whereSql");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pages = max(1, (int)ceil($total / $PAGE_SIZE));
if ($page > $pages) $page = $pages;

$offset = ($page - 1) * $PAGE_SIZE;

$orderSql = 'ORDER BY ' . $SORTS[$sort];
$sql = "SELECT * FROM books $whereSql $orderSql LIMIT " . (int)$PAGE_SIZE . " OFFSET " . (int)$offset;
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$baseParams = array_filter(['q'=>$q,'genre'=>$genre,'sort'=>$sort], fn($v)=>$v!=='' && $v!==null);
function pageUrl(int $p, array $base): string {
    return 'catalog.php?' . http_build_query($base + ['page' => $p]);
}

include __DIR__ . '/includes/header.php';
?>
<h1>Каталог книг</h1>

<form method="get" action="catalog.php" class="filters">
  <div class="form-row">
    <label>Поиск по названию</label>
    <input type="text" name="q" maxlength="100" value="<?= e($q) ?>">
  </div>
  <div class="form-row">
    <label>Жанр</label>
    <select name="genre">
      <option value="">— все —</option>
      <?php foreach ($GENRES as $g): ?>
        <option value="<?= e($g) ?>" <?= $g === $genre ? 'selected' : '' ?>><?= e($g) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="form-row">
    <label>Сортировка</label>
    <select name="sort">
      <option value="new"   <?= $sort==='new'   ? 'selected':'' ?>>Сначала новые</option>
      <option value="old"   <?= $sort==='old'   ? 'selected':'' ?>>Сначала старые</option>
      <option value="title" <?= $sort==='title' ? 'selected':'' ?>>По названию</option>
    </select>
  </div>
  <button type="submit">Искать</button>
  <a href="catalog.php">Сбросить</a>
</form>

<p>Видимых карточек: <strong id="visible-counter">0</strong></p>
<button type="button" id="toggle-desc">Скрыть описания</button>

<?php if (!$books): ?>
  <p>Ничего не найдено.</p>
<?php else: ?>
<div class="books-grid">
  <?php foreach ($books as $b): ?>
    <article class="book-card">
      <h3><a href="detail.php?id=<?= (int)$b['id'] ?>"><?= e($b['title']) ?></a></h3>
      <span class="genre"><?= e($b['genre']) ?></span>
      <p class="book-excerpt"><?= e(mb_substr($b['content'], 0, 140)) ?>…</p>
      <form method="post" action="saved.php" style="display:inline">
        <input type="hidden" name="csrf"   value="<?= e($_SESSION['csrf']) ?>">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="id"     value="<?= (int)$b['id'] ?>">
        <button type="submit">В избранное</button>
      </form>
    </article>
  <?php endforeach; ?>
</div>

<nav class="pagination">
  <?php for ($p = 1; $p <= $pages; $p++): ?>
    <?php if ($p === $page): ?>
      <span class="current"><?= $p ?></span>
    <?php else: ?>
      <a href="<?= e(pageUrl($p, $baseParams)) ?>"><?= $p ?></a>
    <?php endif; ?>
  <?php endfor; ?>
</nav>
<?php endif; ?>

<script src="catalog.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>