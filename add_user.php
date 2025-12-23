<?php
// add_user.php

header('Content-Type: application/json');

session_start();
if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    echo json_encode(['success' => false, 'message' => 'CSRF token không hợp lệ']);
    http_response_code(403);
    exit;
}

$conn = new mysqli("localhost", "root", "", "webviviet");
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Kết nối database thất bại: ' . $conn->connect_error]);
    http_response_code(500);
    exit;
}

$action = $_POST['action'] ?? '';
if ($action !== 'add') {
    echo json_encode(['success' => false, 'message' => 'Hành động không hợp lệ']);
    http_response_code(400);
    exit;
}

$username = $conn->real_escape_string($_POST['username'] ?? '');
$email = $conn->real_escape_string($_POST['email'] ?? '');
$password = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);
$role = $conn->real_escape_string($_POST['role'] ?? '');

if (empty($username) || empty($email) || empty($password) || empty($role)) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng điền đầy đủ thông tin']);
    $conn->close();
    exit;
}

// Kiểm tra username và email đã tồn tại chưa
$check_sql = "SELECT id FROM user WHERE username = ? OR email = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("ss", $username, $email);
$check_stmt->execute();
$check_result = $check_stmt->get_result();
if ($check_result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Tên người dùng hoặc email đã tồn tại']);
    $check_stmt->close();
    $conn->close();
    exit;
}
$check_stmt->close();

// Thêm tài khoản mới
$sql = "INSERT INTO user (username, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $username, $email, $password, $role);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Thêm tài khoản thành công']);
} else {
    echo json_encode(['success' => false, 'message' => 'Lỗi khi thêm tài khoản: ' . $stmt->error]);
    http_response_code(500);
}

$stmt->close();
$conn->close();
?>