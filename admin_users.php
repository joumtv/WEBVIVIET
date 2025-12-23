<?php
// admin_users.php

// Khởi tạo session để lưu CSRF token
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Kết nối database
$conn = new mysqli("localhost", "root", "", "webviviet");
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy danh sách vai trò để lọc và chọn khi thêm
$roles_result = $conn->query("SELECT DISTINCT role FROM user");
if (!$roles_result) {
    die("Lỗi truy vấn vai trò: " . $conn->error);
}
$roles = $roles_result->fetch_all(MYSQLI_ASSOC);
$conn->close();

// Lọc người dùng theo vai trò
$filter = isset($_GET['role']) ? $_GET['role'] : null;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý người dùng</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-4">
        <h2 class="mb-4">Quản lý người dùng</h2>

        <!-- Nút để mở modal thêm tài khoản -->
        <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal">
            Thêm tài khoản mới
        </button>

        <!-- Form lọc người dùng -->
        <form id="filter-form" class="mb-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-3">
                    <select name="role" class="form-select">
                        <option value="">-- Lọc theo vai trò --</option>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?php echo htmlspecialchars($r['role']); ?>" <?php echo $filter === $r['role'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($r['role']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-9">
                    <span class="selected-role">
                        <?php if ($filter): ?>
                            Đã chọn: <strong><?php echo htmlspecialchars($filter); ?></strong>
                        <?php endif; ?>
                    </span>
                </div>
            </div>
        </form>

        <!-- Danh sách người dùng -->
        <table class="table table-bordered excel-table" id="users-table">
            <thead>
                <tr>
                    <th>Tên người dùng</th>
                    <th>Email</th>
                    <th>Vai trò</th>
                    <th>Trạng thái chặn</th>
                    <th>Ngày tạo</th>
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

    <!-- Modal thêm tài khoản -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Thêm tài khoản mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addUserForm">
                        <div class="mb-3">
                            <label for="username" class="form-label">Tên người dùng</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Mật khẩu</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Vai trò</label>
                            <select class="form-select" id="role" name="role" required>
                                <?php foreach ($roles as $r): ?>
                                    <option value="<?php echo htmlspecialchars($r['role']); ?>">
                                        <?php echo htmlspecialchars($r['role']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <button type="submit" class="btn btn-primary">Thêm tài khoản</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Thêm jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentPage = 1;
        const limit = 6; // Hiển thị 6 người dùng mỗi trang

        // Hàm lấy danh sách người dùng và cập nhật bảng
        function fetchUsers(page = 1) {
            const role = document.querySelector('#filter-form select[name="role"]').value || '';
            const offset = (page - 1) * limit;
            const url = `./get_users.php?role=${encodeURIComponent(role)}&limit=${limit}&offset=${offset}`;
            console.log('Fetching users from:', url);

            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    const tbody = document.querySelector('#users-table tbody');
                    tbody.innerHTML = '';

                    if (!data || (Array.isArray(data) && data.length === 0)) {
                        tbody.innerHTML = '<tr><td colspan="6">Không có người dùng nào.</td></tr>';
                        updatePagination(0);
                        return;
                    }

                    if (data.error) {
                        tbody.innerHTML = '<tr><td colspan="6">Lỗi: ' + data.error + '</td></tr>';
                        updatePagination(0);
                        return;
                    }

                    data.forEach(row => {
                        const tr = document.createElement('tr');
                        tr.dataset.id = row.id;
                        tr.innerHTML = `
                            <td>${row.username}</td>
                            <td>${row.email}</td>
                            <td>${row.role}</td>
                            <td>${row.is_blocked == 1 ? 'Bị chặn' : 'Không bị chặn'}</td>
                            <td>${row.created_at || 'N/A'}</td>
                            <td>
                                <button type="button" class="btn btn-${row.is_blocked == 1 ? 'success' : 'warning'} btn-sm block-btn">
                                    ${row.is_blocked == 1 ? 'Bỏ chặn' : 'Chặn'}
                                </button>
                                <button type="button" class="btn btn-danger btn-sm delete-btn">Xóa</button>
                            </td>
                        `;
                        tbody.appendChild(tr);
                    });

                    attachEventListeners();

                    fetchTotalUsers(role).then(total => {
                        updatePagination(total, page);
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    const tbody = document.querySelector('#users-table tbody');
                    tbody.innerHTML = '<tr><td colspan="6">Lỗi khi lấy danh sách người dùng: ' + error.message + '</td></tr>';
                    updatePagination(0);
                });
        }

        // Hàm lấy tổng số người dùng
        function fetchTotalUsers(role) {
            const url = `./get_total_users.php?role=${encodeURIComponent(role)}`;
            return fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => data.total || 0)
                .catch(error => {
                    console.error('Error fetching total users:', error);
                    return 0;
                });
        }

        // Hàm cập nhật phân trang
        function updatePagination(totalUsers, currentPage) {
            const totalPages = Math.ceil(totalUsers / limit);
            const pagination = document.querySelector('#pagination');
            pagination.innerHTML = '';

            const prevLi = document.createElement('li');
            prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
            prevLi.innerHTML = `<a class="page-link" href="#" data-page="${currentPage - 1}">Previous</a>`;
            pagination.appendChild(prevLi);

            for (let i = 1; i <= totalPages; i++) {
                const li = document.createElement('li');
                li.className = `page-item ${i === currentPage ? 'active' : ''}`;
                li.innerHTML = `<a class="page-link" href="#" data-page="${i}">${i}</a>`;
                pagination.appendChild(li);
            }

            const nextLi = document.createElement('li');
            nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
            nextLi.innerHTML = `<a class="page-link" href="#" data-page="${currentPage + 1}">Next</a>`;
            pagination.appendChild(nextLi);

            document.querySelectorAll('.page-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const page = parseInt(this.dataset.page);
                    if (page && page !== currentPage) {
                        currentPage = page;
                        fetchUsers(page);
                    }
                });
            });
        }

        // Gắn sự kiện cho các nút chặn/xóa
        function attachEventListeners() {
            document.querySelectorAll('.block-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.closest('tr').dataset.id;
                    const action = this.textContent.trim() === 'Chặn' ? 'block' : 'unblock';
                    const confirmMessage = action === 'block' ? 'Bạn có chắc muốn chặn tài khoản này?' : 'Bạn có chắc muốn bỏ chặn tài khoản này?';

                    if (!confirm(confirmMessage)) return;

                    const formData = new FormData();
                    formData.append('id', id);
                    formData.append('action', action);
                    formData.append('csrf_token', '<?php echo $_SESSION['csrf_token']; ?>');

                    fetch('./handle_users.php', {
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
                                alert(data.message);
                                fetchUsers(currentPage);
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

            document.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (!confirm('Bạn có chắc muốn xóa tài khoản này?')) return;

                    const id = this.closest('tr').dataset.id;

                    const formData = new FormData();
                    formData.append('id', id);
                    formData.append('action', 'delete');
                    formData.append('csrf_token', '<?php echo $_SESSION['csrf_token']; ?>');

                    fetch('./handle_users.php', {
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
                                alert('Xóa tài khoản thành công!');
                                fetchUsers(currentPage);
                            } else {
                                alert('Lỗi: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Lỗi khi xóa tài khoản: ' + error.message);
                        });
                });
            });
        }

        // Xử lý form thêm tài khoản
        document.getElementById('addUserForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            formData.append('action', 'add');

            fetch('./add_user.php', {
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
                    if (data && data.success) {
                        alert(data.message || 'Thêm tài khoản thành công!');
                        $('#addUserModal').modal('hide'); // Đóng modal
                        fetchUsers(currentPage); // Làm mới danh sách
                        document.getElementById('addUserForm').reset(); // Reset form
                    } else {
                        alert('Lỗi: ' + (data.message || 'Không thể thêm tài khoản'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Lỗi: ' + error.message);
                });
        });

        // Gắn sự kiện thay đổi giá trị cho select để lọc người dùng
        document.querySelector('#filter-form select[name="role"]').addEventListener('change', function() {
            const role = this.value;
            const selectedOption = this.options[this.selectedIndex].text;
            const selectedSpan = document.querySelector('.selected-role');
            selectedSpan.innerHTML = role ? `Đã chọn: <strong>${selectedOption}</strong>` : '';
            currentPage = 1; // Reset về trang 1 khi thay đổi bộ lọc
            fetchUsers(currentPage);
        });

        // Gọi fetchUsers() khi trang được tải
        document.addEventListener('DOMContentLoaded', () => fetchUsers(currentPage));
    </script>
</body>
</html>