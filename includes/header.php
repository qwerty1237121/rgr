<?php
if (!isset($SITE_NAME)) $SITE_NAME = 'Художественная библиотека';
$pageTitle = $pageTitle ?? '';
$me = function_exists('current_user') ? current_user() : null;
?>
<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<link rel="icon" href="data:,">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="<?= e($_SESSION['csrf'] ?? '') ?>">
<title><?= e($SITE_NAME) ?><?= $pageTitle ? ' — ' . e($pageTitle) : '' ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
  <a class="logo" href="index.php"><?= e($SITE_NAME) ?></a>
  <nav>
    <a href="index.php">Главная</a>
    <a href="catalog.php">Каталог</a>
    <a href="contacts.php">Контакты</a>
    <a href="saved.php">Избранное</a>
    <?php if ($me): ?>
      <a href="profile.php">Профиль</a>
      <?php if ($me['role'] === 'admin'): ?><a href="admin.php">Админ</a><?php endif; ?>
    <?php else: ?>
      <a href="login.php">Вход</a>
      <a href="register.php">Регистрация</a>
    <?php endif; ?>
  </nav>
</header>
<main>