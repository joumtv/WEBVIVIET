<?php
require_once 'connect.php';

// Xử lý các hành động POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Thêm công thức mới
    if (isset($_POST['add'])) {
        $title = $_POST['title'];
        $banner_image = $_POST['banner_image'];
        $description = $_POST['description'];

        $sql = "INSERT INTO recipes (title, banner_image, description, hide, date_created, views) 
                VALUES (?, ?, ?, 0, CURRENT_TIMESTAMP, 0)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $title, $banner_image, $description);
        if ($stmt->execute()) {
            $recipe_id = $conn->insert_id;
            // Thêm các section mặc định (ingredients, steps)
            $section_types = ['ingredients' => 1, 'steps' => 2]; // Giả sử section_types có id 1: ingredients, 2: steps
            foreach ($section_types as $code => $type_id) {
                $sql = "INSERT INTO recipe_sections (recipe_id, section_type_id, title_override, heading_level, hide, order_index) 
                        VALUES (?, ?, ?, ?, 0, ?)";
                $stmt = $conn->prepare($sql);
                $title_override = null;
                $heading_level = 2;
                $order_index = array_search($code, array_keys($section_types));
                $stmt->bind_param("iisii", $recipe_id, $type_id, $title_override, $heading_level, $order_index);
                $stmt->execute();
            }
        } else {
            echo "Lỗi khi thêm công thức: " . $stmt->error;
        }
        $stmt->close();
    }

    // Sửa công thức
    if (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $banner_image = $_POST['banner_image'];
        $description = $_POST['description'];

        $sql = "UPDATE recipes SET title = ?, banner_image = ?, description = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $title, $banner_image, $description, $id);
        if (!$stmt->execute()) {
            echo "Lỗi khi cập nhật công thức: " . $stmt->error;
        }
        $stmt->close();

        // Xử lý các section
        $section_ids = $_POST['section_ids'] ?? [];
        $section_type_ids = $_POST['section_type_ids'] ?? [];
        $section_titles = $_POST['section_titles'] ?? [];
        $heading_levels = $_POST['heading_levels'] ?? [];
        $ingredients = $_POST['ingredients'] ?? [];
        $steps = $_POST['steps'] ?? [];
        $step_images = $_POST['step_images'] ?? [];

        // Cập nhật hoặc thêm section
        foreach ($section_ids as $index => $section_id) {
            $section_type_id = $section_type_ids[$index];
            $title_override = !empty($section_titles[$index]) ? $section_titles[$index] : null;
            $heading_level = $heading_levels[$index] ?: 2;

            if ($section_id == 0) {
                // Thêm section mới
                $sql = "INSERT INTO recipe_sections (recipe_id, section_type_id, title_override, heading_level, hide, order_index) 
                        VALUES (?, ?, ?, ?, 0, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("iisii", $id, $section_type_id, $title_override, $heading_level, $index);
                $stmt->execute();
                $section_id = $conn->insert_id;
            } else {
                // Cập nhật section
                $sql = "UPDATE recipe_sections SET section_type_id = ?, title_override = ?, heading_level = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("isii", $section_type_id, $title_override, $heading_level, $section_id);
                $stmt->execute();
            }

            // Xử lý nội dung section (ingredients, steps, v.v.)
            if ($section_type_id == 1) { // Ingredients
                $sql = "DELETE FROM recipe_ingredients WHERE section_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $section_id);
                $stmt->execute();

                if (isset($ingredients[$index])) {
                    foreach ($ingredients[$index] as $order => $ingredient) {
                        if (!empty($ingredient)) {
                            $sql = "INSERT INTO recipe_ingredients (section_id, name, hide, order_index) VALUES (?, ?, 0, ?)";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("isi", $section_id, $ingredient, $order);
                            $stmt->execute();
                        }
                    }
                }
            } elseif ($section_type_id == 2) { // Steps
                $sql = "DELETE FROM recipe_steps WHERE section_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $section_id);
                $stmt->execute();

                if (isset($steps[$index])) {
                    foreach ($steps[$index] as $step_number => $step_content) {
                        if (!empty($step_content)) {
                            $sql = "INSERT INTO recipe_steps (section_id, step_number, content, hide) VALUES (?, ?, ?, 0)";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("iis", $section_id, $step_number, $step_content);
                            $stmt->execute();
                            $step_id = $conn->insert_id;

                            // Thêm ảnh cho bước
                            if (isset($step_images[$index][$step_number]) && !empty($step_images[$index][$step_number])) {
                                $sql = "INSERT INTO recipe_step_images (step_id, image_path, caption, hide, order_index) VALUES (?, ?, ?, 0, 0)";
                                $stmt = $conn->prepare($sql);
                                $image_path = $step_images[$index][$step_number];
                                $caption = null;
                                $stmt->bind_param("iss", $step_id, $image_path, $caption);
                                $stmt->execute();
                            }
                        }
                    }
                }
            }
        }
    }

    // Xóa (soft delete)
    if (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $sql = "UPDATE recipes SET hide = 1 WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $sql = "UPDATE recipe_sections SET hide = 1 WHERE recipe_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
        }
    }

    // Khôi phục
    if (isset($_POST['restore'])) {
        $id = $_POST['id'];
        $sql = "UPDATE recipes SET hide = 0 WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $sql = "UPDATE recipe_sections SET hide = 0 WHERE recipe_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
        }
    }

    header('Location: manage_recipe_details.php');
    exit;
}

