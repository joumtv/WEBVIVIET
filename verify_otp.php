<?php
session_start();

// Redirect if no reset email
if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enteredOtp = trim($_POST['otp']);
    $email = $_SESSION['reset_email'];

    $conn = new mysqli("localhost", "root", "", "webviviet");
    if ($conn->connect_error) {
        die("Kết nối thất bại: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("SELECT otp_code, otp_expiry FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        if ($enteredOtp === $user['otp_code']) {
            if (strtotime($user['otp_expiry']) >= time()) {
                // OTP correct
                $_SESSION['otp_verified'] = true;
                header("Location: reset_password.php");
                exit;
            } else {
                $error = "Mã OTP đã hết hạn.";
            }
        } else {
            $error = "Mã OTP không chính xác.";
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
            <h4 class="text-center mb-4">Xác minh OTP</h4>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label>Nhập mã OTP:</label>
                    <input type="text" class="form-control" name="otp" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Xác minh</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>

