<?php
session_start();
include "connect.php";

// ✅ Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "Vui lòng đăng nhập để thêm vào mục yêu thích.";
    exit;
}

$user_id = $_SESSION['user_id'];
$recipe_id = isset($_POST['recipe_id']) ? intval($_POST['recipe_id']) : 0;

// ✅ Validate input
if ($recipe_id <= 0) {
    echo "ID món ăn không hợp lệ.";
    exit;
}

// ✅ Check if this favorite already exists
$sqlCheck = "SELECT * FROM favorites WHERE user_id = ? AND recipe_id = ?";
$stmt = $conn->prepare($sqlCheck);
$stmt->bind_param("ii", $user_id, $recipe_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // ✅ Already exists, remove it
    $sqlDelete = "DELETE FROM favorites WHERE user_id = ? AND recipe_id = ?";
    $stmt = $conn->prepare($sqlDelete);
    $stmt->bind_param("ii", $user_id, $recipe_id);
    $stmt->execute();
    echo "Mon ăn đã được xóa khỏi ra món ăn yêu thích";
} else {
    // ✅ Not exists, add it
    $sqlInsert = "INSERT INTO favorites (user_id, recipe_id) VALUES (?, ?)";
    $stmt = $conn->prepare($sqlInsert);
    $stmt->bind_param("ii", $user_id, $recipe_id);
    $stmt->execute();
    echo "Mon ăn đã được thêm vào món ăn yêu thích";
}
?>
