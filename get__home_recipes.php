<?php
require_once 'connect.php';

header('Content-Type: application/json');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['error' => 'Thiếu tham số id']);
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT id, title, description, banner_image, nguon_dang, date_created 
        FROM recipes 
        WHERE id = ? AND hide = 0";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    echo json_encode(['error' => 'Lỗi chuẩn bị câu truy vấn: ' . $conn->error]);
    exit;
}

$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    $result = $stmt->get_result();
    $recipe = $result->fetch_assoc();
    echo json_encode($recipe ?: []);
} else {
    echo json_encode(['error' => 'Lỗi thực thi câu truy vấn: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>