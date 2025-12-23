<?php
require_once 'connect.php';

// Kiểm tra session (nếu cần)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Xử lý logic POST trước khi có bất kỳ output nào
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $ten_mon = $_POST['ten_mon'];
        $mo_ta = $_POST['mo_ta'];
        $hinh_anh = $_POST['hinh_anh'];
        $khu_vuc = $_POST['khu_vuc'];
        $recipe_id = $_POST['recipe_id'] ?: NULL;

        $sql = "INSERT INTO mon_an_bac_trung_nam (ten_mon, mo_ta, hinh_anh, khu_vuc, recipe_id, hide, order_index, ngay_tao) 
                VALUES (?, ?, ?, ?, ?, 0, 0, CURRENT_TIMESTAMP)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $ten_mon, $mo_ta, $hinh_anh, $khu_vuc, $recipe_id);
        $stmt->execute();
    }

    if (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $ten_mon = $_POST['ten_mon'];
        $mo_ta = $_POST['mo_ta'];
        $hinh_anh = $_POST['hinh_anh'];
        $khu_vuc = $_POST['khu_vuc'];
        $recipe_id = $_POST['recipe_id'] ?: NULL;

        $sql = "UPDATE mon_an_bac_trung_nam SET ten_mon = ?, mo_ta = ?, hinh_anh = ?, khu_vuc = ?, recipe_id = ? 
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $ten_mon, $mo_ta, $hinh_anh, $khu_vuc, $recipe_id, $id);
        $stmt->execute();
    }

    if (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $sql = "UPDATE mon_an_bac_trung_nam SET hide = 1 WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    if (isset($_POST['restore'])) {
        $id = $_POST['id'];
        $sql = "UPDATE mon_an_bac_trung_nam SET hide = 0 WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    // Chuyển hướng lại trang sau khi thao tác
    header('Location: manage_region_recipes.php');
    exit;
}

// Nhúng navbar.php sau khi xử lý logic
include "navbar.php";

// Lấy danh sách món ăn (bao gồm cả món đã ẩn để hiển thị trạng thái)
$sql = "SELECT id, ten_mon, mo_ta, hinh_anh, khu_vuc, recipe_id, ngay_tao, hide 
        FROM mon_an_bac_trung_nam 
        ORDER BY khu_vuc, order_index ASC";
$result = $conn->query($sql);

if ($result === false) {
    die("Lỗi truy vấn: " . $conn->error);
}

