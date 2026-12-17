<?php
require __DIR__ . '/config.php';
$me = require_login();
$pageTitle = 'Профиль';
include __DIR__ . '/includes/header.php';
?>
<h1>Профиль</h1>
<p>Имя: <strong><?= e($me['name']) ?></strong></p>
<p>Email: <strong><?= e($me['email']) ?></strong></p>
<p>Роль: <strong><?= e($me['role']) ?></strong></p>

<form method="post" action="logout.php">
  <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
  <button type="submit">Выйти</button>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>