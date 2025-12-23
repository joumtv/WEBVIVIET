<?php
// admin_comments.php
// Khởi tạo session để lưu thông báo và CSRF token
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Kết nối database
$conn = new mysqli("localhost", "root", "", "webviviet");
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy danh sách món ăn để lọc
$recipes_result = $conn->query("SELECT id, title FROM recipes");
if (!$recipes_result) {
    die("Lỗi truy vấn món ăn: " . $conn->error);
}
$recipes = $recipes_result->fetch_all(MYSQLI_ASSOC);

// Lọc bình luận theo món ăn
$filter = isset($_GET['recipe_id']) ? intval($_GET['recipe_id']) : null;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý bình luận</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">

    <!-- css bảng -->
    <style>
        /* Định nghĩa kiểu cho bảng cố định */
        .excel-table {
            table-layout: fixed; /* Đảm bảo bảng có cấu trúc cố định */
            width: 100%; /* Đặt độ rộng toàn bộ bảng */
            border-collapse: collapse; /* Loại bỏ khoảng cách giữa các ô */
        }

        .excel-table th,
        .excel-table td {
            border: 1px solid #dee2e6; /* Giữ đường viền Bootstrap */
            padding: 8px; /* Khoảng cách bên trong ô */
            vertical-align: middle; /* Căn giữa theo chiều dọc */
            text-align: left; /* Căn trái văn bản */
        }

        /* Định nghĩa độ rộng cố định cho các cột */
        .excel-table th:nth-child(1),
        .excel-table td:nth-child(1) { /* Cột Người bình luận */
            width: 15%; /* Đặt độ rộng cố định */
            min-width: 120px; /* Độ rộng tối thiểu */
        }
        .excel-table th:nth-child(2),
        .excel-table td:nth-child(2) { /* Cột Nội dung */
            width: 40%; /* Đặt độ rộng lớn hơn cho nội dung */
            min-width: 300px; /* Độ rộng tối thiểu */
            word-break: break-word; /* Ngắt từ khi cần thiết */
            overflow-wrap: break-word; /* Ngắt từ để tránh tràn */
            white-space: normal; /* Cho phép xuống dòng */
        }
        .excel-table th:nth-child(3),
        .excel-table td:nth-child(3) { /* Cột Rating */
            width: 10%; /* Đặt độ rộng cố định */
            min-width: 80px; /* Độ rộng tối thiểu */
        }
        .excel-table th:nth-child(4),
        .excel-table td:nth-child(4) { /* Cột Ngày đăng */
            width: 15%; /* Đặt độ rộng cố định */
            min-width: 120px; /* Độ rộng tối thiểu */
        }
        .excel-table th:nth-child(5),
        .excel-table td:nth-child(5) { /* Cột Hành động */
            width: 20%; /* Đặt độ rộng cố định */
            min-width: 150px; /* Độ rộng tối thiểu */
        }

        /* Đảm bảo nội dung dài không làm vỡ cấu trúc */
        .excel-table td {
            max-height: 100px; /* Giới hạn chiều cao tối đa (có thể điều chỉnh) */
            overflow-y: auto; /* Thêm thanh cuộn nếu nội dung quá dài */
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h2 class="mb-4">Quản lý bình luận</h2>

        <!-- Form thêm bình luận -->
        <h4>Thêm bình luận mới</h4>
        <form id="add-comment-form" class="mb-4">
            <div class="row g-2">
                <div class="col-md-3">
                    <select name="recipe_id" class="form-select" required>
                        <option value="">-- Chọn món ăn --</option>
                        <?php foreach ($recipes as $r): ?>
                            <option value="<?php echo $r['id']; ?>"><?php echo htmlspecialchars($r['title']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="text" name="name" class="form-control" placeholder="Tên người bình luận" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="comment" class="form-control" placeholder="Nội dung bình luận" required>
                </div>
                <div class="col-md-2">
                    <select name="rating" class="form-select" required>
                        <option value="">-- Chọn rating --</option>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <option value="<?php echo $i; ?>"><?php echo $i; ?> sao</option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-1">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <button type="submit" class="btn btn-primary w-100">Thêm</button>
                </div>
            </div>
        </form>

        <!-- Form lọc bình luận -->
        <form id="filter-form" class="mb-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-3">
                    <select name="recipe_id" class="form-select">
                        <option value="">-- Lọc theo món ăn --</option>
                        <?php foreach ($recipes as $r): ?>
                            <option value="<?php echo $r['id']; ?>" <?php echo $filter === $r['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($r['title']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-9">
                    <span class="selected-recipe">
                        <?php if ($filter): ?>
                            Đã chọn: <strong><?php echo htmlspecialchars($recipes[array_search($filter, array_column($recipes, 'id'))]['title']); ?></strong>
                        <?php endif; ?>
                    </span>
                </div>
            </div>
        </form>

        <!-- Danh sách bình luận -->
        <table class="table table-bordered excel-table" id="comments-table">
            <thead>
                <tr>
                    <th>Người bình luận</th>
                    <th>Nội dung</th>
                    <th>Rating</th>
                    <th>Ngày đăng</th>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentPage = 1;
        const limit = 6; // Hiển thị 6 bình luận mỗi trang

        // Hàm lấy danh sách bình luận và cập nhật bảng
        function fetchComments(page = 1) {
            const recipeId = document.querySelector('#filter-form select[name="recipe_id"]').value || 0;
            const offset = (page - 1) * limit;
            const url = `./get_comments.php?recipe_id=${recipeId}&limit=${limit}&offset=${offset}`;
            console.log('Fetching comments from:', url);

            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    const tbody = document.querySelector('#comments-table tbody');
                    tbody.innerHTML = ''; // Xóa dữ liệu cũ
                    console.log('Data received:', data); // Debug dữ liệu trả về

                    // Kiểm tra dữ liệu trả về
                    if (!data || !data.success) {
                        tbody.innerHTML = '<tr><td colspan="5">Lỗi: ' + (data.message || 'Không lấy được dữ liệu') + '</td></tr>';
                        updatePagination(0);
                        return;
                    }

                    // Kiểm tra xem data.comments có phải là mảng không
                    if (!Array.isArray(data.comments)) {
                        console.error('data.comments is not an array:', data.comments);
                        tbody.innerHTML = '<tr><td colspan="5">Dữ liệu không đúng định dạng hoặc không có bình luận.</td></tr>';
                        updatePagination(0);
                        return;
                    }

                    if (data.comments.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="5">Không có bình luận nào.</td></tr>';
                        updatePagination(0);
                        return;
                    }

                    // Lặp qua data.comments thay vì data
                    data.comments.forEach(row => {
                        const tr = document.createElement('tr');
                        tr.dataset.id = row.id;
                        tr.innerHTML = `
                            <td>${row.name || 'Không có tên'}</td>
                            <td>${row.comment || 'Không có nội dung'}</td>
                            <td>${row.rating ? row.rating + ' sao' : 'Chưa có'}</td>
                            <td>${row.created_at || 'Không có ngày'}</td>
                            <td>
                                <button type="button" class="btn btn-warning btn-sm edit-btn" data-bs-toggle="modal" data-bs-target="#editModal${row.id}">
                                    Sửa
                                </button>
                                <button type="button" class="btn btn-danger btn-sm delete-btn">Xóa</button>
                                <div class="modal fade" id="editModal${row.id}" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form class="edit-comment-form">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editModalLabel">Sửa bình luận</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Món ăn</label>
                                                        <select name="recipe_id" class="form-select" required>
                                                            <option value="">-- Chọn món ăn --</option>
                                                            <?php foreach ($recipes as $r): ?>
                                                                <option value="<?php echo $r['id']; ?>" ${row.recipe_id == <?php echo $r['id']; ?> ? 'selected' : ''}>
                                                                    <?php echo htmlspecialchars($r['title']); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Tên người bình luận</label>
                                                        <input type="text" name="name" class="form-control" value="${row.name || ''}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Nội dung bình luận</label>
                                                        <textarea name="comment" class="form-control" required>${row.comment || ''}</textarea>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Rating</label>
                                                        <select name="rating" class="form-select" required>
                                                            <option value="">-- Chọn rating --</option>
                                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                                <option value="<?php echo $i; ?>" ${row.rating == <?php echo $i; ?> ? 'selected' : ''}>
                                                                    <?php echo $i; ?> sao
                                                                </option>
                                                            <?php endfor; ?>
                                                        </select>
                                                    </div>
                                                    <input type="hidden" name="id_cmt" value="${row.id}">
                                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                                    <button type="submit" class="btn btn-primary">Lưu</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        `;
                        tbody.appendChild(tr);
                    });

                    // Sử dụng data.totalComments từ API thay vì fetchTotalComments
                    updatePagination(data.totalComments, page);

                    // Gắn lại sự kiện cho các nút sửa/xóa
                    attachEventListeners();
                })
                .catch(error => {
                    console.error('Error:', error);
                    const tbody = document.querySelector('#comments-table tbody');
                    tbody.innerHTML = '<tr><td colspan="5">Lỗi khi lấy danh sách bình luận: ' + error.message + '</td></tr>';
                    updatePagination(0);
                });
        }

        // Hàm cập nhật phân trang
        function updatePagination(totalComments, currentPage) {
            const totalPages = Math.ceil(totalComments / limit);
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
                        fetchComments(page);
                    }
                });
            });
        }

        // Gắn sự kiện cho các nút sửa/xóa
        function attachEventListeners() {
            // Sửa bình luận
            document.querySelectorAll('.edit-comment-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    formData.append('action', 'edit');

                    const url = './handle_comment.php';
                    fetch(url, {
                        method: 'POST',
                        body: formData
                    })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`HTTP error! Status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                alert('Sửa bình luận thành công!');
                                fetchComments(currentPage);
                                bootstrap.Modal.getInstance(form.closest('.modal')).hide();
                            } else {
                                alert('Lỗi: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Lỗi khi sửa bình luận: ' + error.message);
                        });
                });
            });

            // Xóa bình luận
            document.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (!confirm('Bạn có chắc muốn xóa bình luận này?')) return;

                    const id = this.closest('tr').dataset.id;
                    const formData = new FormData();
                    formData.append('delete_id', id);
                    formData.append('csrf_token', '<?php echo $_SESSION['csrf_token']; ?>');
                    formData.append('action', 'delete');

                    const url = './handle_comment.php';
                    fetch(url, {
                        method: 'POST',
                        body: formData
                    })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`HTTP error! Status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                alert('Xóa bình luận thành công!');
                                fetchComments(currentPage);
                            } else {
                                alert('Lỗi: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Lỗi khi xóa bình luận: ' + error.message);
                        });
                });
            });
        }

        // AJAX để thêm bình luận
        document.getElementById('add-comment-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const recipe_id = this.querySelector('select[name="recipe_id"]').value;
            const name = this.querySelector('input[name="name"]').value;
            const comment = this.querySelector('input[name="comment"]').value;
            const rating = this.querySelector('select[name="rating"]').value;
            const csrf_token = this.querySelector('input[name="csrf_token"]').value;
            
            const data = {
                recipe_id: parseInt(recipe_id),
                name: name,
                comment: comment,
                rating: parseInt(rating),
                csrf_token: csrf_token
            };
            
            console.log('Sending data to post_comment.php:', data);
            
            const url = './post_comment.php';
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            })
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        return response.json().then(err => {
                            throw new Error(err.message || `HTTP error! Status: ${response.status}`);
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Data received:', data);
                    if (data.success) {
                        alert('Thêm bình luận thành công!');
                        currentPage = 1;
                        fetchComments(currentPage);
                        this.reset();
                    } else {
                        throw new Error(data.message || 'Unknown error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Lỗi khi thêm bình luận: ' + error.message);
                });
        });

        // Gắn sự kiện thay đổi giá trị cho select để lọc bình luận
        document.querySelector('#filter-form select[name="recipe_id"]').addEventListener('change', function() {
            const recipeId = this.value;
            const selectedOption = this.options[this.selectedIndex].text;
            const selectedSpan = document.querySelector('.selected-recipe');
            selectedSpan.innerHTML = recipeId ? `Đã chọn: <strong>${selectedOption}</strong>` : '';
            currentPage = 1;
            fetchComments(currentPage);
        });

        // Gọi fetchComments() khi trang được tải
        document.addEventListener('DOMContentLoaded', () => fetchComments(currentPage));
    </script>
</body>
</html>