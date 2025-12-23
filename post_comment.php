<?php
session_start(); // Changed
require_once 'connect.php';
require_once 'CommentModel.php';

// chỉ cho user đã login
if (!isset($_SESSION['user_id'])) { // Changed
    http_response_code(403);
    echo json_encode(['success'=>false,'message'=>'Vui lòng đăng nhập để bình luận.']);  // Changed
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$comment = trim($data['comment'] ?? '');
$rating = intval($data['rating'] ?? 0);
$recipeId = intval($data['recipe_id'] ?? 0);

if (empty($name) || empty($comment) || $rating < 1 || $rating > 5 || $recipeId <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$model = new CommentModel($conn);
$commentId = $model->addComment($recipeId, $name, $comment, $rating);

if ($commentId) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'id' => $commentId,
        'name' => $name,
        'comment' => $comment,
        'rating' => $rating,
        'created_at' => date('Y-m-d H:i:s')
    ]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to add comment']);
}
?>
