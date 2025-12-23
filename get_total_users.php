<?php
// get_total_users.php

header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "webviviet");
if ($conn->connect_error) {
    echo json_encode(['error' => 'Kết nối database thất bại: ' . $conn->connect_error]);
    http_response_code(500);
    exit;
}

// Lấy tham số từ query string
$role = isset($_GET['role']) ? $_GET['role'] : '';

$sql = "SELECT COUNT(*) as total FROM user WHERE 1=1";
if (!empty($role)) {
    $sql .= " AND role = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $role);
} else {
    $stmt = $conn->prepare($sql);
}

if (!$stmt) {
    echo json_encode(['error' => 'Lỗi chuẩn bị câu lệnh SQL: ' . $conn->error]);
    http_response_code(500);
    exit;
}

$stmt->execute();
$result = $stmt->get_result();
$total = $result->fetch_assoc()['total'];

$stmt->close();
$conn->close();

echo json_encode(['total' => $total]);
?>