<?php
require_once 'connect.php';

if (isset($_GET['section_id']) && is_numeric($_GET['section_id'])) {
    $section_id = intval($_GET['section_id']);
    
    $stmt = $conn->prepare("SELECT section_type_id FROM recipe_sections WHERE id = ?");
    $stmt->bind_param("i", $section_id);
    $stmt->execute();
    $section_type_id = $stmt->get_result()->fetch_assoc()['section_type_id'];
    $stmt->close();

    $data = [];
    if ($section_type_id == 1) { // Ingredients
        $stmt = $conn->prepare("SELECT name, order_index FROM recipe_ingredients WHERE section_id = ? AND hide = 0 ORDER BY order_index ASC");
        $stmt->bind_param("i", $section_id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } elseif ($section_type_id == 2) { // Steps
        $stmt = $conn->prepare("SELECT id, step_number, content FROM recipe_steps WHERE section_id = ? AND hide = 0 ORDER BY step_number ASC");
        $stmt->bind_param("i", $section_id);
        $stmt->execute();
        $steps = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($steps as &$step) {
            $stmt_img = $conn->prepare("SELECT image_path FROM recipe_step_images WHERE step_id = ? AND hide = 0 ORDER BY order_index ASC LIMIT 1");
            $stmt_img->bind_param("i", $step['id']);
            $stmt_img->execute();
            $img = $stmt_img->get_result()->fetch_assoc();
            $step['image'] = $img['image_path'] ?? '';
            $stmt_img->close();
        }
        $data = $steps;
    } elseif ($section_type_id == 3) { // Notes
        $stmt = $conn->prepare("SELECT content FROM recipe_section_contents WHERE section_id = ? AND hide = 0 ORDER BY order_index ASC");
        $stmt->bind_param("i", $section_id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    echo json_encode($data);
}
$conn->close();
?>