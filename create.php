<?php
require_once __DIR__ . '/config.php';
requireLogin();
$errors = [];
$data = ['title'=>'', 'category'=>'', 'description'=>'', 'ingredients'=>'', 'instructions'=>'', 'prep_time'=>'', 'servings'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $key => $value) $data[$key] = trim($_POST[$key] ?? '');
    if ($data['title'] === '') $errors[] = 'Укажите название рецепта.';
    if ($data['ingredients'] === '') $errors[] = 'Укажите ингредиенты.';
    if ($data['instructions'] === '') $errors[] = 'Укажите способ приготовления.';

    if (!$errors) {
        try {
            $uploadedImage = saveRecipeImage('image');
            $data['image_url'] = $uploadedImage ?? '';
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO recipes (title, category, description, ingredients, instructions, prep_time, servings, image_url, user_id) VALUES (:title, :category, :description, :ingredients, :instructions, :prep_time, :servings, :image_url, :user_id)");
        $stmt->execute([
            ':title'=>$data['title'], ':category'=>$data['category'], ':description'=>$data['description'],
            ':ingredients'=>$data['ingredients'], ':instructions'=>$data['instructions'],
            ':prep_time'=>$data['prep_time'] !== '' ? (int)$data['prep_time'] : null,
            ':servings'=>$data['servings'] !== '' ? (int)$data['servings'] : null,
            ':image_url'=>$data['image_url'], ':user_id'=>currentUser()['id']
        ]);
        header('Location: view.php?id=' . $pdo->lastInsertId()); exit;
    }
}
$pageTitle = 'Добавить рецепт';
require __DIR__ . '/form.php';
