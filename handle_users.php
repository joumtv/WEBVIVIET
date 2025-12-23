<?php
// handle_users.php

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
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID người dùng không hợp lệ']);
    http_response_code(400);
    exit;
}

// Kiểm tra xem user có tồn tại không trước khi thực hiện hành động
$check_sql = "SELECT id FROM user WHERE id = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("i", $id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();
if ($check_result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Người dùng không tồn tại']);
    http_response_code(404);
    $check_stmt->close();
    $conn->close();
    exit;
}
$check_stmt->close();

if ($action === 'block') {
    $sql = "UPDATE user SET is_blocked = 1 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Tài khoản đã bị chặn']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Lỗi khi chặn tài khoản: ' . $stmt->error]);
        http_response_code(500);
    }
    $stmt->close();
} elseif ($action === 'unblock') {
    $sql = "UPDATE user SET is_blocked = 0 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Tài khoản đã được bỏ chặn']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Lỗi khi bỏ chặn tài khoản: ' . $stmt->error]);
        http_response_code(500);
    }
    $stmt->close();
} elseif ($action === 'delete') {
    // Xóa dữ liệu liên quan trước (nếu có bảng liên quan)
    $conn->query("DELETE FROM comments WHERE user_id = $id");
    $conn->query("DELETE FROM likes WHERE user_id = $id");
    $conn->query("DELETE FROM favorites WHERE user_id = $id");

    $sql = "DELETE FROM user WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Xóa tài khoản thành công']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Lỗi khi xóa tài khoản: ' . $stmt->error]);
        http_response_code(500);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Hành động không hợp lệ']);
    http_response_code(400);
}

$conn->close();
?>