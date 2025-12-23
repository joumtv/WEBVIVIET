<?php
session_start();
require_once 'connect.php';
require_once 'RecipeModel.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$model = new RecipeModel($conn);
$id = intval($_GET['id'] ?? 0);
$recipe = $model->getRecipeById($id);

if (!$recipe) {
    die("Bài viết không tồn tại.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $banner_image = $_POST['banner_image'];
    $region = $_POST['region'] ?: null;
    $category = $_POST['category'] ?: 'none';

    if ($model->updateRecipe($id, $title, $description, $banner_image, $region, $category)) {
        header('Location: manage_recipes.php');
        exit;
    } else {
        $error = "Không thể cập nhật bài viết.";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa bài viết</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        label { display: block; margin-top: 10px; }
        input, textarea, select { width: 100%; max-width: 400px; padding: 8px; margin-top: 5px; }
        button { background-color: #4CAF50; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Sửa bài viết</h1>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
        <label>Tiêu đề:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($recipe['title'] ?? $recipe['mon_tieu_de']) ?>" required><br>
        <label>Mô tả:</label>
        <textarea name="description" required><?= htmlspecialchars($recipe['description'] ?? $recipe['mo_ta_ngan']) ?></textarea><br>
        <label>Hình ảnh bìa:</label>
        <input type="text" name="banner_image" value="<?= htmlspecialchars($recipe['banner_image'] ?? '') ?>" required><br>
        <label>Vùng miền (cho trang vùng miền):</label>
        <select name="region">
            <option value="" <?= !$recipe['region'] ? 'selected' : '' ?>>Không chọn</option>
            <option value="Bắc" <?= $recipe['region'] === 'Bắc' ? 'selected' : '' ?>>Bắc</option>
            <option value="Trung" <?= $recipe['region'] === 'Trung' ? 'selected' : '' ?>>Trung</option>
            <option value="Nam" <?= $recipe['region'] === 'Nam' ? 'selected' : '' ?>>Nam</option>
        </select><br>
        <label>Danh mục (cho trang chủ):</label>
        <select name="category">
            <option value="none" <?= !$recipe['id_de_muc'] ? 'selected' : '' ?>>Không chọn</option>
            <option value="home" <?= $recipe['id_de_muc'] == 1 ? 'selected' : '' ?>>Nổi bật</option>
            <option value="home_new" <?= $recipe['id_de_muc'] == 2 ? 'selected' : '' ?>>Mới nhất</option>
        </select><br>
        <button type="submit">Cập nhật</button>
    </form>
</body>
</html>