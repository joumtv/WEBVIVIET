<?php
require_once 'connect.php';

if (isset($_GET['recipe_id']) && is_numeric($_GET['recipe_id'])) {
    $recipe_id = intval($_GET['recipe_id']);
    $stmt = $conn->prepare("
        SELECT rs.id AS section_id, rs.title_override, rs.heading_level, st.code, st.default_title 
        FROM recipe_sections rs
        JOIN section_types st ON rs.section_type_id = st.id
        WHERE rs.recipe_id = ? AND rs.hide = 0
        ORDER BY rs.order_index ASC
    ");
    $stmt->bind_param("i", $recipe_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $sections = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode($sections);
}
$stmt->close();
$conn->close();
?>