<?php
// Thông tin kết nối MySQL – điều chỉnh host, user, password, dbname theo cấu hình của bạn
date_default_timezone_set('Asia/Ho_Chi_Minh');
$host = 'localhost';
$user = 'root';
$password = '';   // nếu có mật khẩu thì thay đổi ở đây
$dbname = 'webviviet';

// Tạo kết nối
$conn = new mysqli($host, $user, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>