<?php
// Kết nối database
include "connect.php";
include "navbar.php";

// Load banner
$sql = "SELECT * FROM banner WHERE isActive = 1 ORDER BY order_index ASC";
$result = $conn->query($sql);
$banners = array();
while ($row = $result->fetch_assoc()) {
    $banners[] = $row;
}

// Load món ăn nổi bật (3 món có views cao nhất)
$sql_featured = "
    SELECT 
        id, title, banner_image, description, views, nguon_dang, date_created
    FROM recipes
    WHERE hide = 0
    ORDER BY views DESC
    LIMIT 3
";
$rs_featured = $conn->query($sql_featured);
$featured = $rs_featured ? $rs_featured->fetch_all(MYSQLI_ASSOC) : [];

// Load bài đăng mới nhất (6 bài mới nhất)
$sql_latest = "
    SELECT 
        id, title, banner_image, description, views, nguon_dang, date_created
    FROM recipes
    WHERE hide = 0
    ORDER BY date_created DESC
    LIMIT 6
";
$rs_latest = $conn->query($sql_latest);
$latest = $rs_latest ? $rs_latest->fetch_all(MYSQLI_ASSOC) : [];

// Load tác giả
$sql_authors = "SELECT * FROM tac_gia";
$rs_authors = $conn->query($sql_authors);
$authors = $rs_authors->fetch_all(MYSQLI_ASSOC);

