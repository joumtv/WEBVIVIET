<?php
session_start(); // Changed
require 'connect.php';
include_once 'navbar.php';

// Kiểm tra kết nối database
if (!$conn) {
    die("Lỗi kết nối database: " . mysqli_connect_error());
}

// Kiểm tra tham số recipe_id
if (!isset($_GET['recipe_id']) || !is_numeric($_GET['recipe_id'])) {
    echo "Không tìm thấy món ăn! (Tham số recipe_id không hợp lệ)";
    exit;
}
$recipe_id = intval($_GET['recipe_id']);

// Tăng view
$update_views = $conn->query("UPDATE recipes SET views = views + 1 WHERE id = $recipe_id");
if (!$update_views) {
    error_log("Lỗi khi tăng views: " . $conn->error);
    echo "Lỗi khi tăng views: " . $conn->error;
    exit;
}

define('LIMIT_COMMENTS', 6);

// Lấy thông tin recipe
$stmt = $conn->prepare("
    SELECT id, title, banner_image, description, date_created, views
    FROM recipes 
    WHERE id = ? AND hide = 0
");
if (!$stmt) {
    echo "Lỗi chuẩn bị truy vấn: " . $conn->error;
    exit;
}
$stmt->bind_param("i", $recipe_id);
if (!$stmt->execute()) {
    echo "Lỗi thực thi truy vấn: " . $stmt->error;
    exit;
}
$recipe = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$recipe) {
    echo "Không tìm thấy công thức! (ID: $recipe_id)";
    exit;
}

// Lấy các section liên quan
$sections = [];
$stmt = $conn->prepare("
    SELECT s.id AS section_id, st.code, COALESCE(s.title_override, st.default_title) AS title, 
           COALESCE(s.heading_level, st.heading_level) AS heading_level
    FROM recipe_sections s
    JOIN section_types st ON s.section_type_id = st.id
    WHERE s.recipe_id = ? AND s.hide = 0
    ORDER BY s.order_index ASC
");
if (!$stmt) {
    echo "Lỗi chuẩn bị truy vấn section: " . $conn->error;
    exit;
}
$stmt->bind_param("i", $recipe_id);
if (!$stmt->execute()) {
    echo "Lỗi thực thi truy vấn section: " . $stmt->error;
    exit;
}
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $sections[] = $row;
}
$stmt->close();

