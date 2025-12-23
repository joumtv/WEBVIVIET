<?php
// Kiểm tra session nếu cần
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Xử lý chuyển đổi theme nếu người dùng nhấn nút
if (isset($_GET['toggle_theme'])) {
    $current_theme = $_GET['toggle_theme'] === 'dark' ? 'dark' : 'light';
    // Lưu theme vào session hoặc cookie nếu cần
    $_SESSION['theme'] = $current_theme;
    // Chuyển hướng lại trang hiện tại
    $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
    header("Location: $referer");
    exit;
}

// Lấy theme hiện tại (mặc định là light)
$theme = $_SESSION['theme'] ?? 'light';
?>

<script>
// Lấy theme từ PHP để đồng bộ với client
const currentTheme = '<?php echo $theme; ?>';
document.documentElement.setAttribute('data-theme', currentTheme);

// Đồng bộ với localStorage để duy trì theme
if (localStorage.getItem('theme') !== currentTheme) {
    localStorage.setItem('theme', currentTheme);
}

// Xử lý sự kiện nhấp vào logo để toggle theme
document.addEventListener('DOMContentLoaded', () => {
    const toggleButton = document.getElementById('theme-toggle');
    if (toggleButton) {
        // Cập nhật icon và text bên trong logo
        const icon = currentTheme === 'light' ? 'fa-moon' : 'fa-sun';
        const text = currentTheme === 'light' ? 'Dark' : 'Light';
        toggleButton.innerHTML = `VỊ VIỆT <i class="fas ${icon} ms-2"></i> <span class="ms-1">${text}</span>`;

        toggleButton.addEventListener('click', (e) => {
            e.preventDefault(); // Ngăn chặn hành vi mặc định của liên kết
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            // Gửi yêu cầu chuyển theme qua URL
            window.location.href = `theme.php?toggle_theme=${newTheme}`;
        });
    }
});
</script>