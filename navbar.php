<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kết nối DB (nếu chưa kết nối thì kết nối)
if (!isset($conn)) {
    $conn = new mysqli("localhost", "root", "", "webviviet");
    if ($conn->connect_error) {
        die("Kết nối thất bại: " . $conn->connect_error);
    }
}

// Hàm lấy dữ liệu món ăn theo vùng
if (!function_exists('load_region')) {
    function load_region($conn, $region) {
        $stmt = $conn->prepare("SELECT id, ten_mon, recipe_id FROM mon_an_bac_trung_nam WHERE hide = 0 AND khu_vuc = ? ORDER BY order_index ASC ");
        $stmt->bind_param("s", $region);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res->fetch_all(MYSQLI_ASSOC);
    }
}

$bac = load_region($conn, 'Bac');
$trung = load_region($conn, 'Trung');
$nam = load_region($conn, 'Nam');

// Kiểm tra vai trò người dùng
$isLoggedIn = isset($_SESSION['username']) && !empty($_SESSION['username']);
$isAdmin = $isLoggedIn && isset($_SESSION['role']) && strtolower(trim($_SESSION['role'])) === 'admin';

?>

<link rel="stylesheet" href="/webviviet/navbar.css?v=<?= time() ?>">

<nav class="navbar navbar-expand-lg custom-navbar">
    <div class="container">
        <a class="navbar-brand text-white fw-bold" href="index.php">VỊ VIỆT</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link text-white" href="index.php"><b>TRANG CHỦ</b></a></li>
                <li class="nav-item dropdown custom-dropdown">
                    <a class="nav-link text-white" href="TrangDauBac.php"><b>ẨM THỰC MIỀN BẮC</b></a>
                    <ul class="dropdown-menu">
                        <?php foreach ($bac as $mon): ?>
                            <li><a class="dropdown-item" href="recipe_detail.php?recipe_id=<?= $mon['recipe_id'] ?>">
                                <?= htmlspecialchars($mon['ten_mon']) ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="nav-item dropdown custom-dropdown">
                    <a class="nav-link text-white" href="TrangDauTrung.php"><b>ẨM THỰC MIỀN TRUNG</b></a>
                    <ul class="dropdown-menu">
                        <?php foreach ($trung as $mon): ?>
                            <li><a class="dropdown-item" href="recipe_detail.php?recipe_id=<?= $mon['recipe_id'] ?>">
                                <?= htmlspecialchars($mon['ten_mon']) ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="nav-item dropdown custom-dropdown">
                    <a class="nav-link text-white" href="TrangDauNam.php"><b>ẨM THỰC MIỀN NAM</b></a>
                    <ul class="dropdown-menu">
                        <?php foreach ($nam as $mon): ?>
                            <li><a class="dropdown-item" href="recipe_detail.php?recipe_id=<?= $mon['recipe_id'] ?>">
                                <?= htmlspecialchars($mon['ten_mon']) ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            </ul>
        </div>
        <!-- Bên phải navbar -->
        <div class="navbar-icons d-flex align-items-center">
            <a href="search.php" class="icon-btn"><i class="fas fa-search"></i></a>
            <a href="favorites.php" class="icon-btn"><i class="fas fa-heart"></i></a>

            <!-- Tài khoản người dùng -->
            <div class="dropdown d-inline">
                <span class="icon-btn dropdown-toggle text-white" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user"></i>
                    <?php if ($isLoggedIn): ?>
                        <span class="ms-1"><?= htmlspecialchars($_SESSION['username']) ?></span>
                    <?php endif; ?>
                </span>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                    <?php if ($isLoggedIn): ?>
                        <li><span class="dropdown-item-text">Xin chào, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php">Đăng xuất</a></li>
                    <?php else: ?>
                        <li><a class="dropdown-item" href="login.php">Đăng nhập</a></li>
                        <li><a class="dropdown-item" href="register.php">Đăng ký</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Admin settings -->
            <?php if ($isAdmin): ?>
                <div class="dropdown d-inline me-2">
                    <span class="icon-btn dropdown-toggle" id="adminSettingDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-cog"></i>
                    </span>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminSettingDropdown">
                        <li><a class="dropdown-item" href="manage.php">Quản lý bài viết</a></li>
                        <li><a class="dropdown-item" href="/webviviet/admin_comments.php">Quản lý bình luận</a></li>
                        <li><a class="dropdown-item" href="admin_users.php">Quản lý người dùng</a></li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>