<?php
require_once 'connect.php';
require_once 'CommentModel.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = intval($data['id'] ?? 0);

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid comment ID']);
    exit;
}

$model = new CommentModel($conn);
$success = $model->deleteComment($id);

header('Content-Type: application/json');
echo json_encode(['success' => $success]);
?>