// Lấy danh sách công thức
$sql = "SELECT r.id, r.title, r.banner_image, r.description, r.date_created, r.views, r.hide 
        FROM recipes r 
        ORDER BY r.date_created DESC";
$result = $conn->query($sql);

if ($result === false) {
    die("Lỗi truy vấn: " . $conn->error);
}

$recipes = $result->fetch_all(MYSQLI_ASSOC);

// Lấy danh sách section types
$sql = "SELECT id, code, default_title, heading_level FROM section_types";
$section_types = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý công thức chi tiết</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .action-buttons a, .action-buttons form { display: inline; margin-right: 10px; }
        .btn-add { background-color: #4CAF50; color: white; padding: 10px; text-decoration: none; border-radius: 5px; }
        .btn-delete { background-color: #f44336; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; }
        .form-container { margin-top: 20px; display: none; }
        .form-container.active { display: block; }
        .section-form { margin-top: 10px; border: 1px solid #ccc; padding: 10px; margin-bottom: 10px; }
        .ingredient-item, .step-item { margin-bottom: 5px; }
    </style>
    <script>
        function showForm(type) {
            document.querySelectorAll('.form-container').forEach(form => form.classList.remove('active'));
            document.getElementById(type + '-form').classList.add('active');
        }

        function showEditForm(id) {
            fetch(`get_recipe_detail.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit-id').value = data.id;
                    document.getElementById('edit-title').value = data.title;
                    document.getElementById('edit-banner_image').value = data.banner_image;
                    document.getElementById('edit-description').value = data.description;
                    showForm('edit');
                    loadSections(id);
                })
                .catch(error => console.error('Error:', error));
        }

        function loadSections(recipeId) {
            fetch(`get_recipe_sections.php?recipe_id=${recipeId}`)
                .then(response => response.json())
                .then(sections => {
                    const container = document.getElementById('edit-sections');
                    container.innerHTML = '';
                    sections.forEach((sec, index) => {
                        const div = document.createElement('div');
                        div.className = 'section-form';
                        let content = `
                            <h4>${sec.title || sec.default_title}</h4>
                            <input type="hidden" name="section_ids[]" value="${sec.section_id}">
                            <select name="section_type_ids[]" class="form-control mb-2" onchange="updateSectionContent(this, ${index})">
                                <?php foreach ($section_types as $type): ?>
                                    <option value="<?= $type['id'] ?>" ${sec.section_type_id == <?= $type['id'] ?> ? 'selected' : ''}>
                                        <?= htmlspecialchars($type['code']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="text" name="section_titles[]" class="form-control mb-2" value="${sec.title_override || ''}" placeholder="Tiêu đề tùy chỉnh">
                            <input type="number" name="heading_levels[]" class="form-control mb-2" value="${sec.heading_level}" min="1" max="6" placeholder="Cấp heading">
                        `;

                        // Lấy nội dung chi tiết của section
                        fetch(`get_section_content.php?section_id=${sec.section_id}`)
                            .then(res => res.json())
                            .then(data => {
                                if (sec.section_type_id == 1) { // Ingredients
                                    let ingredientsHtml = '<div class="ingredients-section">';
                                    if (data.length === 0) {
                                        ingredientsHtml += `
                                            <div class="ingredient-item">
                                                <input type="text" name="ingredients[${index}][0]" class="form-control mb-1" placeholder="Nguyên liệu">
                                                <button type="button" onclick="removeItem(this)">Xóa</button>
                                            </div>
                                        `;
                                    } else {
                                        data.forEach((item, i) => {
                                            ingredientsHtml += `
                                                <div class="ingredient-item">
                                                    <input type="text" name="ingredients[${index}][${i}]" class="form-control mb-1" value="${item.name}" placeholder="Nguyên liệu">
                                                    <button type="button" onclick="removeItem(this)">Xóa</button>
                                                </div>
                                            `;
                                        });
                                    }
                                    ingredientsHtml += `<button type="button" onclick="addIngredient(this, ${index})">Thêm nguyên liệu</button></div>`;
                                    div.innerHTML += ingredientsHtml;
                                } else if (sec.section_type_id == 2) { // Steps
                                    let stepsHtml = '<div class="steps-section">';
                                    if (data.length === 0) {
                                        stepsHtml += `
                                            <div class="step-item">
                                                <textarea name="steps[${index}][0]" class="form-control mb-1" placeholder="Bước"></textarea>
                                                <input type="text" name="step_images[${index}][0]" class="form-control mb-1" placeholder="Đường dẫn ảnh">
                                                <button type="button" onclick="removeItem(this)">Xóa</button>
                                            </div>
                                        `;
                                    } else {
                                        data.forEach((step, i) => {
                                            stepsHtml += `
                                                <div class="step-item">
                                                    <textarea name="steps[${index}][${i}]" class="form-control mb-1" placeholder="Bước">${step.content}</textarea>
                                                    <input type="text" name="step_images[${index}][${i}]" class="form-control mb-1" value="${step.image || ''}" placeholder="Đường dẫn ảnh">
                                                    <button type="button" onclick="removeItem(this)">Xóa</button>
                                                </div>
                                            `;
                                        });
                                    }
                                    stepsHtml += `<button type="button" onclick="addStep(this, ${index})">Thêm bước</button></div>`;
                                    div.innerHTML += stepsHtml;
                                }
                            })
                            .catch(error => console.error('Error loading section content:', error));

                        content += `<button type="button" onclick="removeSection(this)">Xóa section</button>`;
                        div.innerHTML = content;
                        container.appendChild(div);
                    });
                    document.getElementById('add-section-btn').style.display = 'block';
                })
                .catch(error => console.error('Error loading sections:', error));
        }

        function updateSectionContent(select, index) {
            const typeId = select.value;
            const sectionDiv = select.closest('.section-form');
            let contentHtml = '';
            if (typeId == 1) { // Ingredients
                contentHtml = `
                    <div class="ingredients-section">
                        <div class="ingredient-item">
                            <input type="text" name="ingredients[${index}][0]" class="form-control mb-1" placeholder="Nguyên liệu">
                            <button type="button" onclick="removeItem(this)">Xóa</button>
                        </div>
                        <button type="button" onclick="addIngredient(this, ${index})">Thêm nguyên liệu</button>
                    </div>
                `;
            } else if (typeId == 2) { // Steps
                contentHtml = `
                    <div class="steps-section">
                        <div class="step-item">
                            <textarea name="steps[${index}][0]" class="form-control mb-1" placeholder="Bước"></textarea>
                            <input type="text" name="step_images[${index}][0]" class="form-control mb-1" placeholder="Đường dẫn ảnh">
                            <button type="button" onclick="removeItem(this)">Xóa</button>
                        </div>
                        <button type="button" onclick="addStep(this, ${index})">Thêm bước</button>
                    </div>
                `;
            }
            sectionDiv.querySelector('.ingredients-section, .steps-section')?.remove();
            sectionDiv.insertBefore(new DOMParser().parseFromString(contentHtml, 'text/html').body.firstChild, sectionDiv.lastElementChild);
        }

        function addIngredient(btn, index) {
            const section = btn.closest('.ingredients-section');
            const count = section.querySelectorAll('.ingredient-item').length;
            const div = document.createElement('div');
            div.className = 'ingredient-item';
            div.innerHTML = `
                <input type="text" name="ingredients[${index}][${count}]" class="form-control mb-1" placeholder="Nguyên liệu">
                <button type="button" onclick="removeItem(this)">Xóa</button>
            `;
            section.insertBefore(div, btn);
        }

        function addStep(btn, index) {
            const section = btn.closest('.steps-section');
            const count = section.querySelectorAll('.step-item').length;
            const div = document.createElement('div');
            div.className = 'step-item';
            div.innerHTML = `
                <textarea name="steps[${index}][${count}]" class="form-control mb-1" placeholder="Bước"></textarea>
                <input type="text" name="step_images[${index}][${count}]" class="form-control mb-1" placeholder="Đường dẫn ảnh">
                <button type="button" onclick="removeItem(this)">Xóa</button>
            `;
            section.insertBefore(div, btn);
        }

        function addSection() {
            const container = document.getElementById('edit-sections');
            const count = container.querySelectorAll('.section-form').length;
            const div = document.createElement('div');
            div.className = 'section-form';
            div.innerHTML = `
                <h4>Mới section</h4>
                <input type="hidden" name="section_ids[]" value="0">
                <select name="section_type_ids[]" class="form-control mb-2" onchange="updateSectionContent(this, ${count})">
                    <?php foreach ($section_types as $type): ?>
                        <option value="<?= $type['id'] ?>"><?= htmlspecialchars($type['code']) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="section_titles[]" class="form-control mb-2" placeholder="Tiêu đề tùy chỉnh">
                <input type="number" name="heading_levels[]" class="form-control mb-2" min="1" max="6" placeholder="Cấp heading">
                <div class="ingredients-section">
                    <div class="ingredient-item">
                        <input type="text" name="ingredients[${count}][0]" class="form-control mb-1" placeholder="Nguyên liệu">
                        <button type="button" onclick="removeItem(this)">Xóa</button>
                    </div>
                    <button type="button" onclick="addIngredient(this, ${count})">Thêm nguyên liệu</button>
                </div>
                <button type="button" onclick="removeSection(this)">Xóa section</button>
            `;
            container.appendChild(div);
        }

        function removeSection(btn) {
            btn.parentElement.remove();
        }

        function removeItem(btn) {
            btn.parentElement.remove();
        }
    </script>
</head>
<body>
    <h1>Quản lý công thức chi tiết</h1>
    <a href="javascript:void(0)" onclick="showForm('add')" class="btn-add">Thêm công thức mới</a>

    <!-- Form thêm công thức -->
    <div id="add-form" class="form-container">
        <h2>Thêm công thức</h2>
        <form method="POST">
            <input type="hidden" name="add" value="1">
            <div class="mb-3">
                <label class="form-label">Tiêu đề:</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Hình ảnh banner:</label>
                <input type="text" name="banner_image" class="form-control" placeholder="Đường dẫn hình ảnh" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mô tả:</label>
                <textarea name="description" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Thêm</button>
        </form>
    </div>

    <!-- Bảng danh sách công thức -->
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu đề</th>
                <th>Hình ảnh banner</th>
                <th>Mô tả</th>
                <th>Ngày tạo</th>
                <th>Lượt xem</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recipes as $recipe): ?>
                <tr>
                    <td><?= $recipe['id'] ?></td>
                    <td><?= htmlspecialchars($recipe['title']) ?></td>
                    <td><?= htmlspecialchars($recipe['banner_image']) ?></td>
                    <td><?= htmlspecialchars($recipe['description']) ?></td>
                    <td><?= $recipe['date_created'] ?></td>
                    <td><?= $recipe['views'] ?></td>
                    <td><?= $recipe['hide'] == 1 ? 'Đã ẩn' : 'Hiển thị' ?></td>
                    <td class="action-buttons">
                        <?php if ($recipe['hide'] == 0): ?>
                            <a href="javascript:void(0)" onclick="showEditForm(<?= $recipe['id'] ?>)" class="btn btn-warning btn-sm">Sửa</a>
                            <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Bạn có chắc muốn xóa?');">
                                <input type="hidden" name="delete" value="1">
                                <input type="hidden" name="id" value="<?= $recipe['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                            </form>
                        <?php else: ?>
                            <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Bạn có chắc muốn khôi phục?');">
                                <input type="hidden" name="restore" value="1">
                                <input type="hidden" name="id" value="<?= $recipe['id'] ?>">
                                <button type="submit" class="btn btn-success btn-sm">Khôi phục</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Form sửa công thức -->
    <div id="edit-form" class="form-container">
        <h2>Sửa công thức</h2>
        <form method="POST">
            <input type="hidden" name="edit" value="1">
            <input type="hidden" name="id" id="edit-id">
            <div class="mb-3">
                <label class="form-label">Tiêu đề:</label>
                <input type="text" name="title" id="edit-title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Hình ảnh banner:</label>
                <input type="text" name="banner_image" id="edit-banner_image" class="form-control" placeholder="Đường dẫn hình ảnh" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mô tả:</label>
                <textarea name="description" id="edit-description" class="form-control" required></textarea>
            </div>
            <div id="edit-sections"></div>
            <button type="button" id="add-section-btn" onclick="addSection()" style="display: none;" class="btn btn-secondary mb-3">Thêm section</button>
            <button type="submit" class="btn btn-primary">Cập nhật</button>
        </form>
    </div>
</body>
</html>