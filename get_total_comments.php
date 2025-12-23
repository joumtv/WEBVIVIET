<?php
header('Content-Type: application/json');
require 'connect.php';

// Lấy recipe_id từ query string
$recipe_id = isset($_GET['recipe_id']) && $_GET['recipe_id'] !== '' ? intval($_GET['recipe_id']) : 0;

// Xây dựng câu truy vấn
$sql = "SELECT COUNT(*) as total FROM comments c";
$params = [];
if ($recipe_id > 0) {
    $sql .= " WHERE c.recipe_id = ?";
    $params[] = $recipe_id;
}

// Chuẩn bị và thực thi truy vấn
$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param("i", ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$total = $result->fetch_assoc()['total'];

// Trả về JSON
echo json_encode(['total' => $total]);

$stmt->close();
$conn->close();
?>