<?php
require_once('connect.php');
include "navbar.php";

$sqlBanner = "SELECT * FROM banner WHERE khu_vuc = 'Nam' LIMIT 1";
$resultBanner = $conn->query($sqlBanner);
if ($resultBanner && $resultBanner->num_rows > 0) {
    $bannerData = $resultBanner->fetch_assoc();
    $banner_image = $bannerData["banner_image"];
    $banner_title = $bannerData["banner_title"];
    $banner_desc = $bannerData["banner_desc"];
    $banner_poem = $bannerData["banner_poem"];
} else {
    $banner_image = "assets/HinhbannerNam.jpeg";
    $banner_title = "HƯƠNG VỊ MIỀN NAM";
    $banner_desc = "Ẩm thực miền Nam mang đậm nét phóng khoáng và dân dã, với sự kết hợp hài
        hòa giữa vị ngọt, béo và chua thanh. Các món ăn thường có hương vị đậm
        đà nhưng dễ ăn, sử dụng nhiều đường, nước dừa và các loại rau tươi để
        tạo sự cân bằng. Sự đa dạng trong nguyên liệu và cách chế biến giúp ẩm
        thực miền Nam vừa phong phú vừa gần gũi. Dù là món ăn thường ngày hay
        đặc sản vùng miền, mỗi hương vị đều phản ánh sự chân chất, hiếu khách
        của con người phương Nam.";
    $banner_poem = "Miền Nam nắng ấm chan hòa,<br />
          Sông dài uốn lượn, phù sa mặn mà.<br />
          Ngọt thơm trái chín vườn nhà,<br />
          Món ăn đậm vị, đậm đà tình quê.<br />
          Cá tươi, tôm béo ven đê,<br />
          Nước dừa béo ngậy, hương quê ngọt lành.<br />
          Canh chua dìu dịu mát xanh,<br />
          Thêm rau tươi tốt, chân thành sẻ san.<br />
          Bữa cơm rộn tiếng cười vang,<br />
          Gắn tình thân ái, chứa chan nghĩa tình.<br />
          Xa quê nhớ bát canh bình,<br />
          Miền Nam thương mãi, bóng hình quê hương!";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ẩm Thực Miền Nam</title>
    <link rel="icon" href="AmThucLogo.jpg" type="image/jpg" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Abyssinica+SIL&display=swap" />
    <link rel="stylesheet" href="TrangDauBac.css" />
    <style>
        /* Xóa dấu gạch chân và màu xanh mặc định của thẻ <a> */
        .food-item a {
            text-decoration: none;
            color: inherit;
        }
        .rating-stars i {
            color: #ffc107;
            font-size: 1rem;
        }
        .heart {
            color: gray;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .heart.liked {
            color: red;
        }
        .heart:hover {
            transform: scale(1.2);
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <header class="banner-section text-center">
        <img src="<?php echo $banner_image; ?>" alt="Banner Miền Nam" class="banner-image" />
        <h2 class="banner-title"><?php echo $banner_title; ?></h2>
        <p class="banner-desc"><?php echo $banner_desc; ?></p>
        <div class="banner-poem">
            <p><?php echo $banner_poem; ?></p>
        </div>
    </header>

    <section class="container mt-5">
        <h2 class="text-center mb-4 banner-title"><b>Món Ăn Đặc Sắc</b></h2>
        <div class="row">
            <?php
            $sql = "SELECT 
                        m.*, 
                        r.id AS rid
                    FROM mon_an_bac_trung_nam m
                    LEFT JOIN recipes r 
                        ON m.recipe_id = r.id
                    WHERE m.khu_vuc = 'Nam' AND m.hide = 0";
            $result = $conn->query($sql);
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $recipe_id = $row['rid'];

                    // Tính trung bình sao (nếu có recipe_id)
                    $avgStar = 0;
                    if ($recipe_id) {
                        $sqlRating = "
                            SELECT ROUND(AVG(cr.rating), 0) AS avg_star
                            FROM comments c
                            JOIN comment_ratings cr 
                                ON cr.comment_id = c.id_cmt
                            WHERE c.recipe_id = ?";
                        $stmt = $conn->prepare($sqlRating);
                        $stmt->bind_param("i", $recipe_id);
                        $stmt->execute();
                        $resRating = $stmt->get_result();
                        if ($resRating && $r = $resRating->fetch_assoc()) {
                            $avgStar = intval($r['avg_star']);
                        }
                    }

                    echo '<div class="col-md-6 d-flex align-items-stretch">';
                    echo '  <div class="food-item">';
                    echo '    <a href="recipe_detail.php?recipe_id=' . htmlspecialchars($recipe_id) . '">';
                    echo '      <img src="' . htmlspecialchars($row["hinh_anh"]) . '" alt="' . htmlspecialchars($row["ten_mon"]) . '" class="food-image" />';
                    echo '    </a>';
                    echo '    <div class="food-box">';
                    echo '      <a href="recipe_detail.php?recipe_id=' . htmlspecialchars($recipe_id) . '">';
                    echo '        <h3>' . htmlspecialchars($row["ten_mon"]) . '</h3>';
                    echo '      </a>';
                    echo '      <p>' . htmlspecialchars($row["mo_ta"]) . '</p>';

                    // Hiển thị sao và heart (nếu có recipe_id)
                    if ($recipe_id) {
                        echo '      <div class="d-flex justify-content-between align-items-center mt-2">';
                        echo '        <div class="rating-stars">';
                        for ($i = 1; $i <= 5; $i++) {
                            $cls = ($i <= $avgStar) ? 'fas' : 'far';
                            echo '<i class="' . $cls . ' fa-star"></i>';
                        }
                        echo '<span class="ms-2">(' . number_format($avgStar, 1) . ')</span>';
                        echo '        </div>';
                        echo '        <div class="heart" data-recipe-id="' . $recipe_id . '"><i class="fa-regular fa-heart"></i></div>';
                        echo '      </div>';
                    }

                    echo '    </div>';
                    echo '  </div>';
                    echo '</div>';
                }
            } else {
                echo '<p class="text-center">Không có món ăn nào.</p>';
            }
            ?>
        </div>
    </section>

  <?php include "footer.php"; ?>
    <div class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            document.querySelectorAll(".heart").forEach((el) => {
                el.addEventListener("click", () => {
                    el.classList.toggle("liked");
                    const icon = el.querySelector("i");
                    icon.classList.toggle("fa-regular");
                    icon.classList.toggle("fa-solid");

                    const recipeId = el.getAttribute("data-recipe-id");

                    fetch("toggle_favorite.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded",
                        },
                        body: `recipe_id=${recipeId}`
                    })
                    .then(res => res.text())
                    .then(response => {
                        alert(response);
                    })
                    .catch(() => {
                        alert("Đã xảy ra lỗi khi thêm vào mục yêu thích.");
                    });
                });
            });
        });

        const backToTop = document.getElementById("backToTop");
        window.onscroll = function () {
            if (document.documentElement.scrollTop > 100) {
                backToTop.style.display = "block";
            } else {
                backToTop.style.display = "none";
            }
        };
        backToTop.onclick = function () {
            window.scrollTo({ top: 0, behavior: "smooth" });
        };
    </script>
    <script src="script.js"></script>
</body>
</html>