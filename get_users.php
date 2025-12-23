<?php
// get_users.php

header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "webviviet");
if ($conn->connect_error) {
    echo json_encode(['error' => 'Kết nối database thất bại: ' . $conn->connect_error]);
    http_response_code(500);
    exit;
}

// Lấy tham số từ query string
$role = isset($_GET['role']) ? $_GET['role'] : '';
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 6;
$offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;

// Xây dựng truy vấn
$sql = "SELECT id, username, email, role, is_blocked, created_at 
        FROM user 
        WHERE 1=1";
$params = [];
$types = "";

if (!empty($role)) {
    $sql .= " AND role = ?";
    $params[] = $role;
    $types .= "s";
}

$sql .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;
$types .= "ii";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['error' => 'Lỗi chuẩn bị câu lệnh SQL: ' . $conn->error]);
    http_response_code(500);
    exit;
}

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
$users = [];

while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

$stmt->close();
$conn->close();

echo json_encode($users);
?>