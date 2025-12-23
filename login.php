<?php
session_start(); 

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $conn = new mysqli("localhost", "root", "", "webviviet");
    if ($conn->connect_error) {
        die("Lỗi kết nối: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            // Save login info into session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = trim($user['role']);
            
            // ===== ADDED Remember Me: Store cookies if checkbox is checked =====
            if (isset($_POST['remember_me'])) {
                setcookie("remember_username", $username, time() + (86400 * 30), "/"); // 30 days
                setcookie("remember_password", base64_encode($password), time() + (86400 * 30), "/");
            } else {
                // If not checked, delete cookies
                setcookie("remember_username", "", time() - 3600, "/");
                setcookie("remember_password", "", time() - 3600, "/");
            }
            // ===== End Remember Me block =====

            $stmt->close();
            $conn->close();
            header("Location: index.php");
            exit;
        } else {
            $error = "Sai mật khẩu.";
        }
    } else {
        $error = "Tên đăng nhập không tồn tại.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Đăng Nhập - Vị Việt</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
  <link rel="stylesheet" href="/webviviet/darkmode.css"/> <!-- Nhúng darkmode.css -->

  <style>
    body {
        margin: 0;
        padding: 0;
        min-height: 100vh;
        background: url('assets/img/bg_login.jpg') no-repeat center center fixed;
        background-size: cover;
        font-family: Arial, sans-serif;
    }

    .login-container {
        max-width: 400px;
        margin: 100px auto;
        padding: 25px;
        background-color: rgba(255, 255, 255, 0.95);
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .login-form h2 {
        color: #8b0b0b;
    }

    .btn-danger {
        background-color: #8b0b0b;
        border: none;
    }

    .btn-danger:hover {
        background-color: #a61d1d;
    }

    .form-check-label,
    .input-group-text {
        font-weight: 500;
    }

    .modal-content.border-danger {
        border: 2px solid #dc3545;
    }
  </style>
</head>

<body>

<?php include "navbar.php"; ?>

<div class="login-container">
    <form class="login-form" method="POST" action="">
        <h2 class="text-center mb-4">Đăng Nhập</h2>

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="fas fa-user"></i></span>
            <!-- Auto-fill username from cookie -->
            <input type="text" class="form-control" name="username" placeholder="Tên đăng nhập"
                value="<?php echo isset($_COOKIE['remember_username']) ? htmlspecialchars($_COOKIE['remember_username']) : ''; ?>" required>
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
            <!--  Auto-fill password from cookie (decoded) -->
            <input type="password" class="form-control" name="password" placeholder="Mật khẩu" required id="loginPassword"
                value="<?php echo isset($_COOKIE['remember_password']) ? htmlspecialchars(base64_decode($_COOKIE['remember_password'])) : ''; ?>">
            <span class="input-group-text" id="peekPassword">
                <i class="fas fa-eye"></i>
            </span>
        </div>  

        <div class="form-check mb-3">
            <!-- Remember Me checkbox with name + pre-check -->
            <input type="checkbox" class="form-check-input" id="rememberMe" name="remember_me"
                <?php echo isset($_COOKIE['remember_username']) ? 'checked' : ''; ?>>
            <label class="form-check-label" for="rememberMe">Ghi nhớ đăng nhập</label>
        </div>

        <button type="submit" class="btn btn-danger w-100">Đăng Nhập</button>

        <div class="text-center mt-3">
            <a href="forgot_password.php">Quên mật khẩu?</a> | <a href="register.php">Đăng ký</a>
        </div>
    </form>
</div>

<!-- Modal báo lỗi -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-danger">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="errorModalLabel">Lỗi đăng nhập</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body">
        <?php echo htmlspecialchars($error); ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php if (!empty($error)): ?>
<script>
    const errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
    errorModal.show();
</script>
<?php endif; ?>

<script>

const passwordInput = document.getElementById("loginPassword");
const peekButton = document.getElementById("peekPassword");

peekButton.addEventListener("mousedown", () => {
    passwordInput.type = "text";
});
peekButton.addEventListener("mouseup", () => {
    passwordInput.type = "password";
});
peekButton.addEventListener("mouseleave", () => {
    passwordInput.type = "password";
});
</script>
<script src="/webviviet/darkmode.js"></script> <!-- Nhúng darkmode.js -->

</body>
</html>

<?php
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>
