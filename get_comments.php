<?php
require_once 'connect.php';
require_once 'CommentModel.php';

// Kiểm tra kết nối cơ sở dữ liệu
if (!$conn) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$recipeId = isset($_GET['recipe_id']) ? intval($_GET['recipe_id']) : 0; // Cho phép recipe_id = 0
$offset = intval($_GET['offset'] ?? 0);
$limit = 6;

// Đếm tổng số bình luận
$sqlCount = "SELECT COUNT(*) AS cnt FROM comments c";
if ($recipeId > 0) {
    $sqlCount .= " WHERE c.recipe_id = ?";
}
$stmtCount = $conn->prepare($sqlCount);
if (!$stmtCount) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Prepare statement failed: ' . $conn->error]);
    exit;
}
if ($recipeId > 0) {
    $stmtCount->bind_param("i", $recipeId);
}
$stmtCount->execute();
$result = $stmtCount->get_result();
if ($result === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Query execution failed: ' . $conn->error]);
    exit;
}
$totalComments = $result->fetch_assoc()['cnt'] ?? 0;
$stmtCount->close();

// Lấy danh sách bình luận
$model = new CommentModel($conn);
$comments = $model->getComments($recipeId, $limit, $offset);

// Trả về dữ liệu JSON
header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'totalComments' => $totalComments,
    'comments' => $comments
]);
?>