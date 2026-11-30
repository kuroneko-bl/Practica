<?php
require_once __DIR__ . '/config.php';

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
      id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(100) NOT NULL,
      username VARCHAR(60) NULL UNIQUE,
      email VARCHAR(190) NULL UNIQUE,
      password_hash VARCHAR(255) NOT NULL,
      role ENUM('user','admin') NOT NULL DEFAULT 'user',
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Совместимость с таблицей users из предыдущей версии проекта.
    $cols = $pdo->query("SHOW COLUMNS FROM users")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('username', $cols, true)) {
        $pdo->exec("ALTER TABLE users ADD username VARCHAR(60) NULL");
        $pdo->exec("ALTER TABLE users ADD UNIQUE KEY users_username_unique (username)");
    }
    $pdo->exec("ALTER TABLE users MODIFY email VARCHAR(190) NULL");

    $recipeColumn = $pdo->query("SHOW COLUMNS FROM recipes LIKE 'user_id'")->fetch();
    if (!$recipeColumn) $pdo->exec("ALTER TABLE recipes ADD user_id INT UNSIGNED NULL");

    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR (role='admin' AND name=?) LIMIT 1");
    $stmt->execute([ADMIN_LOGIN, 'Встроенный администратор']);
    $admin = $stmt->fetch();

    if (!$admin) {
        $stmt = $pdo->prepare("INSERT INTO users (name, username, email, password_hash, role) VALUES (?, ?, NULL, ?, 'admin')");
        $stmt->execute(['Администратор', ADMIN_LOGIN, password_hash(ADMIN_PASSWORD, PASSWORD_DEFAULT)]);
        $adminCreated = true;
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username=?, email=NULL, password_hash=?, role='admin' WHERE id=?");
        $stmt->execute([ADMIN_LOGIN, password_hash(ADMIN_PASSWORD, PASSWORD_DEFAULT), $admin['id']]);
        $adminCreated = false;
    }
} catch (PDOException $e) {
    exit('Ошибка настройки базы данных: ' . htmlspecialchars($e->getMessage()));
}
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Настройка приложения</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="container narrow"><section class="intro"><h1>Настройка завершена</h1><p>Таблица пользователей подготовлена, встроенный администратор настроен.</p></section>
<p><b>Логин:</b> <?= htmlspecialchars(ADMIN_LOGIN) ?></p>
<p><b>Пароль:</b> <?= htmlspecialchars(ADMIN_PASSWORD) ?></p>
<p><?= $adminCreated ? 'Учётная запись администратора создана.' : 'Учётная запись администратора обновлена.' ?></p>
<p>Теперь удалите файл <b>install.php</b> из папки проекта.</p><a class="button" href="login.php">Перейти ко входу</a></main></body></html>
