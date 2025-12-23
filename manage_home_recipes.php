<?php
ob_start();
require_once 'connect.php';
include "navbar.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Xử lý POST trước khi có output
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Chọn món nổi bật
    if (isset($_POST['set_featured'])) {
        $recipe_id = intval($_POST['recipe_id']);
        // Xóa món nổi bật hiện tại (nếu có)
        $conn->query("DELETE FROM home_recipes WHERE section = 'featured'");
        // Thêm món nổi bật mới
        $sql = "INSERT INTO home_recipes (recipe_id, section, `order`, hide) VALUES (?, 'featured', 0, 0)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $recipe_id);
        $stmt->execute();
    }

    // Ẩn/hiện món ăn trong các mục
    if (isset($_POST['toggle_hide'])) {
        $id = intval($_POST['id']);
        $current_hide = intval($_POST['current_hide']);
        $new_hide = $current_hide ? 0 : 1; // Đảo ngược trạng thái
        $sql = "UPDATE home_recipes SET hide = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $new_hide, $id);
        $stmt->execute();
    }

    header('Location: manage_home_recipes.php');
    ob_end_flush();
    exit;
}

// Lấy dữ liệu cho từng mục
// Món nổi bật
$featured_query = "SELECT hr.id, r.id AS recipe_id, r.title, r.description, r.banner_image, r.nguon_dang, r.date_created, r.views, hr.hide 
                   FROM home_recipes hr 
                   LEFT JOIN recipes r ON hr.recipe_id = r.id 
                   WHERE hr.section = 'featured'";
$featured_result = $conn->query($featured_query);
$featured = $featured_result ? $featured_result->fetch_assoc() : null;

// Top 3 lượt xem
$top_views_query = "SELECT r.id, r.title, r.description, r.banner_image, r.nguon_dang, r.date_created, r.views 
                    FROM recipes r 
                    WHERE r.hide = 0 
                    ORDER BY r.views DESC LIMIT 3";
$top_views_result = $conn->query($top_views_query);
$top_views = $top_views_result ? $top_views_result->fetch_all(MYSQLI_ASSOC) : [];

// Đồng bộ top 3 với home_recipes
foreach ($top_views as $recipe) {
    $recipe_id = $recipe['id'];
    $check_query = "SELECT id, hide FROM home_recipes WHERE recipe_id = ? AND section = 'top_views'";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("i", $recipe_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 0) {
        $insert_query = "INSERT INTO home_recipes (recipe_id, section, `order`, hide) VALUES (?, 'top_views', 0, 0)";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("i", $recipe_id);
        $stmt->execute();
    }
}

// Top 6 bài mới nhất
$latest_query = "SELECT r.id, r.title, r.description, r.banner_image, r.nguon_dang, r.date_created, r.views 
                 FROM recipes r 
                 WHERE r.hide = 0 
                 ORDER BY r.date_created DESC LIMIT 6";
$latest_result = $conn->query($latest_query);
$latest = $latest_result ? $latest_result->fetch_all(MYSQLI_ASSOC) : [];

// Đồng bộ top 6 với home_recipes
foreach ($latest as $recipe) {
    $recipe_id = $recipe['id'];
    $check_query = "SELECT id, hide FROM home_recipes WHERE recipe_id = ? AND section = 'latest'";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("i", $recipe_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 0) {
        $insert_query = "INSERT INTO home_recipes (recipe_id, section, `order`, hide) VALUES (?, 'latest', 0, 0)";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("i", $recipe_id);
        $stmt->execute();
    }
}

// Lấy lại danh sách từ home_recipes sau khi đồng bộ
$top_views_query = "SELECT hr.id, r.id AS recipe_id, r.title, r.description, r.banner_image, r.nguon_dang, r.date_created, r.views, hr.hide 
                    FROM home_recipes hr 
                    LEFT JOIN recipes r ON hr.recipe_id = r.id 
                    WHERE hr.section = 'top_views'";
$top_views_result = $conn->query($top_views_query);
$top_views = $top_views_result ? $top_views_result->fetch_all(MYSQLI_ASSOC) : [];

$latest_query = "SELECT hr.id, r.id AS recipe_id, r.title, r.description, r.banner_image, r.nguon_dang, r.date_created, r.views, hr.hide 
                 FROM home_recipes hr 
                 LEFT JOIN recipes r ON hr.recipe_id = r.id 
                 WHERE hr.section = 'latest'";
$latest_result = $conn->query($latest_query);
$latest = $latest_result ? $latest_result->fetch_all(MYSQLI_ASSOC) : [];

