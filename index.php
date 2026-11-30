<?php
require_once __DIR__ . '/config.php';

$q = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM recipes";
$params = [];
if ($q !== '') {
    $sql .= " WHERE title LIKE :q OR ingredients LIKE :q OR description LIKE :q";
    $params[':q'] = "%$q%";
}
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$recipes = $stmt->fetchAll();

function excerpt(string $text, int $length = 130): string {
    $text = trim($text);
    return mb_strlen($text) > $length ? mb_substr($text, 0, $length) . '…' : $text;
}
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Мои рецепты</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php">🍲 Мои рецепты</a>
  <nav class="user-nav">
    <?php if (currentUser()): ?>
      <span><?= htmlspecialchars(currentUser()['name']) ?><?= isAdmin() ? ' (администратор)' : '' ?></span>
      <a class="button" href="create.php">+ Добавить рецепт</a>
      <a class="text-link" href="logout.php">Выйти</a>
    <?php else: ?>
      <a class="text-link" href="login.php">Войти</a>
      <a class="button" href="register.php">Регистрация</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
  <section class="intro">
    <p class="eyebrow">ЛИЧНАЯ КУЛИНАРНАЯ КНИГА</p>
    <h1>Что приготовим сегодня?</h1>
    <p>Сохраняйте любимые блюда и возвращайтесь к ним в любое время.</p>
    <form class="search" method="get">
      <input type="search" name="q" placeholder="Поиск по названию или ингредиентам…" value="<?= htmlspecialchars($q) ?>">
      <button class="button" type="submit">Найти</button>
      <?php if ($q !== ''): ?><a class="clear" href="index.php">Сбросить</a><?php endif; ?>
    </form>
  </section>

  <div class="section-heading">
    <h2><?= $q !== '' ? 'Результаты поиска' : 'Все рецепты' ?></h2>
    <span><?= count($recipes) ?> <?= count($recipes) === 1 ? 'рецепт' : 'рецептов' ?></span>
  </div>

  <?php if (!$recipes): ?>
    <div class="empty">
      <div class="empty-icon">🥗</div>
      <h3><?= $q !== '' ? 'Ничего не найдено' : 'Пока нет рецептов' ?></h3>
      <p><?= $q !== '' ? 'Попробуйте изменить поисковый запрос.' : 'Добавьте первый рецепт в свою кулинарную книгу.' ?></p>
      <?php if ($q === ''): ?><?php if (currentUser()): ?><a class="button" href="create.php">Добавить рецепт</a><?php endif; ?><?php endif; ?>
    </div>
  <?php else: ?>
    <div class="grid">
      <?php foreach ($recipes as $recipe): ?>
        <article class="recipe-card">
          <div class="card-image">
            <?php if ($recipe['image_url']): ?>
              <img src="<?= htmlspecialchars($recipe['image_url']) ?>" alt="<?= htmlspecialchars($recipe['title']) ?>" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
              <div class="image-fallback" style="display:none">🍽️</div>
            <?php else: ?>
              <div class="image-fallback">🍽️</div>
            <?php endif; ?>
            <?php if ($recipe['category']): ?><span class="category"><?= htmlspecialchars($recipe['category']) ?></span><?php endif; ?>
          </div>
          <div class="card-content">
            <h3><?= htmlspecialchars($recipe['title']) ?></h3>
            <div class="meta">
              <?php if ($recipe['prep_time']): ?><span>◷ <?= (int)$recipe['prep_time'] ?> мин.</span><?php endif; ?>
              <?php if ($recipe['servings']): ?><span>♧ <?= (int)$recipe['servings'] ?> порц.</span><?php endif; ?>
            </div>
            <p><?= htmlspecialchars(excerpt($recipe['description'] ?: $recipe['ingredients'])) ?></p>
            <div class="card-actions">
              <a class="text-link" href="view.php?id=<?= (int)$recipe['id'] ?>">Открыть рецепт →</a>
              <?php if (currentUser() && canManageRecipe($recipe)): ?><a class="edit-link" href="edit.php?id=<?= (int)$recipe['id'] ?>">Изменить</a><?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>
</body>
</html>
