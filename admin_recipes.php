<?php
// admin_recipes.php

session_start();

// Kiểm tra quyền admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Khởi tạo CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Kết nối database
$conn = new mysqli("localhost", "root", "", "webviviet");
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý bài viết</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .recipe-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }
        .modal-content {
            border-radius: 10px;
        }
        .modal-header {
            background-color: #8b0b0b;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h2 class="mb-4">Quản lý bài viết</h2>

        <!-- Nút thêm bài viết -->
        <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addRecipeModal">
            <i class="fas fa-plus"></i> Thêm bài viết
        </button>

        <!-- Bảng danh sách bài viết -->
        <table class="table table-bordered" id="recipes-table">
            <thead>
                <tr>
                    <th>Tiêu đề</th>
                    <th>Hình ảnh</th>
                    <th>Khu vực</th>
                    <th>Ngày tạo</th>
                    <th>Trạng thái</th>
                    <th>Có chi tiết</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <!-- Dữ liệu sẽ được thêm bằng AJAX -->
            </tbody>
        </table>

        <!-- Phân trang -->
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center" id="pagination">
                <!-- Các nút phân trang sẽ được thêm bằng JavaScript -->
            </ul>
        </nav>
    </div>

    <!-- Modal thêm bài viết -->
    <div class="modal fade" id="addRecipeModal" tabindex="-1" aria-labelledby="addRecipeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addRecipeModalLabel">Thêm bài viết mới</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="add-recipe-form">
                        <div class="mb-3">
                            <label for="title" class="form-label">Tiêu đề</label>
                            <input type="text" class="form-control" id="title" name="ten_mon" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Mô tả ngắn</label>
                            <textarea class="form-control" id="description" name="mo_ta" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Hình ảnh</label>
                            <input type="file" class="form-control" id="image" name="hinh_anh" accept="image/*" required>
                        </div>
                        <div class="mb-3">
                            <label for="region" class="form-label">Khu vực</label>
                            <select class="form-select" id="region" name="khu_vuc" required>
                                <option value="Bac">Miền Bắc</option>
                                <option value="Trung">Miền Trung</option>
                                <option value="Nam">Miền Nam</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="order_index" class="form-label">Thứ tự hiển thị</label>
                            <input type="number" class="form-control" id="order_index" name="order_index" value="0" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="add-details" name="add_details">
                            <label class="form-check-label" for="add-details">Thêm chi tiết công thức</label>
                        </div>
                        <div id="details-section" style="display: none;">
                            <h5>Nguyên liệu</h5>
                            <div id="ingredients-container">
                                <div class="ingredient-row mb-2">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" name="ingredients[]" placeholder="Tên nguyên liệu" required>
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" name="quantities[]" placeholder="Số lượng" required>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-danger remove-ingredient"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary mb-3" id="add-ingredient">Thêm nguyên liệu</button>

                            <h5>Các bước thực hiện</h5>
                            <div id="steps-container">
                                <div class="step-row mb-2">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <textarea class="form-control" name="steps[]" placeholder="Mô tả bước" rows="2" required></textarea>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-danger remove-step"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary mb-3" id="add-step">Thêm bước</button>
                        </div>
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <button type="submit" class="btn btn-success w-100">Thêm bài viết</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal sửa bài viết -->
    <div class="modal fade" id="editRecipeModal" tabindex="-1" aria-labelledby="editRecipeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editRecipeModalLabel">Sửa bài viết</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="edit-recipe-form">
                        <input type="hidden" id="edit-id" name="id">
                        <div class="mb-3">
                            <label for="edit-title" class="form-label">Tiêu đề</label>
                            <input type="text" class="form-control" id="edit-title" name="ten_mon" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit-description" class="form-label">Mô tả ngắn</label>
                            <textarea class="form-control" id="edit-description" name="mo_ta" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="edit-image" class="form-label">Hình ảnh</label>
                            <input type="file" class="form-control" id="edit-image" name="hinh_anh" accept="image/*">
                            <img id="current-image" class="recipe-image mt-2" src="" alt="Hình ảnh hiện tại">
                        </div>
                        <div class="mb-3">
                            <label for="edit-region" class="form-label">Khu vực</label>
                            <select class="form-select" id="edit-region" name="khu_vuc" required>
                                <option value="Bac">Miền Bắc</option>
                                <option value="Trung">Miền Trung</option>
                                <option value="Nam">Miền Nam</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit-order_index" class="form-label">Thứ tự hiển thị</label>
                            <input type="number" class="form-control" id="edit-order_index" name="order_index" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="edit-add-details" name="add_details">
                            <label class="form-check-label" for="edit-add-details">Sửa/Thêm chi tiết công thức</label>
                        </div>
                        <div id="edit-details-section" style="display: none;">
                            <h5>Nguyên liệu</h5>
                            <div id="edit-ingredients-container">
                                <!-- Sẽ được điền bằng JavaScript -->
                            </div>
                            <button type="button" class="btn btn-primary mb-3" id="edit-add-ingredient">Thêm nguyên liệu</button>

                            <h5>Các bước thực hiện</h5>
                            <div id="edit-steps-container">
                                <!-- Sẽ được điền bằng JavaScript -->
                            </div>
                            <button type="button" class="btn btn-primary mb-3" id="edit-add-step">Thêm bước</button>
                        </div>
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <button type="submit" class="btn btn-success w-100">Cập nhật bài viết</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentPage = 1;
        const limit = 5; // Số bài viết mỗi trang

        // Hàm lấy danh sách bài viết
        function fetchRecipes(page = 1) {
            const offset = (page - 1) * limit;
            const url = `./get_recipes.php?limit=${limit}&offset=${offset}`;
            console.log('Fetching recipes from:', url);

            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    const tbody = document.querySelector('#recipes-table tbody');
                    tbody.innerHTML = '';
                    if (!data || data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="7">Không có bài viết nào.</td></tr>';
                        updatePagination(0);
                        return;
                    }

                    data.forEach(recipe => {
                        const tr = document.createElement('tr');
                        tr.dataset.id = recipe.id;
                        tr.innerHTML = `
                            <td>${recipe.ten_mon}</td>
                            <td><img src="${recipe.hinh_anh}" class="recipe-image" alt="${recipe.ten_mon}"></td>
                            <td>${recipe.khu_vuc === 'Bac' ? 'Miền Bắc' : recipe.khu_vuc === 'Trung' ? 'Miền Trung' : 'Miền Nam'}</td>
                            <td>${recipe.ngaytao}</td>
                            <td>${recipe.hide == 1 ? 'Ẩn' : 'Hiển thị'}</td>
                            <td>${recipe.recipe_id ? 'Có' : 'Không'}</td>
                            <td>
                                <button class="btn btn-warning btn-sm edit-btn"><i class="fas fa-edit"></i> Sửa</button>
                                <button class="btn btn-danger btn-sm delete-btn"><i class="fas fa-trash"></i> Xóa</button>
                                <button class="btn btn-${recipe.hide == 1 ? 'success' : 'secondary'} btn-sm toggle-btn">
                                    <i class="fas fa-${recipe.hide == 1 ? 'eye' : 'eye-slash'}"></i> ${recipe.hide == 1 ? 'Hiện' : 'Ẩn'}
                                </button>
                            </td>
                        `;
                        tbody.appendChild(tr);
                    });

                    // Cập nhật phân trang
                    fetchTotalRecipes().then(total => {
                        updatePagination(total, page);
                    });

                    // Gắn sự kiện cho các nút
                    attachEventListeners();
                })
                .catch(error => {
                    console.error('Error:', error);
                    const tbody = document.querySelector('#recipes-table tbody');
                    tbody.innerHTML = '<tr><td colspan="7">Lỗi khi lấy danh sách bài viết: ' + error.message + '</td></tr>';
                    updatePagination(0);
                });
        }

        // Hàm lấy tổng số bài viết
        function fetchTotalRecipes() {
            return fetch('./get_total_recipes.php')
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => data.total)
                .catch(error => {
                    console.error('Error fetching total recipes:', error);
                    return 0;
                });
        }

        // Hàm cập nhật phân trang
        function updatePagination(totalRecipes, currentPage) {
            const totalPages = Math.ceil(totalRecipes / limit);
            const pagination = document.querySelector('#pagination');
            pagination.innerHTML = '';

            // Nút Previous
            const prevLi = document.createElement('li');
            prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
            prevLi.innerHTML = `<a class="page-link" href="#" data-page="${currentPage - 1}">Previous</a>`;
            pagination.appendChild(prevLi);

            // Các nút số trang
            for (let i = 1; i <= totalPages; i++) {
                const li = document.createElement('li');
                li.className = `page-item ${i === currentPage ? 'active' : ''}`;
                li.innerHTML = `<a class="page-link" href="#" data-page="${i}">${i}</a>`;
                pagination.appendChild(li);
            }

            // Nút Next
            const nextLi = document.createElement('li');
            nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
            nextLi.innerHTML = `<a class="page-link" href="#" data-page="${currentPage + 1}">Next</a>`;
            pagination.appendChild(nextLi);

            // Gắn sự kiện cho các nút phân trang
            document.querySelectorAll('.page-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const page = parseInt(this.dataset.page);
                    if (page && page !== currentPage) {
                        currentPage = page;
                        fetchRecipes(page);
                    }
                });
            });
        }

        // Gắn sự kiện cho các nút
        function attachEventListeners() {
            // Xóa bài viết
            document.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (!confirm('Bạn có chắc muốn xóa bài viết này?')) return;

                    const id = this.closest('tr').dataset.id;
                    console.log(`Sending delete request - id: ${id}`);

                    const formData = new FormData();
                    formData.append('id', id);
                    formData.append('action', 'delete');
                    formData.append('csrf_token', '<?php echo $_SESSION['csrf_token']; ?>');

                    fetch('./handle_recipe.php', {
                        method: 'POST',
                        body: formData
                    })
                        .then(response => {
                            console.log('Response status:', response.status);
                            if (!response.ok) {
                                throw new Error(`HTTP error! Status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            console.log('Response data:', data);
                            if (data.success) {
                                alert('Xóa bài viết thành công!');
                                fetchRecipes(currentPage);
                            } else {
                                alert('Lỗi: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Lỗi khi xóa bài viết: ' + error.message);
                        });
                });
            });

            // Ẩn/Hiện bài viết
            document.querySelectorAll('.toggle-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.closest('tr').dataset.id;
                    const action = this.textContent.includes('Ẩn') ? 'hide' : 'show';
                    const confirmMessage = action === 'hide' ? 'Bạn có chắc muốn ẩn bài viết này?' : 'Bạn có chắc muốn hiện bài viết này?';

                    if (!confirm(confirmMessage)) return;

                    console.log(`Sending toggle request - id: ${id}, action: ${action}`);

                    const formData = new FormData();
                    formData.append('id', id);
                    formData.append('action', action);
                    formData.append('csrf_token', '<?php echo $_SESSION['csrf_token']; ?>');

                    fetch('./handle_recipe.php', {
                        method: 'POST',
                        body: formData
                    })
                        .then(response => {
                            console.log('Response status:', response.status);
                            if (!response.ok) {
                                throw new Error(`HTTP error! Status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            console.log('Response data:', data);
                            if (data.success) {
                                alert(data.message);
                                fetchRecipes(currentPage);
                            } else {
                                alert('Lỗi: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Lỗi: ' + error.message);
                        });
                });
            });

            // Sửa bài viết
            document.querySelectorAll('.edit-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.closest('tr').dataset.id;
                    fetch(`./get_recipe_details.php?id=${id}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                const recipe = data.recipe;
                                document.getElementById('edit-id').value = recipe.id;
                                document.getElementById('edit-title').value = recipe.ten_mon;
                                document.getElementById('edit-description').value = recipe.mo_ta;
                                document.getElementById('current-image').src = recipe.hinh_anh;
                                document.getElementById('edit-region').value = recipe.khu_vuc;
                                document.getElementById('edit-order_index').value = recipe.order_index;

                                const editDetailsSection = document.getElementById('edit-details-section');
                                const editAddDetailsCheckbox = document.getElementById('edit-add-details');
                                editDetailsSection.style.display = 'none';
                                editAddDetailsCheckbox.checked = false;

                                if (recipe.recipe_id) {
                                    // Điền nguyên liệu
                                    const ingredientsContainer = document.getElementById('edit-ingredients-container');
                                    ingredientsContainer.innerHTML = '';
                                    recipe.ingredients.forEach(ingredient => {
                                        const div = document.createElement('div');
                                        div.className = 'ingredient-row mb-2';
                                        div.innerHTML = `
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <input type="text" class="form-control" name="ingredients[]" value="${ingredient.name}" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control" name="quantities[]" value="${ingredient.quantity}" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-danger remove-ingredient"><i class="fas fa-trash"></i></button>
                                                </div>
                                            </div>
                                        `;
                                        ingredientsContainer.appendChild(div);
                                    });

                                    // Điền các bước
                                    const stepsContainer = document.getElementById('edit-steps-container');
                                    stepsContainer.innerHTML = '';
                                    recipe.steps.forEach(step => {
                                        const div = document.createElement('div');
                                        div.className = 'step-row mb-2';
                                        div.innerHTML = `
                                            <div class="row">
                                                <div class="col-md-10">
                                                    <textarea class="form-control" name="steps[]" rows="2" required>${step.description}</textarea>
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-danger remove-step"><i class="fas fa-trash"></i></button>
                                                </div>
                                            </div>
                                        `;
                                        stepsContainer.appendChild(div);
                                    });

                                    editAddDetailsCheckbox.checked = true;
                                    editDetailsSection.style.display = 'block';
                                } else {
                                    // Thêm một nguyên liệu và bước mặc định
                                    const ingredientsContainer = document.getElementById('edit-ingredients-container');
                                    ingredientsContainer.innerHTML = `
                                        <div class="ingredient-row mb-2">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <input type="text" class="form-control" name="ingredients[]" placeholder="Tên nguyên liệu" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control" name="quantities[]" placeholder="Số lượng" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-danger remove-ingredient"><i class="fas fa-trash"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    `;

                                    const stepsContainer = document.getElementById('edit-steps-container');
                                    stepsContainer.innerHTML = `
                                        <div class="step-row mb-2">
                                            <div class="row">
                                                <div class="col-md-10">
                                                    <textarea class="form-control" name="steps[]" placeholder="Mô tả bước" rows="2" required></textarea>
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-danger remove-step"><i class="fas fa-trash"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    `;
                                }

                                // Gắn lại sự kiện cho nút xóa
                                attachRemoveEventListeners();

                                // Hiển thị modal
                                const modal = new bootstrap.Modal(document.getElementById('editRecipeModal'));
                                modal.show();
                            } else {
                                alert('Lỗi: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Lỗi khi lấy thông tin bài viết: ' + error.message);
                        });
                });
            });
        }

        // Hiển thị/Ẩn phần chi tiết khi checkbox được chọn
        document.getElementById('add-details').addEventListener('change', function() {
            document.getElementById('details-section').style.display = this.checked ? 'block' : 'none';
        });

        document.getElementById('edit-add-details').addEventListener('change', function() {
            document.getElementById('edit-details-section').style.display = this.checked ? 'block' : 'none';
        });

        // Thêm nguyên liệu (form thêm)
        document.getElementById('add-ingredient').addEventListener('click', function() {
            const container = document.getElementById('ingredients-container');
            const div = document.createElement('div');
            div.className = 'ingredient-row mb-2';
            div.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="ingredients[]" placeholder="Tên nguyên liệu" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="quantities[]" placeholder="Số lượng" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger remove-ingredient"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            `;
            container.appendChild(div);
            attachRemoveEventListeners();
        });

        // Thêm bước (form thêm)
        document.getElementById('add-step').addEventListener('click', function() {
            const container = document.getElementById('steps-container');
            const div = document.createElement('div');
            div.className = 'step-row mb-2';
            div.innerHTML = `
                <div class="row">
                    <div class="col-md-10">
                        <textarea class="form-control" name="steps[]" placeholder="Mô tả bước" rows="2" required></textarea>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger remove-step"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            `;
            container.appendChild(div);
            attachRemoveEventListeners();
        });

        // Thêm nguyên liệu (form sửa)
        document.getElementById('edit-add-ingredient').addEventListener('click', function() {
            const container = document.getElementById('edit-ingredients-container');
            const div = document.createElement('div');
            div.className = 'ingredient-row mb-2';
            div.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="ingredients[]" placeholder="Tên nguyên liệu" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="quantities[]" placeholder="Số lượng" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger remove-ingredient"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            `;
            container.appendChild(div);
            attachRemoveEventListeners();
        });

        // Thêm bước (form sửa)
        document.getElementById('edit-add-step').addEventListener('click', function() {
            const container = document.getElementById('edit-steps-container');
            const div = document.createElement('div');
            div.className = 'step-row mb-2';
            div.innerHTML = `
                <div class="row">
                    <div class="col-md-10">
                        <textarea class="form-control" name="steps[]" placeholder="Mô tả bước" rows="2" required></textarea>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger remove-step"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            `;
            container.appendChild(div);
            attachRemoveEventListeners();
        });

        // Gắn sự kiện xóa nguyên liệu và bước
        function attachRemoveEventListeners() {
            document.querySelectorAll('.remove-ingredient').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (document.querySelectorAll('.ingredient-row').length > 1) {
                        this.closest('.ingredient-row').remove();
                    } else {
                        alert('Phải có ít nhất một nguyên liệu!');
                    }
                });
            });

            document.querySelectorAll('.remove-step').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (document.querySelectorAll('.step-row').length > 1) {
                        this.closest('.step-row').remove();
                    } else {
                        alert('Phải có ít nhất một bước thực hiện!');
                    }
                });
            });
        }

        // Thêm bài viết
        document.getElementById('add-recipe-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('./handle_recipe.php', {
                method: 'POST',
                body: formData
            })
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    if (data.success) {
                        alert('Thêm bài viết thành công!');
                        const modal = bootstrap.Modal.getInstance(document.getElementById('addRecipeModal'));
                        modal.hide();
                        fetchRecipes(currentPage);
                    } else {
                        alert('Lỗi: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Lỗi khi thêm bài viết: ' + error.message);
                });
        });

        // Sửa bài viết
        document.getElementById('edit-recipe-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            formData.append('action', 'edit');

            fetch('./handle_recipe.php', {
                method: 'POST',
                body: formData
            })
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    if (data.success) {
                        alert('Cập nhật bài viết thành công!');
                        const modal = bootstrap.Modal.getInstance(document.getElementById('editRecipeModal'));
                        modal.hide();
                        fetchRecipes(currentPage);
                    } else {
                        alert('Lỗi: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Lỗi khi cập nhật bài viết: ' + error.message);
                });
        });

        // Gọi fetchRecipes() khi trang được tải
        document.addEventListener('DOMContentLoaded', () => fetchRecipes(currentPage));
    </script>
</body>
</html>