// Đóng kết nối
$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <!-- Nhúng Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- Nhúng Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <!-- Nhúng file CSS -->
    <link rel="stylesheet" href="index.css?v=1">
    <link rel="stylesheet" href="footer.css?v=1">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
      <link rel="stylesheet" href="/webviviet/darkmode.css"/> <!-- Nhúng darkmode.css -->
    
    <style>
        .mic-btn {
            background-color: #800000;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 15px;
            cursor: pointer;
        }
        .mic-btn.listening {
            background-color: #ff0000;
        }
        /* Căn chỉnh card */
        .equal-height-card {
            display: flex;
            flex-direction: column;
            height: 100%;
            min-height: 550px;
        }
        .card-body {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .title-section {
            min-height: 70px;
            margin-bottom: 10px;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }
        .source-section {
            min-height: 30px;
            margin-bottom: 10px;
        }
        .views-section {
            min-height: 20px;
            margin-bottom: 10px;
        }
        .desc-section {
            min-height: 180px;
            margin-bottom: 10px;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 6;
            -webkit-box-orient: vertical;
        }
        .btn-section {
            margin-top: auto;
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <!-- Banner -->
    <section class="carousel-container">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
            <!-- Nút chỉ báo -->
            <div class="carousel-indicators">
                <?php
                foreach ($banners as $index => $banner) {
                    echo '<button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="'.$index.'"'.($index == 0 ? ' class="active"' : '').'></button>';
                }
                ?>
            </div>
            
            <!-- Nội dung các banner -->
            <div class="carousel-inner">
                <?php
                $first = true;
                foreach ($banners as $banner) {
                    ?>
                    <div class="carousel-item <?php echo ($first) ? 'active' : ''; ?>">
                        <img src="<?php echo htmlspecialchars($banner['img_url']); ?>" 
                             class="d-block w-100 carousel-image" 
                             alt="<?php echo htmlspecialchars($banner['title']); ?>">
                        <?php if (!empty($banner['title'])): ?>
                            <div class="hero-content">
                                <h1><b><?php echo nl2br(htmlspecialchars($banner['title'])); ?></b></h1>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php
                    $first = false;
                }
                ?>
            </div>
            
            <!-- Nút điều hướng -->
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </section>

    <!-- Món ăn nổi bật -->
    <section class="container mt-5 section-content">
        <div class="row mb-3">
            <div class="col-md-4">
                <h3 class="feature-title">Món ăn nổi bật</h3>
            </div>
        </div>
        <div class="row">
            <?php if (empty($featured)): ?>
                <p class="text-center">Chưa có món ăn nổi bật.</p>
            <?php else: ?>
                <?php foreach ($featured as $f): ?>
                    <div class="col-md-4 d-flex mb-4">
                        <div class="card equal-height-card shadow-sm border-0">
                            <a href="recipe_detail.php?recipe_id=<?= htmlspecialchars($f['id']) ?>">
                                <img 
                                    src="<?php echo htmlspecialchars($f['banner_image']); ?>" 
                                    class="card-img-top" 
                                    alt="<?php echo htmlspecialchars($f['title']); ?>"
                                >
                            </a>
                            <div class="card-body">
                                <h5 class="card-title text-danger fw-bold title-section">
                                    <?= htmlspecialchars($f['title']) ?>
                                </h5>
                                <p class="card-text text-muted source-section">
                                    <?= htmlspecialchars($f['nguon_dang'] ?? 'Không có nguồn') ?> |
                                    <?= (strtotime($f['date_created']) ? date("F j, Y", strtotime($f['date_created'])) : 'Chưa có ngày') ?>
                                </p>
                                <p class="card-text mb-1 views-section">
                                    <small class="text-muted">
                                        Lượt xem: <?= intval($f['views']) ?>
                                    </small>
                                </p>
                                <p class="card-text desc-section">
                                    <?php
                                    if (!empty($f['description'])) {
                                        $description = htmlspecialchars($f['description']);
                                        $short_desc = $description;
                                        if (strlen($description) > 300) {
                                            $last_space = strrpos(substr($description, 0, 300), ' ');
                                            $short_desc = $last_space ? substr($description, 0, $last_space) : substr($description, 0, 300);
                                            $short_desc .= '...';
                                        }
                                        echo $short_desc;
                                    } else {
                                        echo "Chưa có mô tả.";
                                    }
                                    ?>
                                </p>
                                <a href="recipe_detail.php?recipe_id=<?= htmlspecialchars($f['id']) ?>" class="text-success fw-bold btn-section">
                                    Xem thêm >>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Bài đăng mới nhất -->
    <section class="container mt-5 section-content">
        <div class="row mb-3">
            <div class="col-md-4">
                <h3 class="feature-title">Bài đăng mới nhất</h3>
            </div>
        </div>
        <div class="row">
            <?php if (empty($latest)): ?>
                <p class="text-center">Chưa có bài đăng mới.</p>
            <?php else: ?>
                <?php foreach ($latest as $f): ?>
                    <div class="col-md-4 d-flex mb-4">
                        <div class="card equal-height-card shadow-sm border-0">
                            <a href="recipe_detail.php?recipe_id=<?= htmlspecialchars($f['id']) ?>">
                                <img 
                                    src="<?php echo htmlspecialchars($f['banner_image']); ?>" 
                                    class="card-img-top" 
                                    alt="<?php echo htmlspecialchars($f['title']); ?>"
                                >
                            </a>
                            <div class="card-body">
                                <h5 class="card-title text-danger fw-bold title-section">
                                    <?= htmlspecialchars($f['title']) ?>
                                </h5>
                                <p class="card-text text-muted source-section">
                                    <?= htmlspecialchars($f['nguon_dang'] ?? 'Không có nguồn') ?> |
                                    <?= (strtotime($f['date_created']) ? date("F j, Y", strtotime($f['date_created'])) : 'Chưa có ngày') ?>
                                </p>
                                <p class="card-text mb-1 views-section">
                                    <small class="text-muted">
                                        Lượt xem: <?= intval($f['views']) ?>
                                    </small>
                                </p>
                                <p class="card-text desc-section">
                                    <?php
                                    if (!empty($f['description'])) {
                                        $description = htmlspecialchars($f['description']);
                                        $short_desc = $description;
                                        if (strlen($description) > 300) {
                                            $last_space = strrpos(substr($description, 0, 300), ' ');
                                            $short_desc = $last_space ? substr($description, 0, $last_space) : substr($description, 0, 300);
                                            $short_desc .= '...';
                                        }
                                        echo $short_desc;
                                    } else {
                                        echo "Chưa có mô tả.";
                                    }
                                    ?>
                                </p>
                                <a href="recipe_detail.php?recipe_id=<?= htmlspecialchars($f['id']) ?>" class="text-success fw-bold btn-section">
                                    Xem thêm >>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Tác giả -->
    <section class="author-section">
        <div class="text-center">
            <h2 class="author-title">Tác giả</h2>
        </div>
        <div class="container">
            <div class="row justify-content-center">
                <?php foreach ($authors as $row): ?>
                    <div class="col-md-4 mb-4 d-flex justify-content-center">
                        <div class="author-card">
                            <div class="author-img">
                                <img src="<?= htmlspecialchars($row['hinh_anh']) ?>" alt="<?= htmlspecialchars($row['ten_tg']) ?>">
                            </div>
                            <p class="author-name">
                                <?= htmlspecialchars($row['ten_tg']) ?><br><?= htmlspecialchars($row['khu_vuc']) ?>
                            </p>
                            <p class="author-desc">"<?= htmlspecialchars($row['mo_ta']) ?>"</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Góc Vị Việt -->
    <section class="goc-section">
        <div class="container">
            <h2 class="author-title">GÓC VỊ VIỆT</h2>
            <p class="section-content">
                “Góc Vị Việt không chỉ là một căn bếp nhỏ, mà còn là nơi kết nối giữa truyền thống và hiện đại, 
                giữa những người yêu nấu ăn và những ai muốn tìm lại hương vị quê nhà. Dù bạn là ai, dù bạn ở đâu, 
                chỉ cần mở 'Vị Việt', là có thể cảm nhận được hơi ấm của bếp nhà, của những món ăn đậm đà tình quê.”
            </p>
        </div>
    </section>

    <!-- Tìm kiếm -->
    <section class="search-section">
        <h2><b>TÌM KIẾM MÓN ĂN</b></h2>
        <form method="GET" action="search.php" class="search-bar" id="searchForm">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text" name="keyword" id="searchInput" class="form-control" placeholder="Tìm kiếm..." required />
            <button type="submit" class="btn">SEARCH</button>
            <button type="button" class="mic-btn" id="micBtn"><i class="fas fa-microphone"></i></button>
        </form>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>
    <div class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            if (SpeechRecognition) {
                const recognition = new SpeechRecognition();
                recognition.lang = 'vi-VN';
                recognition.interimResults = false;
                recognition.maxAlternatives = 1;
                recognition.continuous = false;

                const micBtn = document.getElementById('micBtn');
                const searchInput = document.getElementById('searchInput');
                const searchForm = document.getElementById('searchForm');
                let isListening = false;

                if (!micBtn) {
                    console.error('Không tìm thấy nút micBtn');
                    return;
                }

                async function checkMicrophonePermission() {
                    try {
                        const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                        stream.getTracks().forEach(track => track.stop());
                        return true;
                    } catch (err) {
                        console.error('Lỗi kiểm tra micro:', err);
                        alert('Không thể truy cập micro: ' + err.message + '. Vui lòng kiểm tra quyền hoặc thiết bị.');
                        return false;
                    }
                }

                micBtn.addEventListener('click', async () => {
                    console.log('Nút micro được bấm');
                    if (isListening) {
                        recognition.stop();
                        clearTimeout(timeoutId);
                        isListening = false;
                        micBtn.classList.remove('listening');
                        micBtn.innerHTML = '<i class="fas fa-microphone"></i>';
                    } else {
                        const hasPermission = await checkMicrophonePermission();
                        if (!hasPermission) {
                            return;
                        }
                        try {
                            recognition.start();
                            isListening = true;
                            micBtn.classList.add('listening');
                            micBtn.innerHTML = '<i class="fas fa-microphone"></i> Đang nghe...';
                            timeoutId = setTimeout(() => {
                                if (isListening) {
                                    recognition.stop();
                                    alert('Không nhận diện được giọng nói sau 5 giây.');
                                    isListening = false;
                                    micBtn.classList.remove('listening');
                                    micBtn.innerHTML = '<i class="fas fa-microphone"></i>';
                                }
                            }, 5000);
                        } catch (err) {
                            console.error('Lỗi khi khởi động nhận diện giọng nói:', err);
                            alert('Lỗi khởi động micro: ' + err.message);
                            isListening = false;
                            micBtn.classList.remove('listening');
                            micBtn.innerHTML = '<i class="fas fa-microphone"></i>';
                        }
                    }
                });

                recognition.onstart = () => {
                    console.log('Bắt đầu nhận diện giọng nói...');
                };

                recognition.onresult = (event) => {
                    clearTimeout(timeoutId);
                    const transcript = event.results[0][0].transcript.trim();
                    searchInput.value = transcript;
                    isListening = false;
                    micBtn.classList.remove('listening');
                    micBtn.innerHTML = '<i class="fas fa-microphone"></i>';
                    searchForm.submit();
                };

                recognition.onerror = (event) => {
                    clearTimeout(timeoutId);
                    isListening = false;
                    micBtn.classList.remove('listening');
                    micBtn.innerHTML = '<i class="fas fa-microphone"></i>';
                    console.error('Lỗi nhận diện giọng nói:', event.error);
                    if (event.error === 'no-speech') {
                        alert('Không nhận diện được giọng nói.');
                    } else if (event.error === 'audio-capture') {
                        alert('Không thể truy cập micro. Vui lòng kiểm tra quyền.');
                    } else if (event.error === 'not-allowed') {
                        alert('Quyền micro bị từ chối. Vui lòng cấp quyền trong cài đặt trình duyệt.');
                    } else {
                        alert('Lỗi nhận diện giọng nói: ' + event.error);
                    }
                };

                recognition.onend = () => {
                    clearTimeout(timeoutId);
                    if (isListening) {
                        isListening = false;
                        micBtn.classList.remove('listening');
                        micBtn.innerHTML = '<i class="fas fa-microphone"></i>';
                    }
                };
            } else {
                const micBtn = document.getElementById('micBtn');
                if (micBtn) {
                    micBtn.style.display = 'none';
                }
                console.warn('Trình duyệt không hỗ trợ SpeechRecognition.');
            }

            const backToTop = document.getElementById("backToTop");
            window.onscroll = function() {
                if (document.documentElement.scrollTop > 100) {
                    backToTop.style.display = "block";
                } else {
                    backToTop.style.display = "none";
                }
            };
            backToTop.onclick = function() {
                window.scrollTo({ top: 0, behavior: "smooth" });
            };
        });
    </script>
    <script src="/webviviet/darkmode.js"></script> <!-- Nhúng darkmode.js -->
</body>
</html>