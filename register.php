<?php
require __DIR__ . '/config.php';
$pageTitle = 'Регистрация';
$errors = [];
$data = ['name'=>'', 'email'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) { http_response_code(403); exit; }

    $data['name']  = trim((string)($_POST['name']  ?? ''));
    $data['email'] = trim((string)($_POST['email'] ?? ''));
    $pw  = (string)($_POST['password']     ?? '');
    $pwc = (string)($_POST['confirmation'] ?? '');

    if (mb_strlen($data['name'], 'UTF-8') < 2)          $errors['name'] = 'Имя: минимум 2 символа.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Некорректный email.';
    $bytes = strlen($pw);
    if ($bytes < 12 || $bytes > 72)                     $errors['password'] = 'Пароль: от 12 до 72 байт.';
    if ($pw !== $pwc)                                    $errors['confirmation'] = 'Пароли не совпадают.';

    if (!$errors) {
        try {
            $st = $pdo->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)');
            $st->execute([$data['name'], $data['email'],
                          password_hash($pw, PASSWORD_DEFAULT), 'user']);
            header('Location: login.php?registered=1', true, 303);
            exit;
        } catch (PDOException $e) {
            if ((int)$e->errorInfo[1] === 1062) $errors['email'] = 'Email уже занят.';
            else throw $e;
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<h1>Регистрация</h1>
<form method="post" action="register.php">
  <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
  <div class="form-row">
    <label>Имя</label>
    <input type="text" name="name" value="<?= e($data['name']) ?>">
    <?php if (!empty($errors['name'])): ?><div class="error"><?= e($errors['name']) ?></div><?php endif; ?>
  </div>
  <div class="form-row">
    <label>Email</label>
    <input type="email" name="email" value="<?= e($data['email']) ?>">
    <?php if (!empty($errors['email'])): ?><div class="error"><?= e($errors['email']) ?></div><?php endif; ?>
  </div>
  <div class="form-row">
    <label>Пароль (12–72 байт)</label>
    <input type="password" name="password" value="">
    <?php if (!empty($errors['password'])): ?><div class="error"><?= e($errors['password']) ?></div><?php endif; ?>
  </div>
  <div class="form-row">
    <label>Повтор пароля</label>
    <input type="password" name="confirmation" value="">
    <?php if (!empty($errors['confirmation'])): ?><div class="error"><?= e($errors['confirmation']) ?></div><?php endif; ?>
  </div>
  <button type="submit">Зарегистрироваться</button>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>