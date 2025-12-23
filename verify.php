<?php
session_start();
$success = "";
$error = "";

if (!isset($_SESSION['verify_email'])) {
    header("Location: register.php");
    exit;
}

$email = $_SESSION['verify_email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enteredOtp = trim($_POST['otp']);

    $conn = new mysqli("localhost", "root", "", "webviviet");
    if ($conn->connect_error) {
        die("Kết nối thất bại: " . $conn->connect_error);
    }

    // Get OTP and expiry from database
    $stmt = $conn->prepare("SELECT otp_code, otp_expiry FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $otp_code = $user['otp_code'];
        $otp_expiry = $user['otp_expiry'];

        if ($enteredOtp === $otp_code) {
            if (strtotime($otp_expiry) >= time()) {
                // Update user as verified
                $update = $conn->prepare("UPDATE user SET otp_code = NULL, otp_expiry = NULL, is_verified = 1 WHERE email = ?");
                $update->bind_param("s", $email);
                $update->execute();

                $success = "Xác minh thành công! Bạn có thể đăng nhập.";
                unset($_SESSION['verify_email']);
                unset($_SESSION['show_otp_modal']);
            } else {
                $error = "Mã OTP đã hết hạn.";
            }
        } else {
            $error = "Mã OTP không đúng.";
        }
    } else {
        $error = "Không tìm thấy người dùng.";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xác minh OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 400px;">
        <div class="card-body">
            <h4 class="card-title text-center mb-4">Xác minh Email</h4>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php elseif ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
                <a href="login.php" class="btn btn-success w-100 mt-3">Đăng nhập ngay</a>
            <?php else: ?>
                <form method="POST">
                    <div class="mb-3">
                        <label for="otp" class="form-label">Nhập mã OTP đã gửi tới email của bạn</label>
                        <input type="text" class="form-control" name="otp" id="otp" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Xác minh</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
