<?php
$host = 'localhost';
$db   = 'recipebook';
$user = 'root';
$pass = ''; // В стандартной установке Laragon пароль MySQL обычно пустой.

// Данные встроенного администратора. Измените их до первого запуска install.php.
define('ADMIN_LOGIN', 'admin');
define('ADMIN_PASSWORD', 'Admin12345!');

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Не удалось подключиться к базе данных. Проверьте настройки в config.php и импортируйте database.sql. Ошибка: ' . htmlspecialchars($e->getMessage()));
}


// Сохраняет загруженную фотографию рецепта в папку uploads.
function saveRecipeImage(string $fieldName): ?string {
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Не удалось загрузить изображение. Попробуйте ещё раз.');
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Размер изображения не должен превышать 5 МБ.');
    }

    $imageInfo = @getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        throw new RuntimeException('Выбранный файл не является изображением.');
    }

    $mime = $imageInfo['mime'] ?? '';
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];
    if (!isset($extensions[$mime])) {
        throw new RuntimeException('Поддерживаются только JPG, PNG, GIF и WEBP.');
    }

    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        throw new RuntimeException('Не удалось создать папку для изображений.');
    }

    $fileName = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $fileName)) {
        throw new RuntimeException('Не удалось сохранить изображение на сервере.');
    }

    return 'uploads/' . $fileName;
}


if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function currentUser(): ?array {
    return $_SESSION['user'] ?? null;
}
function isAdmin(): bool {
    return currentUser() && currentUser()['role'] === 'admin';
}
function requireLogin(): void {
    if (!currentUser()) {
        header('Location: login.php');
        exit;
    }
}
function canManageRecipe(array $recipe): bool {
    return isAdmin() || (currentUser() && (int)$recipe['user_id'] === (int)currentUser()['id']);
}
function requireRecipePermission(array $recipe): void {
    requireLogin();
    if (!canManageRecipe($recipe)) {
        http_response_code(403);
        exit('У вас нет прав для изменения этого рецепта.');
    }
}
