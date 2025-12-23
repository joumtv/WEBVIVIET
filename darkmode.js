function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');
    const isDarkMode = document.body.classList.contains('dark-mode');
    localStorage.setItem('darkMode', isDarkMode);
    updateToggleButton(isDarkMode);
}

function updateToggleButton(isDarkMode) {
    const toggleButton = document.querySelector('.dark-mode-toggle');
    if (toggleButton) {
        if (isDarkMode) {
            toggleButton.innerHTML = '<i class="fas fa-sun"></i> Chuyển Light Mode';
        } else {
            toggleButton.innerHTML = '<i class="fas fa-moon"></i> Chuyển Dark Mode';
        }
    }
}

// Áp dụng Dark Mode khi tải trang
document.addEventListener('DOMContentLoaded', () => {
    const darkMode = localStorage.getItem('darkMode') === 'true';
    if (darkMode) {
        document.body.classList.add('dark-mode');
    }
    updateToggleButton(darkMode);
});