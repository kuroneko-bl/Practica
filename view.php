<?php
require_once __DIR__ . '/config.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM recipes WHERE id = ?");
$stmt->execute([$id]);
$recipe = $stmt->fetch();
if (!$recipe) { http_response_code(404); exit('Рецепт не найден.'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    requireRecipePermission($recipe);
    $stmt = $pdo->prepare("DELETE FROM recipes WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: index.php'); exit;
}
?>
<!doctype html>
<html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= htmlspecialchars($recipe['title']) ?></title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<header class="topbar"><a class="brand" href="index.php">🍲 Мои рецепты</a><a class="back-link" href="index.php">← Все рецепты</a></header>
<main class="container narrow">
  <div class="detail">
    <?php if ($recipe['image_url']): ?><img class="detail-image" src="<?= htmlspecialchars($recipe['image_url']) ?>" alt="<?= htmlspecialchars($recipe['title']) ?>"><?php endif; ?>
    <?php if ($recipe['category']): ?><p class="eyebrow"><?= htmlspecialchars($recipe['category']) ?></p><?php endif; ?>
    <h1><?= htmlspecialchars($recipe['title']) ?></h1>
    <div class="meta large"><?php if ($recipe['prep_time']): ?><span>◷ <?= (int)$recipe['prep_time'] ?> мин.</span><?php endif; ?><?php if ($recipe['servings']): ?><span>♧ <?= (int)$recipe['servings'] ?> порций</span><?php endif; ?></div>
    <?php if ($recipe['description']): ?><p class="description"><?= nl2br(htmlspecialchars($recipe['description'])) ?></p><?php endif; ?>
    <h2>Ингредиенты</h2><div class="recipe-text"><?= nl2br(htmlspecialchars($recipe['ingredients'])) ?></div>
    <h2>Приготовление</h2><div class="recipe-text"><?= nl2br(htmlspecialchars($recipe['instructions'])) ?></div>
    <?php if (currentUser() && canManageRecipe($recipe)): ?>
    <div class="form-actions">
      <a class="button" href="edit.php?id=<?= $id ?>">Редактировать</a>
      <form method="post" onsubmit="return confirm('Удалить этот рецепт?')"><input type="hidden" name="action" value="delete"><button class="button danger" type="submit">Удалить</button></form>
    </div>
    <?php endif; ?>
  </div>
</main>
</body></html>
