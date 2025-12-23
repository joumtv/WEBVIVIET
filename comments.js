function init() {
    const recipeId = document.getElementById('recipe_id').value;
    const LIMIT = 6;
    let totalComments = 0; // Sẽ được cập nhật từ API
    let offset = 0;
    let loading = false;

    const commentsList = document.getElementById('comments-list');
    const loadMoreBtn = document.getElementById('load-more');
    const hideBtn = document.getElementById('hide-comments');
    const errorBox = document.getElementById('comment-error');

    // Đối tượng lưu trữ màu sắc avatar theo ID bình luận
    const avatarColors = {};

    // Hàm tạo màu ngẫu nhiên cho avatar
    function getRandomColor() {
        const letters = '0123456789ABCDEF';
        let color = '#';
        for (let i = 0; i < 6; i++) {
            color += letters[Math.floor(Math.random() * 16)];
        }
        return color;
    }

    // Vẽ 1 bình luận với avatar, tên, địa điểm, sao, nội dung, và nút 3 chấm
    function renderComment(c) {
        const wrapper = document.createElement('div');
        wrapper.className = 'comment-card position-relative';
        wrapper.dataset.id = c.id;

        // Lấy chữ cái đầu tiên từ tên
        const firstLetter = c.name.charAt(0).toUpperCase();

        // Kiểm tra và gán màu sắc dựa trên ID, nếu chưa có thì tạo mới và lưu
        let randomColor = avatarColors[c.id];
        if (!randomColor) {
            randomColor = getRandomColor();
            avatarColors[c.id] = randomColor;
        }

        wrapper.innerHTML = `
            <div class="d-flex align-items-start position-relative">
                <div class="comment-avatar rounded-circle me-3" style="background-color: ${randomColor};">
                    ${firstLetter}
                </div>
                <div class="comment-content flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <strong class="d-block">${c.name}</strong>
                            <small class="text-muted">${c.location || ''}</small>
                        </div>
                        <div class="comment-actions">
                            <button class="btn btn-light btn-sm btn-toggle-menu">⋮</button>
                            <div class="comment-menu border bg-white shadow-sm" 
                                style="display:none; position:absolute; top:100%; right:0; z-index:1000;">
                                <button class="btn btn-sm btn-delete" data-id="${c.id}">
                                    Xóa
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="mt-1">
                        <span class="text-warning">
                            ${'★'.repeat(c.rating)}${'☆'.repeat(5 - c.rating)}
                        </span>
                    </div>
                    <p class="mt-2 mb-0">${c.comment}</p>
                </div>
            </div>
        `;
        return wrapper;
    }

    // Cập nhật hiển thị nút "Xem thêm" và "Ẩn bớt"
    function updateButtonVisibility() {
        const totalLoaded = commentsList.children.length;
        loadMoreBtn.style.display = totalLoaded < totalComments ? 'inline-block' : 'none';
        hideBtn.style.display = totalLoaded > LIMIT ? 'inline-block' : 'none';
    }

    // Load batch bình luận
    function loadComments(clear = false) {
        if (loading) return;
        loading = true;

        if (clear) {
            offset = 0;
            commentsList.innerHTML = ''; // Xóa danh sách cũ khi tải lại từ đầu
        }

        fetch(`get_comments.php?recipe_id=${recipeId}&limit=${LIMIT}&offset=${offset}`)
            .then(response => {
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                return response.json();
            })
            .then(data => {
                if (!data.success) {
                    throw new Error(data.message || 'Lỗi không xác định từ API');
                }

                totalComments = data.totalComments; // Cập nhật tổng số bình luận
                const comments = data.comments;

                if (!Array.isArray(comments)) {
                    throw new Error('Dữ liệu bình luận không phải là mảng: ' + JSON.stringify(comments));
                }

                comments.forEach(c => {
                    if (c && c.id) {
                        commentsList.appendChild(renderComment(c));
                    }
                });

                offset += comments.length;
                updateButtonVisibility();
            })
            .catch(error => {
                console.error('Lỗi khi tải bình luận:', error);
                errorBox.textContent = 'Không thể tải bình luận. Vui lòng thử lại.';
            })
            .finally(() => {
                loading = false;
            });
    }

    // Gửi bình luận mới
    document.getElementById('submit-comment').addEventListener('click', () => {
        errorBox.textContent = '';
        const name = document.getElementById('comment-name').value.trim();
        const comment = document.getElementById('comment-text').value.trim();
        const rating = document.querySelector('input[name="rating"]:checked')?.value;

        if (!name || !comment || !rating) {
            errorBox.textContent = 'Vui lòng nhập đầy đủ tên, bình luận và đánh giá sao.';
            return;
        }

        fetch('post_comment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ recipe_id: recipeId, name, comment, rating: parseInt(rating) })
        })
        .then(response => {
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            return response.json();
        })
        .then(data => {
            if (data.success && data.id) {
                loadComments(true); // Tải lại toàn bộ danh sách để đảm bảo thứ tự
                document.getElementById('comment-name').value = '';
                document.getElementById('comment-text').value = '';
                document.querySelectorAll('input[name="rating"]').forEach(r => r.checked = false);
            } else {
                errorBox.textContent = 'Gửi bình luận thất bại: ' + (data.message || 'Lỗi không xác định');
            }
        })
        .catch(error => {
            console.error('Lỗi khi gửi bình luận:', error);
            errorBox.textContent = 'Không thể gửi bình luận. Vui lòng thử lại.';
        });
    });

    // Sự kiện nhấn nút "Xem thêm"
    loadMoreBtn.addEventListener('click', () => {
        loadComments();
    });

    // Sự kiện nhấn nút "Ẩn bớt"
    hideBtn.addEventListener('click', () => {
        loadComments(true);
    });

    // Xử lý menu 3 chấm & xóa bình luận
    commentsList.addEventListener('click', e => {
        if (e.target.classList.contains('btn-toggle-menu')) {
            // Lấy menu hiện tại
            const menu = e.target.nextElementSibling;
            const isMenuVisible = menu.style.display === 'block';

            // Ẩn tất cả các menu trước
            const allMenus = commentsList.querySelectorAll('.comment-menu');
            allMenus.forEach(m => {
                m.style.display = 'none';
            });

            // Toggle menu hiện tại: nếu đang hiển thị thì ẩn, nếu đang ẩn thì hiện
            menu.style.display = isMenuVisible ? 'none' : 'block';
            return;
        }
        if (e.target.classList.contains('btn-delete')) {
            const cmtId = e.target.dataset.id;
            if (!confirm('Xác nhận xóa bình luận này?')) return;
            fetch('delete_comment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id: parseInt(cmtId) })
            })
            .then(response => {
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                return response.json();
            })
            .then(res => {
                if (res.success) {
                    loadComments(true); // Tải lại danh sách
                } else {
                    alert('Xóa không thành công.');
                }
            })
            .catch(error => {
                console.error('Lỗi khi xóa bình luận:', error);
                alert('Không thể xóa bình luận. Vui lòng thử lại.');
            });
        }
    });

    // Thêm sự kiện click ngoài để ẩn tất cả menu
    document.addEventListener('click', e => {
        if (!e.target.classList.contains('btn-toggle-menu')) {
            const allMenus = commentsList.querySelectorAll('.comment-menu');
            allMenus.forEach(menu => {
                menu.style.display = 'none';
            });
        }
    });

    // Khởi tạo khi tải trang
    loadComments(true);

    // Khởi tạo lại khi trang được khôi phục từ cache
    window.addEventListener('pageshow', e => {
        if (e.persisted) {
            loadComments(true);
        }
    });

    // Polling để cập nhật bình luận mới
    setInterval(() => {
        fetch(`get_comments.php?recipe_id=${recipeId}&limit=${LIMIT}&offset=0`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.comments.length && data.comments[0].id.toString() !== commentsList.querySelector('[data-id]')?.dataset.id) {
                    loadComments(true);
                }
            })
            .catch(console.error);
    }, 2000);
}

// Chờ DOM sẵn sàng trước khi khởi tạo
window.addEventListener('DOMContentLoaded', init);
