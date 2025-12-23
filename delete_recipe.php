<?php
session_start();
require_once 'connect.php';
require_once 'RecipeModel.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$model = new RecipeModel($conn);
$id = intval($_POST['delete_id'] ?? 0);

if ($model->deleteRecipe($id)) {
    header('Location: manage_recipes.php');
    exit;
} else {
    die("Không thể xóa bài viết.");
}
?>