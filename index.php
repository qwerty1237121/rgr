<?php
require __DIR__ . '/config.php';
$pageTitle = 'Главная';

$last3 = $pdo->query(
    'SELECT * FROM books ORDER BY created_at DESC, id DESC LIMIT 3'
)->fetchAll();

$all   = $pdo->query('SELECT id, title, genre, created_at FROM books')->fetchAll();
$stats = genre_stats($all);
$win   = max_genres($stats);

include __DIR__ . '/includes/header.php';
?>
<h1>Последние поступления</h1>

<div class="stats">
  <p>Всего книг: <strong><?= count_books($all) ?></strong></p>
  <p>Средняя длина заголовка: <strong><?= number_format(avg_title_length($all), 1, '.', '') ?></strong> симв.</p>
  <p>По жанрам:
    <?php foreach ($stats as $g => $n): ?>
      <span class="genre"><?= e($g) ?>: <strong><?= (int)$n ?></strong></span>
    <?php endforeach; ?>
  </p>
  <p><strong>Жанр<?= count($win['genres']) > 1 ? 'ы' : '' ?> с наибольшим числом книг:</strong>
    <?= e(implode(', ', $win['genres'])) ?> — <?= (int)$win['max'] ?>
    <?php if (count($win['genres']) > 1): ?><em>(равенство максимума)</em><?php endif; ?>
  </p>
</div>

<div class="books-grid">
<?php foreach ($last3 as $b): ?>
  <article class="book-card">
    <h3><a href="detail.php?id=<?= (int)$b['id'] ?>"><?= e($b['title']) ?></a></h3>
    <span class="genre"><?= e($b['genre']) ?></span>
    <p class="book-excerpt"><?= e(mb_substr($b['content'], 0, 120)) ?>…</p>
  </article>
<?php endforeach; ?>
</div>

<p><a href="catalog.php">→ Весь каталог</a></p>
<?php include __DIR__ . '/includes/footer.php'; ?>