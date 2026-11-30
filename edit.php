<?php
require_once __DIR__ . '/config.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM recipes WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();
if (!$data) { http_response_code(404); exit('Рецепт не найден.'); }
requireRecipePermission($data);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['title','category','description','ingredients','instructions','prep_time','servings'] as $key) {
        $data[$key] = trim($_POST[$key] ?? '');
    }
    if ($data['title'] === '') $errors[] = 'Укажите название рецепта.';
    if ($data['ingredients'] === '') $errors[] = 'Укажите ингредиенты.';
    if ($data['instructions'] === '') $errors[] = 'Укажите способ приготовления.';

    if (!$errors) {
        try {
            $uploadedImage = saveRecipeImage('image');
            if ($uploadedImage !== null) {
                $data['image_url'] = $uploadedImage;
            }
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare("UPDATE recipes SET title=:title, category=:category, description=:description, ingredients=:ingredients, instructions=:instructions, prep_time=:prep_time, servings=:servings, image_url=:image_url WHERE id=:id");
        $stmt->execute([
            ':title'=>$data['title'], ':category'=>$data['category'], ':description'=>$data['description'],
            ':ingredients'=>$data['ingredients'], ':instructions'=>$data['instructions'],
            ':prep_time'=>$data['prep_time'] !== '' ? (int)$data['prep_time'] : null,
            ':servings'=>$data['servings'] !== '' ? (int)$data['servings'] : null,
            ':image_url'=>$data['image_url'], ':id'=>$id
        ]);
        header('Location: view.php?id=' . $id); exit;
    }
}
$pageTitle = 'Редактировать рецепт';
require __DIR__ . '/form.php';