// Helper render heading
function headingTag($level, $text) {
    $tag = "h" . intval($level);
    return "<$tag class='section-title'>" . htmlspecialchars($text) . "</$tag>";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($recipe['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Abyssinica+SIL&display=swap"/>
    <link rel="stylesheet" href="recipe_detail.css?v=<?=time()?>"> 
</head>
<body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="comments.js?v=<?=time()?>"></script>

<div class="recipe-detail-container">
    <?php if (!empty($recipe['banner_image'])): ?>
        <div class="recipe-banner">
            <img src="<?= htmlspecialchars($recipe['banner_image']) ?>" alt="Ảnh banner">
        </div>
    <?php endif; ?>

    <div class="recipe-content">
        <h1 class="recipe-title"><?= htmlspecialchars($recipe['title']) ?></h1>

        <?php if (!empty($recipe['description'])): ?>
            <p class="recipe-description"><?= nl2br(htmlspecialchars($recipe['description'])) ?></p>
        <?php endif; ?>

        <?php foreach ($sections as $sec): ?>
            <?= headingTag($sec['heading_level'], $sec['title']) ?>

            <?php if ($sec['code'] === 'ingredients'): ?>
                <ul class="ingredients-list">
<?php
    $stmt = $conn->prepare("SELECT name FROM recipe_ingredients WHERE section_id = ? AND hide = 0 ORDER BY order_index ASC");
    if (!$stmt) {
        echo "Lỗi chuẩn bị truy vấn ingredients: " . $conn->error;
        exit;
    }
    $stmt->bind_param("i", $sec['section_id']);
    if (!$stmt->execute()) {
        echo "Lỗi thực thi truy vấn ingredients: " . $stmt->error;
        exit;
    }
    $items = $stmt->get_result();
    while ($item = $items->fetch_assoc()):
        $lines = explode("\n", $item['name']);
        foreach ($lines as $line):
            if (trim($line) !== ''):
?>
    <li class="ingredient-item"><?= htmlspecialchars(trim($line)) ?></li>
<?php 
            endif;
        endforeach;
    endwhile; 
    $stmt->close(); 
?>
</ul>

            <?php elseif ($sec['code'] === 'steps'): ?>
                <ul class="steps-list">
                <?php
                    $stmt = $conn->prepare("SELECT id, step_number, content FROM recipe_steps WHERE section_id = ? AND hide = 0 ORDER BY step_number ASC");
                    if (!$stmt) {
                        echo "Lỗi chuẩn bị truy vấn steps: " . $conn->error;
                        exit;
                    }
                    $stmt->bind_param("i", $sec['section_id']);
                    if (!$stmt->execute()) {
                        echo "Lỗi thực thi truy vấn steps: " . $stmt->error;
                        exit;
                    }
                    $steps = $stmt->get_result();
                    while ($step = $steps->fetch_assoc()):
                ?>
                    <li class="step-item">
                        <ul>
                        <?php
                        $lines = explode("\n", $step['content']);
                        foreach ($lines as $line):
                            if (trim($line) !== ""):
                        ?>
                            <li><?= htmlspecialchars(trim($line)) ?></li>
                        <?php
                            endif;
                        endforeach;
                        ?>
                        </ul>
                        <?php
                            $stmt_img = $conn->prepare("SELECT image_path, caption FROM recipe_step_images WHERE step_id = ? AND hide = 0 ORDER BY order_index ASC");
                            if (!$stmt_img) {
                                echo "Lỗi chuẩn bị truy vấn step images: " . $conn->error;
                                exit;
                            }
                            $stmt_img->bind_param("i", $step['id']);
                            if (!$stmt_img->execute()) {
                                echo "Lỗi thực thi truy vấn step images: " . $stmt_img->error;
                                exit;
                            }
                            $imgs = $stmt_img->get_result();
                            while ($img = $imgs->fetch_assoc()):
                        ?>
                            <div class="step-image">
                                <img src="<?= htmlspecialchars($img['image_path']) ?>" alt="Ảnh minh họa">
                                <?php if (!empty($img['caption'])): ?>
                                    <p class="img-caption"><em><?= htmlspecialchars($img['caption']) ?></em></p>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; $stmt_img->close(); ?>
                    </li>
                <?php endwhile; $stmt->close(); ?>
                </ul>

            <?php else: ?>
                <?php
                    $stmt = $conn->prepare("SELECT id, content FROM recipe_section_contents WHERE section_id = ? AND hide = 0 ORDER BY order_index ASC");
                    if (!$stmt) {
                        echo "Lỗi chuẩn bị truy vấn section contents: " . $conn->error;
                        exit;
                    }
                    $stmt->bind_param("i", $sec['section_id']);
                    if (!$stmt->execute()) {
                        echo "Lỗi thực thi truy vấn section contents: " . $stmt->error;
                        exit;
                    }
                    $contents = $stmt->get_result();
                    while ($ct = $contents->fetch_assoc()):
                        $stmt_img = $conn->prepare("SELECT image_path, caption FROM recipe_step_images WHERE section_content_id = ? AND hide = 0 ORDER BY order_index ASC");
                        if (!$stmt_img) {
                            echo "Lỗi chuẩn bị truy vấn section images: " . $conn->error;
                            exit;
                        }
                        $stmt_img->bind_param("i", $ct['id']);
                        if (!$stmt_img->execute()) {
                            echo "Lỗi thực thi truy vấn section images: " . $stmt_img->error;
                            exit;
                        }
                        $imgs = $stmt_img->get_result();
                ?>
                    <div class="section-content-block">
                        <?php
                            if (strtolower($sec['code'] === 'tips')) {
                                echo '<ul class="tips-list">';
                                $lines = explode("\n", $ct['content']);
                                foreach ($lines as $line) {
                                    if (trim($line) !== '') {
                                        echo '<li>' . htmlspecialchars(trim($line)) . '</li>';
                                    }
                                }
                                echo '</ul>';
                            } else {
                                echo '<p>' . nl2br(htmlspecialchars($ct['content'])) . '</p>';
                            }
                        ?>

                        <?php while ($img = $imgs->fetch_assoc()): ?>
                            <div class="section-image">
                                <img src="<?= htmlspecialchars($img['image_path']) ?>" alt="Ảnh minh họa">
                                <?php if (!empty($img['caption'])): ?>
                                    <p class="img-caption"><em><?= htmlspecialchars($img['caption']) ?></em></p>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; $stmt_img->close(); ?>
                    </div>
                <?php endwhile; $stmt->close(); ?>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>

<!-- Đánh giá -->
<section id="comment-section" class="container mt-5">
    <h2 class="text-center mb-4">Đánh giá & Bình luận</h2>

    <!-- Form gửi bình luận + sao -->
    <?php if (isset($_SESSION['user_id'])): ?> <!-- Changed -->
    <div class="mb-4 p-3 border rounded">
    <div class="mb-2">
        <input type="hidden" id="recipe_id" value="<?= $recipe_id ?>">
    </div>
    <div class="mb-2">
        <textarea id="comment-text" class="form-control" rows="3" placeholder="Viết bình luận..." required></textarea>
    </div>
    <div class="mb-2">
        <div class="star-rating">
        <?php for($i=5;$i>=1;$i--): ?>
            <input type="radio" name="rating" id="star<?= $i ?>" value="<?= $i ?>" required>
            <label for="star<?= $i ?>">★</label>
        <?php endfor; ?>
        </div>
    </div>
    <button id="submit-comment" class="btn btn-primary">Gửi bình luận</button>
    <div id="comment-error" class="text-danger mt-2"></div>
    </div>
    <?php else: ?>
      <p class="text-muted">Bạn cần <a href="login.php">đăng nhập</a> để bình luận.</p>  <!-- Changed -->
    <?php endif; ?>

    <!-- Danh sách bình luận -->
    <div id="comments-list"></div>
    <div class="text-center mt-3">
        <button id="load-more" class="btn btn-link" style="display: none;">Xem thêm</button>
        <button id="hide-comments" class="btn btn-link" style="display: none;">Ẩn bớt</button>
    </div>
</section>
</body>

<?php include "footer.php"; ?>
</html>