// Lấy tất cả món ăn để chọn món nổi bật
$all_recipes_query = "SELECT id, title FROM recipes WHERE hide = 0";
$all_recipes_result = $conn->query($all_recipes_query);
$all_recipes = $all_recipes_result ? $all_recipes_result->fetch_all(MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý món ăn trang chủ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="/webviviet/footer.css?v=<?= time() ?>">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        .content-wrapper { margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; vertical-align: middle; }
        th { background-color: #f2f2f2; white-space: nowrap; }
        th:nth-child(1), td:nth-child(1) { width: 5%; }
        th:nth-child(2), td:nth-child(2) { width: 15%; }
        th:nth-child(3), td:nth-child(3) { width: 20%; }
        th:nth-child(4), td:nth-child(4) { width: 15%; }
        th:nth-child(5), td:nth-child(5) { width: 15%; }
        th:nth-child(6), td:nth-child(6) { width: 10%; }
        th:nth-child(7), td:nth-child(7) { width: 10%; }
        .action-buttons a, .action-buttons form { display: inline-block; margin-right: 10px; }
        .btn-add { background-color: #4CAF50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
        .btn-toggle { padding: 5px 15px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-toggle.hide { background-color: #f44336; color: white; }
        .btn-toggle.show { background-color: #4CAF50; color: white; }
        .form-container { margin-top: 20px; display: none; }
        .form-container.active { display: block; }
        h3 { margin-top: 30px; }
    </style>
    <script>
        function showForm(type) {
            document.querySelectorAll('.form-container').forEach(form => form.classList.remove('active'));
            const form = document.getElementById(type + '-form');
            form.classList.add('active');
        }
    </script>
</head>
<body>
    <div class="content-wrapper container">
        <h1>Quản lý món ăn trang chủ</h1>

        <!-- Phần chọn món nổi bật -->
        <h3>Món nổi bật</h3>
        <a href="javascript:void(0)" onclick="showForm('featured')" class="btn-add">Chọn món nổi bật</a>
        <div id="featured-form" class="form-container">
            <h4>Chọn món nổi bật</h4>
            <form method="POST">
                <input type="hidden" name="set_featured" value="1">
                <div class="mb-3">
                    <label class="form-label">Chọn món ăn:</label>
                    <select name="recipe_id" class="form-control" required>
                        <?php foreach ($all_recipes as $recipe): ?>
                            <option value="<?= $recipe['id'] ?>"><?= htmlspecialchars($recipe['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Chọn</button>
            </form>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên món</th>
                    <th>Mô tả ngắn</th>
                    <th>Hình ảnh</th>
                    <th>Nguồn đăng</th>
                    <th>Ngày đăng</th>
                    <th>Lượt xem</th>
                    <th>Hiển thị</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($featured): ?>
                    <tr>
                        <td><?= $featured['id'] ?></td>
                        <td><?= htmlspecialchars($featured['title']) ?></td>
                        <td><?= htmlspecialchars($featured['description']) ?></td>
                        <td><?= htmlspecialchars($featured['banner_image']) ?></td>
                        <td><?= htmlspecialchars($featured['nguon_dang']) ?></td>
                        <td><?= date("d/m/Y", strtotime($featured['date_created'])) ?></td>
                        <td><?= $featured['views'] ?: 0 ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="toggle_hide" value="1">
                                <input type="hidden" name="id" value="<?= $featured['id'] ?>">
                                <input type="hidden" name="current_hide" value="<?= $featured['hide'] ?>">
                                <button type="submit" class="btn btn-toggle <?= $featured['hide'] ? 'show' : 'hide' ?>">
                                    <?= $featured['hide'] ? 'Hiện' : 'Ẩn' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php else: ?>
                    <tr><td colspan="8">Chưa có món nổi bật</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Phần top 3 lượt xem -->
        <h3>Top 3 lượt xem</h3>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên món</th>
                    <th>Mô tả ngắn</th>
                    <th>Hình ảnh</th>
                    <th>Nguồn đăng</th>
                    <th>Ngày đăng</th>
                    <th>Lượt xem</th>
                    <th>Hiển thị</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($top_views as $recipe): ?>
                    <tr>
                        <td><?= $recipe['id'] ?></td>
                        <td><?= htmlspecialchars($recipe['title']) ?></td>
                        <td><?= htmlspecialchars($recipe['description']) ?></td>
                        <td><?= htmlspecialchars($recipe['banner_image']) ?></td>
                        <td><?= htmlspecialchars($recipe['nguon_dang']) ?></td>
                        <td><?= date("d/m/Y", strtotime($recipe['date_created'])) ?></td>
                        <td><?= $recipe['views'] ?: 0 ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="toggle_hide" value="1">
                                <input type="hidden" name="id" value="<?= $recipe['id'] ?>">
                                <input type="hidden" name="current_hide" value="<?= $recipe['hide'] ?>">
                                <button type="submit" class="btn btn-toggle <?= $recipe['hide'] ? 'show' : 'hide' ?>">
                                    <?= $recipe['hide'] ? 'Hiện' : 'Ẩn' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Phần top 6 bài mới nhất -->
        <h3>Top 6 bài mới nhất</h3>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên món</th>
                    <th>Mô tả ngắn</th>
                    <th>Hình ảnh</th>
                    <th>Nguồn đăng</th>
                    <th>Ngày đăng</th>
                    <th>Lượt xem</th>
                    <th>Hiển thị</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($latest as $recipe): ?>
                    <tr>
                        <td><?= $recipe['id'] ?></td>
                        <td><?= htmlspecialchars($recipe['title']) ?></td>
                        <td><?= htmlspecialchars($recipe['description']) ?></td>
                        <td><?= htmlspecialchars($recipe['banner_image']) ?></td>
                        <td><?= htmlspecialchars($recipe['nguon_dang']) ?></td>
                        <td><?= date("d/m/Y", strtotime($recipe['date_created'])) ?></td>
                        <td><?= $recipe['views'] ?: 0 ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="toggle_hide" value="1">
                                <input type="hidden" name="id" value="<?= $recipe['id'] ?>">
                                <input type="hidden" name="current_hide" value="<?= $recipe['hide'] ?>">
                                <button type="submit" class="btn btn-toggle <?= $recipe['hide'] ? 'show' : 'hide' ?>">
                                    <?= $recipe['hide'] ? 'Hiện' : 'Ẩn' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php include "footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <?php ob_end_flush(); ?>
</body>
</html>