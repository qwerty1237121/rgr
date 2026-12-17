<?php
require __DIR__ . '/config.php';
$pageTitle = 'Контакты';
$rows = $pdo->query('SELECT name,email,message FROM contacts ORDER BY id')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<h1>Контакты</h1>
<ul>
<?php foreach ($rows as $r): ?>
  <li><strong><?= e($r['name']) ?></strong> — <?= e($r['email']) ?><br><?= e($r['message']) ?></li>
<?php endforeach; ?>
</ul>
<?php include __DIR__ . '/includes/footer.php'; ?>