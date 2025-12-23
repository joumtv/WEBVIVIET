<?php
// handle_comment.php

// Tắt hiển thị lỗi PHP trực tiếp (chỉ nên dùng trên production)
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

// Khởi tạo session
session_start();

// Đảm bảo chỉ trả về JSON
header('Content-Type: application/json');

// Kiểm tra CSRF token
if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    echo json_encode(['success' => false, 'message' => 'CSRF token không hợp lệ']);
    http_response_code(403);
    exit;
}

// Kết nối database
$conn = new mysqli("localhost", "root", "", "webviviet");
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Kết nối database thất bại: ' . $conn->connect_error]);
    http_response_code(500);
    exit;
}

// Thiết lập charset để hỗ trợ tiếng Việt
$conn->set_charset("utf8mb4");

// Kiểm tra action
$action = isset($_POST['action']) ? $_POST['action'] : '';

// Logging để debug
file_put_contents('debug.log', date('Y-m-d H:i:s') . ' - Action: ' . $action . "\n", FILE_APPEND);
file_put_contents('debug.log', date('Y-m-d H:i:s') . ' - POST data: ' . print_r($_POST, true) . "\n", FILE_APPEND);

if ($action === 'delete') {
    // Xử lý xóa bình luận
    if (!isset($_POST['delete_id']) || !is_numeric($_POST['delete_id'])) {
        echo json_encode(['success' => false, 'message' => 'Thiếu hoặc ID bình luận không hợp lệ']);
        http_response_code(400);
        exit;
    }

    $delete_id = intval($_POST['delete_id']);

    // Xóa các rating liên quan trong bảng comment_ratings
    $delete_rating_sql = "DELETE FROM comment_ratings WHERE comment_id = ?";
    $delete_rating_stmt = $conn->prepare($delete_rating_sql);
    if (!$delete_rating_stmt) {
        echo json_encode(['success' => false, 'message' => 'Lỗi chuẩn bị câu lệnh SQL (xóa rating): ' . $conn->error]);
        http_response_code(500);
        exit;
    }
    $delete_rating_stmt->bind_param("i", $delete_id);
    $delete_rating_stmt->execute();
    $delete_rating_stmt->close();

    // Xóa bình luận từ bảng comments
    $sql = "DELETE FROM comments WHERE id_cmt = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Lỗi chuẩn bị câu lệnh SQL: ' . $conn->error]);
        http_response_code(500);
        exit;
    }

    $stmt->bind_param("i", $delete_id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Xóa bình luận thành công']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Không tìm thấy bình luận để xóa']);
            http_response_code(404);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Lỗi khi xóa bình luận: ' . $stmt->error]);
        http_response_code(500);
    }
    $stmt->close();
} elseif ($action === 'edit') {
    // Xử lý sửa bình luận
    if (!isset($_POST['id_cmt'], $_POST['name'], $_POST['comment'], $_POST['rating'], $_POST['recipe_id'])) {
        echo json_encode(['success' => false, 'message' => 'Thiếu dữ liệu cần thiết để sửa bình luận']);
        http_response_code(400);
        exit;
    }

    $id_cmt = intval($_POST['id_cmt']);
    $name = trim($_POST['name']);
    $comment = trim($_POST['comment']);
    $rating = intval($_POST['rating']);
    $recipe_id = intval($_POST['recipe_id']);

    // Cập nhật bình luận
    $sql = "UPDATE comments SET recipe_id = ?, name = ?, comment = ? WHERE id_cmt = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Lỗi chuẩn bị câu lệnh SQL: ' . $conn->error]);
        http_response_code(500);
        exit;
    }

    $stmt->bind_param("issi", $recipe_id, $name, $comment, $id_cmt);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0 || $rating > 0) { // Kiểm tra nếu có thay đổi hoặc cần cập nhật rating
            // Xóa rating cũ (nếu có)
            $delete_rating_sql = "DELETE FROM comment_ratings WHERE comment_id = ?";
            $delete_stmt = $conn->prepare($delete_rating_sql);
            if (!$delete_stmt) {
                echo json_encode(['success' => false, 'message' => 'Lỗi chuẩn bị câu lệnh SQL: ' . $conn->error]);
                http_response_code(500);
                exit;
            }
            $delete_stmt->bind_param("i", $id_cmt);
            $delete_stmt->execute();
            $delete_stmt->close();

            // Thêm rating mới (nếu có)
            if ($rating > 0) {
                $rating_sql = "INSERT INTO comment_ratings (comment_id, rating) VALUES (?, ?)";
                $rating_stmt = $conn->prepare($rating_sql);
                if (!$rating_stmt) {
                    echo json_encode(['success' => false, 'message' => 'Lỗi chuẩn bị câu lệnh SQL: ' . $conn->error]);
                    http_response_code(500);
                    exit;
                }
                $rating_stmt->bind_param("ii", $id_cmt, $rating);
                $rating_stmt->execute();
                $rating_stmt->close();
            }

            echo json_encode(['success' => true, 'message' => 'Sửa bình luận thành công']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Không có thay đổi nào được thực hiện']);
            http_response_code(200);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Lỗi khi sửa bình luận: ' . $stmt->error]);
        http_response_code(500);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Hành động không hợp lệ']);
    http_response_code(400);
    exit;
}

$conn->close();
?>