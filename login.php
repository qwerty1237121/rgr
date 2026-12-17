<?php
require __DIR__ . '/config.php';
$pageTitle = 'Вход';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) { http_response_code(403); exit; }
    $email = trim((string)($_POST['email'] ?? ''));
    $pw    = (string)($_POST['password'] ?? '');

    $st = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = ?');
    $st->execute([$email]);
    $row = $st->fetch();

    if ($row && password_verify($pw, $row['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$row['id'];
        header('Location: profile.php', true, 303);
        exit;
    }
    $error = 'Неверный email или пароль.';
}

include __DIR__ . '/includes/header.php';
?>
<h1>Вход</h1>
<?php if (!empty($_GET['registered'])): ?><div class="flash">Регистрация успешна. Войдите.</div><?php endif; ?>
<?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
<form method="post" action="login.php">
  <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
  <div class="form-row"><label>Email</label><input type="email" name="email" required></div>
  <div class="form-row"><label>Пароль</label><input type="password" name="password" required></div>
  <button type="submit">Войти</button>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>