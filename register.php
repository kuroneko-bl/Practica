<?php
require_once __DIR__ . '/config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name === '' || !preg_match('/^[a-zA-Z0-9_]{3,60}$/', $username) || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Заполните имя, логин (3–60 символов: латинские буквы, цифры и _), email и пароль не короче 8 символов.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name,username,email,password_hash,role) VALUES (?,?,?,?,'user')");
            $stmt->execute([$name,$username,$email,password_hash($password,PASSWORD_DEFAULT)]);
            header('Location: login.php?registered=1'); exit;
        } catch (PDOException $e) { $error = 'Этот логин или email уже зарегистрирован.'; }
    }
}
?><!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Регистрация</title><link rel="stylesheet" href="assets/style.css"></head><body><header class="topbar"><a class="brand" href="index.php">🍲 Мои рецепты</a></header><main class="container narrow"><section class="intro"><h1>Регистрация</h1></section><?php if($error): ?><p><?= htmlspecialchars($error) ?></p><?php endif; ?><form class="recipe-form" method="post"><label>Имя<input name="name" required></label><label>Логин<input name="username" pattern="[a-zA-Z0-9_]{3,60}" minlength="3" maxlength="60" required></label><label>Email<input type="email" name="email" required></label><label>Пароль (не менее 8 символов)<input type="password" name="password" minlength="8" required></label><button class="button" type="submit">Создать аккаунт</button></form><p>Уже есть аккаунт? <a href="login.php">Войти</a></p></main></body></html>