<?php

session_start();
$conn = new mysqli("localhost", "root", "", "webviviet");
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$isLoggedIn = isset($_SESSION['username']) && !empty($_SESSION['username']);
$favorites = [];

if ($isLoggedIn && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT m.* FROM recipes m JOIN favorites f ON m.id = f.recipe_id WHERE f.user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $favorites = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Món Yêu Thích</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Abyssinica+SIL&display=swap" />
   

  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f9f9f9;
    }

    h2 {
      text-align: center;
      margin-top: 30px;
      color: #8b0b0b;
      font-family: 'Abyssinica SIL', serif;
    }

    .food-item {
      display: flex;
      flex-direction: column;
      transition: transform 0.3s;
      height: 100%;
    }

    .food-image {
      width: 100%;
      height: 220px;
      object-fit: cover;
      border-radius: 10px;
    }

    .food-box {
      background-color: rgba(139, 11, 11, 0.9);
      border-radius: 10px;
      padding-top: 20px;
      margin-top: -20px;
      text-align: center;
      overflow: hidden;
      border: 1px solid rgba(139, 11, 11, 0.9);
      transition: all 0.6s ease;
    }

    .food-box h3 {
      font-size: 1.1rem;
      color: #fff;
      font-family: 'Abyssinica SIL', serif;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .food-box p {
      background-color: #f8eeee;
      color: #000;
      font-size: 0.90rem;
      text-align: justify;
      padding: 10px;
      margin: 0 15px 15px;
      border-radius: 10px;
      opacity: 0;
      max-height: 0;
      overflow: hidden;
      transition: all 0.6s ease;
    }

    .food-item:hover {
      transform: scale(1.03);
    }

    .food-item:hover .food-box p {
      opacity: 1;
      max-height: 120px;
    }

    .no-favorites {
      text-align: center;
      font-size: 1.2rem;
      color: #666;
    }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<h2>Món Ăn Yêu Thích Của Bạn</h2>

<div class="container py-4">
  <div class="row">
    <?php if (!$isLoggedIn): ?>
      <div class="col-12">
        <p class="no-favorites text-danger">
          Vui lòng <a href="login.php">đăng nhập</a> để xem món yêu thích của bạn.
        </p>
      </div>
    <?php elseif (empty($favorites)): ?>
      <div class="col-12">
        <p class="no-favorites">Bạn chưa thêm món nào vào mục yêu thích.</p>
      </div>
    <?php else: ?>
      <?php foreach ($favorites as $row): ?>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="food-item">
            <a href="recipe_detail.php?recipe_id=<?= htmlspecialchars($row['id']); ?>">
              <img class="food-image" src="<?= htmlspecialchars($row['banner_image']); ?>" alt="Ảnh món ăn">
            </a>
            <div class="food-box">
              <a href="recipe_detail.php?recipe_id=<?= htmlspecialchars($row['id']); ?>" style="text-decoration: none;">
                <h3><?= htmlspecialchars($row['title']); ?></h3>
              </a>
              <p><?= htmlspecialchars($row['description']); ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<!-- Bootstrap Bundle JS (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
