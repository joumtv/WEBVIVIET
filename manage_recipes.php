<?php
session_start();
require_once 'connect.php';
require_once 'RecipeModel.php';
include 'theme.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$model = new RecipeModel($conn);
$recipes = $model->getAllRecipes();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý bài viết</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .action-buttons a, .action-buttons form { display: inline; margin-right: 10px; }
        .btn-add { background-color: #4CAF50; color: white; padding: 10px; text-decoration: none; border-radius: 5px; }
        .btn-delete { background-color: #f44336; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; }
    </style>
    <link rel="stylesheet" href="/webviviet/styles.css?v=<?= time() ?>">
</head>
<body>
    <h1>Quản lý bài viết</h1>
    <a href="add_recipe.php" class="btn-add">Thêm bài viết mới</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu đề</th>
                <th>Mô tả</th>
                <th>Vùng miền</th>
                <th>Danh mục</th>
                <th>Ngày tạo</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recipes as $recipe): ?>
                <tr>
                    <td><?= $recipe['id'] ?></td>
                    <td><?= htmlspecialchars($recipe['title'] ?? $recipe['mon_tieu_de']) ?></td>
                    <td><?= htmlspecialchars($recipe['description'] ?? $recipe['mo_ta_ngan']) ?></td>
                    <td><?= htmlspecialchars($recipe['region'] ?? 'Chưa xác định') ?></td>
                    <td><?= $recipe['id_de_muc'] == 1 ? 'Nổi bật' : ($recipe['id_de_muc'] == 2 ? 'Mới nhất' : 'Không') ?></td>
                    <td><?= $recipe['date_created'] ?></td>
                    <td class="action-buttons">
                        <a href="edit_recipe.php?id=<?= $recipe['id'] ?>">Sửa</a>
                        <form method="POST" action="delete_recipe.php" style="display:inline;" onsubmit="return confirm('Bạn có chắc muốn xóa?');">
                            <input type="hidden" name="delete_id" value="<?= $recipe['id'] ?>">
                            <input type="submit" value="Xóa" class="btn-delete">
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>