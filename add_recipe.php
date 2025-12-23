<?php
session_start();
require_once 'connect.php';
require_once 'RecipeModel.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$model = new RecipeModel($conn);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $banner_image = $_POST['banner_image'];
    $region = $_POST['region'] ?: null;
    $category = $_POST['category'] ?: null;
    $userId = $_SESSION['id'];

    if ($model->addRecipe($title, $description, $banner_image, $region, $category, $userId)) {
        header('Location: manage_recipes.php');
        exit;
    } else {
        $error = "Không thể thêm bài viết.";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm bài viết</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        label { display: block; margin-top: 10px; }
        input, textarea, select { width: 100%; max-width: 400px; padding: 8px; margin-top: 5px; }
        button { background-color: #4CAF50; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Thêm bài viết mới</h1>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
        <label>Tiêu đề:</label>
        <input type="text" name="title" required><br>
        <label>Mô tả:</label>
        <textarea name="description" required></textarea><br>
        <label>Hình ảnh bìa:</label>
        <input type="text" name="banner_image" placeholder="Đường dẫn hình ảnh" required><br>
        <label>Vùng miền (cho trang vùng miền):</label>
        <select name="region">
            <option value="">Không chọn</option>
            <option value="Bắc">Bắc</option>
            <option value="Trung">Trung</option>
            <option value="Nam">Nam</option>
        </select><br>
        <label>Danh mục (cho trang chủ):</label>
        <select name="category">
            <option value="">Không chọn</option>
            <option value="home">Nổi bật</option>
            <option value="home_new">Mới nhất</option>
        </select><br>
        <button type="submit">Thêm bài viết</button>
    </form>
</body>
</html>