$recipes = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý món ăn miền Bắc, Trung, Nam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="/webviviet/footer.css?v=<?= time() ?>">
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; /* Loại bỏ margin mặc định để tránh lệch */
            padding: 0; /* Loại bỏ padding mặc định */
        }
        .content-wrapper {
            margin-top: 20px; /* Khoảng cách giữa navbar và nội dung */
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 8px; 
            text-align: left; 
        }
        th { 
            background-color: #f2f2f2; 
        }
        .action-buttons a, .action-buttons form { 
            display: inline; 
            margin-right: 10px; 
        }
        .btn-add { 
            background-color: #4CAF50; 
            color: white; 
            padding: 10px; 
            text-decoration: none; 
            border-radius: 5px; 
        }
        .btn-delete { 
            background-color: #f44336; 
            color: white; 
            padding: 5px 10px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
        }
        .form-container { 
            margin-top: 20px; 
            display: none; 
        }
        .form-container.active { 
            display: block; 
        }
    </style>
    <script>
        function showForm(type) {
            document.querySelectorAll('.form-container').forEach(form => form.classList.remove('active'));
            document.getElementById(type + '-form').classList.add('active');
        }

        function showEditForm(id) {
            fetch(`get_recipe.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit-id').value = data.id;
                    document.getElementById('edit-ten_mon').value = data.ten_mon;
                    document.getElementById('edit-mo_ta').value = data.mo_ta;
                    document.getElementById('edit-hinh_anh').value = data.hinh_anh;
                    document.getElementById('edit-khu_vuc').value = data.khu_vuc;
                    document.getElementById('edit-recipe_id').value = data.recipe_id || '';
                    showForm('edit');
                })
                .catch(error => console.error('Error:', error));
        }
    </script>
</head>
<body>
    <div class="content-wrapper container">
        <h1>Quản lý món ăn miền Bắc, Trung, Nam</h1>
        <a href="javascript:void(0)" onclick="showForm('add')" class="btn-add">Thêm món ăn mới</a>

        <!-- Form thêm món ăn -->
        <div id="add-form" class="form-container">
            <h2>Thêm món ăn</h2>
            <form method="POST">
                <input type="hidden" name="add" value="1">
                <div class="mb-3">
                    <label class="form-label">Tên món:</label>
                    <input type="text" name="ten_mon" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mô tả:</label>
                    <textarea name="mo_ta" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Hình ảnh:</label>
                    <input type="text" name="hinh_anh" class="form-control" placeholder="Đường dẫn hình ảnh" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Vùng miền:</label>
                    <select name="khu_vuc" class="form-control" required>
                        <option value="Bac">Bắc</option>
                        <option value="Trung">Trung</option>
                        <option value="Nam">Nam</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Recipe ID (nếu có):</label>
                    <input type="number" name="recipe_id" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Thêm</button>
            </form>
        </div>

        <!-- Bảng danh sách món ăn -->
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên món</th>
                    <th>Mô tả</th>
                    <th>Hình ảnh</th>
                    <th>Vùng miền</th>
                    <th>Recipe ID</th>
                    <th>Ngày tạo</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recipes as $recipe): ?>
                    <tr>
                        <td><?= $recipe['id'] ?></td>
                        <td><?= htmlspecialchars($recipe['ten_mon']) ?></td>
                        <td><?= htmlspecialchars($recipe['mo_ta']) ?></td>
                        <td><?= htmlspecialchars($recipe['hinh_anh']) ?></td>
                        <td><?= htmlspecialchars($recipe['khu_vuc']) ?></td>
                        <td><?= $recipe['recipe_id'] ?: 'Không có' ?></td>
                        <td><?= isset($recipe['ngay_tao']) ? $recipe['ngay_tao'] : 'Chưa xác định' ?></td>
                        <td><?= $recipe['hide'] == 1 ? 'Đã ẩn' : 'Hiển thị' ?></td>
                        <td class="action-buttons">
                            <?php if ($recipe['hide'] == 0): ?>
                                <a href="javascript:void(0)" onclick="showEditForm(<?= $recipe['id'] ?>)" class="btn btn-warning btn-sm">Sửa</a>
                                <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Bạn có chắc muốn xóa?');">
                                    <input type="hidden" name="delete" value="1">
                                    <input type="hidden" name="id" value="<?= $recipe['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                </form>
                            <?php else: ?>
                                <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Bạn có chắc muốn khôi phục?');">
                                    <input type="hidden" name="restore" value="1">
                                    <input type="hidden" name="id" value="<?= $recipe['id'] ?>">
                                    <button type="submit" class="btn btn-success btn-sm">Khôi phục</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Form sửa món ăn -->
        <div id="edit-form" class="form-container">
            <h2>Sửa món ăn</h2>
            <form method="POST">
                <input type="hidden" name="edit" value="1">
                <input type="hidden" name="id" id="edit-id">
                <div class="mb-3">
                    <label class="form-label">Tên món:</label>
                    <input type="text" name="ten_mon" id="edit-ten_mon" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mô tả:</label>
                    <textarea name="mo_ta" id="edit-mo_ta" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Hình ảnh:</label>
                    <input type="text" name="hinh_anh" id="edit-hinh_anh" class="form-control" placeholder="Đường dẫn hình ảnh" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Vùng miền:</label>
                    <select name="khu_vuc" id="edit-khu_vuc" class="form-control" required>
                        <option value="Bac">Bắc</option>
                        <option value="Trung">Trung</option>
                        <option value="Nam">Nam</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Recipe ID (nếu có):</label>
                    <input type="number" name="recipe_id" id="edit-recipe_id" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Cập nhật</button>
            </form>
        </div>
    </div>

    <?php include "footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>