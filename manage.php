<?php
include "navbar.php";
include "connect.php";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý bài viết - Vị Việt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="Trangchu.css?v=<?= time() ?>">
    <link rel="stylesheet" href="footer.css?v=<?= time() ?>">
    <style>
        .manage-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .manage-container h1 {
            text-align: center;
            color: #800000;
            margin-bottom: 30px;
        }
        .manage-options {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .manage-card {
            width: 200px;
            padding: 20px;
            text-align: center;
            background-color: #f8f9fa;
            border-radius: 10px;
            transition: transform 0.3s;
        }
        .manage-card a {
            text-decoration: none;
            color: #dc3545;
            font-weight: bold;
            display: block;
        }
        .manage-card:hover {
            transform: translateY(-5px);
            background-color: #e9ecef;
        }
    </style>
</head>
<body>
    <div class="manage-container">
        <h1>Quản lý bài viết</h1>
        <div class="manage-options">
            <div class="manage-card">
                <a href="manage_home_recipes.php">Quản lý bài viết trang chủ</a>
            </div>
            <div class="manage-card">
                <a href="manage_recipe_detail.php">Quản lý chi tiết món ăn</a>
            </div>
            <div class="manage-card">
                <a href="manage_region_recipes.php">Quản lý món ăn theo vùng</a>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
<?php include "footer.php"; ?>
</html>