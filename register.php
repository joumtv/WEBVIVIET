<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'PHPMailer-master/src/PHPMailer.php';
require_once 'PHPMailer-master/src/SMTP.php';
require_once 'PHPMailer-master/src/Exception.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($password !== $confirmPassword) {
        $error = "Mật khẩu xác nhận không khớp.";
    } else {
        $conn = new mysqli("localhost", "root", "", "webviviet");
        if ($conn->connect_error) {
            die("Lỗi kết nối: " . $conn->connect_error);
        }

        $stmt = $conn->prepare("SELECT * FROM user WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Tên đăng nhập hoặc email đã tồn tại.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $otp = rand(100000, 999999);
            $otp_expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

            $is_verified = 0;
            $stmt = $conn->prepare("INSERT INTO user (username, email, password, otp_code, otp_expiry, is_verified) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssi", $username, $email, $hashedPassword, $otp, $otp_expiry, $is_verified);
            
            if ($stmt->execute()) {
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'joumitthavong@gmail.com';
                    $mail->Password = 'wgoggxpomzfrgqde';
                    $mail->SMTPSecure = 'tls';
                    $mail->Port = 587;

                    $mail->setFrom('your_email@gmail.com', 'Vị Việt');
                    $mail->addAddress($email, $username);

                    $mail->isHTML(true);
                    $mail->Subject = 'Xác minh tài khoản - Vị Việt';
                    $mail->Body = "<p>Chào $username,</p><p>Mã xác thực của bạn là: <strong>$otp</strong></p><p>Mã này sẽ hết hạn sau 10 phút.</p>";

                    $mail->send();

                    $_SESSION['verify_email'] = $email;
                    $_SESSION['show_otp_modal'] = true;

                    header("Location: verify.php");
                    exit();
                } catch (Exception $e) {
                    $error = "Không thể gửi mã OTP. Lỗi: {$mail->ErrorInfo}";
                }
            } else {
                $error = "Đã xảy ra lỗi khi đăng ký.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản - Vị Việt</title>
    <!-- Nhúng Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Nhúng Font Awesome cho các icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Nhúng CSS tùy chỉnh của bạn -->
    <link rel="stylesheet" href="login.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fdf6f0;
            margin: 0; /* Loại bỏ margin mặc định */
            min-height: 100vh; /* Đảm bảo body chiếm toàn bộ chiều cao */
            display: flex;
            flex-direction: column; /* Để navbar và nội dung xếp dọc */
        }
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            margin: 20px auto; /* Căn giữa và thêm khoảng cách */
        }
      h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #8b0b0b;
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
            line-height: 1.2;
        }
        .input-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }
        button {
            width: 100%;
            background-color: #8b0b0b;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }
        .message {
            margin-top: 20px;
            padding: 10px;
            border-radius: 6px;
        }
        .error {
            background-color: #ffdede;
            color: #a10000;
        }
        .success {
            background-color: #ddffdd;
            color: #006600;
        }
        /* Đảm bảo navbar full-width */
        .custom-navbar {
            width: 100%;
            background-color: #333; /* Màu nền tùy chỉnh nếu navbar.css chưa có */
            position: sticky;
            top: 0;
            z-index: 1000;
        }
    </style>
</head>
<body>
    <!-- Nhúng navbar -->
    <?php require 'navbar.php'; ?>

    <div class="form-container">
        <h2>Đăng ký tài khoản</h2>
        <form method="post" action="register.php">
            <div class="input-group">
                <label for="username">Tên đăng nhập:</label>
                <input type="text" id="username" name="username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>
            <div class="input-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="input-group">
                <label for="password">Mật khẩu:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="input-group">
                <label for="confirm_password">Xác nhận mật khẩu:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit">Đăng ký</button>
        </form>
        <?php if (!empty($error)): ?>
            <div class="message error"><?= $error ?></div>
        <?php endif; ?>
    </div>

    <!-- Nhúng Bootstrap JS và Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>