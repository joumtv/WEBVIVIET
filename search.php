<?php
include "connect.php";
include "navbar.php";

// Lấy từ khóa tìm kiếm từ tham số GET
$keyword = '';
$results = [];
if (isset($_GET['keyword'])) {
    $keyword = trim($_GET['keyword']);
    $keyword = htmlspecialchars($keyword); // Bảo vệ chống XSS

    // Truy vấn tìm kiếm từ bảng recipes
    $sql = "SELECT id, title, banner_image, description FROM recipes WHERE hide = 0 AND title LIKE ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Lỗi truy vấn: " . $conn->error);
    }
    $searchTerm = "%" . $keyword . "%";
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
    $res = $stmt->get_result();
    $results = $res->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm kiếm - Vị Việt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Abyssinica+SIL&display=swap"/>
    <link rel="stylesheet" href="/webviviet/navbar.css?v=<?= time() ?>" />
    <link rel="stylesheet" href="footer.css?v=<?= time() ?>" />
    <link rel="stylesheet" href="Trangchu.css?v=<?= time() ?>" />
    <style>
        .search-section {
            margin-top: 50px;
            margin-bottom: 50px;
        }
        .search-section h2 {
            text-align: center;
            font-weight: bold;
        }
        .search-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            max-width: 600px;
            margin: 0 auto;
        }
        .search-bar .form-control {
            flex-grow: 1;
        }
        .search-bar .btn {
            background-color: #800000;
            color: white;
            border: none;
        }
        .search-bar .mic-btn {
            background-color: #800000;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 15px;
            cursor: pointer;
        }
        .search-bar .mic-btn.listening {
            background-color: #ff0000;
        }
        .search-results {
            margin-top: 30px;
        }
        .search-results .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .search-results .card:hover {
            transform: scale(1.05);
        }
        .search-results .card-img-top {
            height: 200px;
            object-fit: cover;
            border-radius: 5px;
        }
        .search-results .card-title {
            color: #dc3545;
            font-weight: bold;
            font-size: 1.25rem;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2; /* Giới hạn 2 dòng */
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .search-results .card-text {
            font-size: 1rem;
            color: #6c757d;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 8; /* Đổi thành 8 dòng */
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .search-results .btn-success {
            background-color: #28a745;
            border: none;
        }
        .search-results .btn-success:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <section class="search-section container">
        <h2>TÌM KIẾM MÓN ĂN</h2>
        <form method="GET" action="search.php" class="search-bar" id="searchForm">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text" name="keyword" id="searchInput" class="form-control" placeholder="Tìm kiếm..." value="<?= htmlspecialchars($keyword) ?>" required />
            <button type="submit" class="btn">SEARCH</button>
            <button type="button" class="mic-btn" id="micBtn"><i class="fas fa-microphone"></i></button>
        </form>
    </section>

    <section class="search-results container">
        <div class="row">
            <?php if (empty($results) && !empty($keyword)): ?>
                <p class="text-center">Không tìm thấy món ăn nào với từ khóa "<strong><?= htmlspecialchars($keyword) ?></strong>".</p>
            <?php elseif (!empty($results)): ?>
                <?php foreach ($results as $dish): ?>
                    <div class="col-md-4 mb-4 d-flex">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="<?= htmlspecialchars($dish['banner_image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($dish['title']) ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($dish['title']) ?></h5>
                                <p class="card-text"><?= htmlspecialchars($dish['description']) ?></p>
                                <a href="recipe_detail.php?recipe_id=<?= htmlspecialchars($dish['id']) ?>" class="btn btn-success">Xem chi tiết</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'footer.php'; ?>
    <div class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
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

            let timeoutId;
            micBtn.addEventListener('click', async () => {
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
            document.getElementById('micBtn').style.display = 'none';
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
    </script>
</body>
</html>