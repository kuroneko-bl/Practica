<?php
require_once __DIR__ . '/config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");
    $stmt->execute([$login, $login]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>(int)$user['id'], 'name'=>$user['name'], 'email'=>$user['email'], 'role'=>$user['role']];
        header('Location: index.php'); exit;
    }
    $error = 'Неверный логин или пароль.';
}
?><!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Вход</title><link rel="stylesheet" href="assets/style.css"></head><body><header class="topbar"><a class="brand" href="index.php">🍲 Мои рецепты</a></header><main class="container narrow"><section class="intro"><h1>Вход</h1></section><?php if($error): ?><p><?= htmlspecialchars($error) ?></p><?php endif; ?><form class="recipe-form" method="post"><label>Логин или email<input name="login" autocomplete="username" required></label><label>Пароль<input type="password" name="password" autocomplete="current-password" required></label><button class="button" type="submit">Войти</button></form><p>Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p></main></body></html>
