<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require 'PHPMailer-master/src/Exception.php';

$error = $success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $conn = new mysqli("localhost", "root", "", "webviviet");

    if ($conn->connect_error) {
        die("Kết nối thất bại: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("SELECT id, username FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        $otp = rand(100000, 999999);
        $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

        $update = $conn->prepare("UPDATE user SET otp_code = ?, otp_expiry = ? WHERE id = ?");
        $update->bind_param("ssi", $otp, $expiry, $user['id']);
        $update->execute();

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'joumitthavong@gmail.com';
            $mail->Password = 'wgoggxpomzfrgqde';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('joumitthavong@gmail.com', 'Vị Việt');
            $mail->addAddress($email, $user['username']);
            $mail->isHTML(true);
            $mail->Subject = 'Khôi phục mật khẩu - Vị Việt';
            $mail->Body = "<p>Xin chào {$user['username']},</p><p>Mã OTP của bạn là: <strong>$otp</strong></p><p>Mã này sẽ hết hạn sau 10 phút.</p>";

            $mail->send();

            session_start();
            $_SESSION['reset_email'] = $email;
            header("Location: verify_otp.php");
            exit;
        } catch (Exception $e) {
            $error = "Không thể gửi email: " . $mail->ErrorInfo;
        }
    } else {
        $error = "Email không tồn tại trong hệ thống.";
    }
}
?>

<!-- HTML -->
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quên mật khẩu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 400px;">
        <div class="card-body">
            <h4 class="text-center mb-4">Quên mật khẩu</h4>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label>Email của bạn:</label>
                    <input type="email" class="form-control" name="email" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Gửi OTP</button>
            </form>
        
        </div>
    </div>
</div>
</body>
</html>
