<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= htmlspecialchars($pageTitle) ?></title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<header class="topbar"><a class="brand" href="index.php">🍲 Мои рецепты</a><a class="back-link" href="index.php">← К списку</a></header>
<main class="container narrow">
  <p class="eyebrow">КУЛИНАРНАЯ КНИГА</p><h1><?= htmlspecialchars($pageTitle) ?></h1>
  <?php if ($errors): ?><div class="errors"><?php foreach ($errors as $error): ?><p><?= htmlspecialchars($error) ?></p><?php endforeach; ?></div><?php endif; ?>
  <form class="recipe-form" method="post" enctype="multipart/form-data">
    <label>Название рецепта *<input name="title" required maxlength="150" value="<?= htmlspecialchars($data['title']) ?>" placeholder="Например, паста карбонара"></label>
    <label>Категория
      <select name="category">
        <?php
          $categories = ['Завтрак', 'Обед', 'Ужин', 'Перекус', 'Десерт', 'Напитки', 'Выпечка', 'Салат'];
          if ($data['category'] !== '' && !in_array($data['category'], $categories, true)) {
              array_unshift($categories, $data['category']);
          }
        ?>
        <option value="">Выберите категорию</option>
        <?php foreach ($categories as $category): ?>
          <option value="<?= htmlspecialchars($category) ?>" <?= $data['category'] === $category ? 'selected' : '' ?>><?= htmlspecialchars($category) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Краткое описание<textarea name="description" rows="2" placeholder="Несколько слов о блюде"><?= htmlspecialchars($data['description']) ?></textarea></label>
    <div class="two-cols">
      <label>Время приготовления, мин.<input type="number" min="1" name="prep_time" value="<?= htmlspecialchars((string)$data['prep_time']) ?>"></label>
      <label>Количество порций<input type="number" min="1" name="servings" value="<?= htmlspecialchars((string)$data['servings']) ?>"></label>
    </div>
    <label>Ингредиенты *<textarea name="ingredients" rows="5" required placeholder="200 г макарон&#10;2 яйца&#10;100 г сыра"><?= htmlspecialchars($data['ingredients']) ?></textarea></label>
    <label>Способ приготовления *<textarea name="instructions" rows="7" required placeholder="1. Подготовьте ингредиенты…"><?= htmlspecialchars($data['instructions']) ?></textarea></label>
    <label>Фотография блюда (необязательно)
      <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
      <small class="field-hint">Можно выбрать изображение с компьютера. Форматы: JPG, PNG, GIF, WEBP. Максимум 5 МБ.</small>
      <?php if (!empty($data['image_url'])): ?>
        <span class="field-hint">Текущая фотография сохранится, если не выбирать новую.</span>
      <?php endif; ?>
    </label>
    <div class="form-actions"><button class="button" type="submit">Сохранить рецепт</button><a class="back-link" href="index.php">Отмена</a></div>
  </form>
</main>
</body></html>
