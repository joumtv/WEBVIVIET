<?php
include "connect.php";
include "navbar.php";


$sqlBanner = "SELECT * FROM banner WHERE khu_vuc = 'Bac' LIMIT 1";
$resultBanner = $conn->query($sqlBanner);
if ($resultBanner && $resultBanner->num_rows > 0) {
    $bannerData = $resultBanner->fetch_assoc();
    $banner_image = $bannerData["banner_image"];
    $banner_title = $bannerData["banner_title"];
    $banner_desc = $bannerData["banner_desc"];
    $banner_poem = $bannerData["banner_poem"];
} else {
    $banner_image = "assets/HinhbannerBac.jpg";
    $banner_title = "HƯƠNG VỊ MIỀN BẮC";
    $banner_desc = "Ẩm thực miền Bắc mang nét tinh tế và thanh tao
          hương thơm dịu ngọt sớm trưa mặn mà.<br />
          Món ăn đậm nét quê nhà,<br />
          Tinh tế, thanh nhã, đậm đà tình thân.<br />
          Nước trong, vị ngọt, thanh thanh,<br />
          Đậm đà vừa đủ, chân thành dễ thương.<br />
          Gia vị nêm nếm vấn vương,<br />
          Hòa cùng đất mẹ, yêu thương trọn đầy.<br />
          Mùa nào thức ấy trong tay,<br />
          Dẻo thơm hạt gạo, nồng say men nồng.<br />
          Ngồi bên mâm cỗ sum vầy,<br />";
    $banner_poem = "Miền Bắc gió nhẹ dông đưa,<br />
          ương thơm dịu ngọt sớm trưa mặn mà.<br />
          Món ăn đậm nét quê nhà,<br />
          Tinh tế, thanh nhã, đậm đà tình thân.<br />
          Nước trong, vị ngọt, thanh thanh,<br />
          Đậm đà vừa đủ, chân thành dễ thương.<br />
          Gia vị nêm nếm vấn vương,<br />
          Hòa cùng đất mẹ, yêu thương trọn đầy.<br />
          Mùa nào thức ấy trong tay,<br />
          Dẻo thơm hạt gạo, nồng say men nồng.<br />
          Ngồi bên mâm cỗ sum vầy,<br />
          Hương thơm dịu ngọt sớm trưa mặn mà...";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ẩm Thực Miền Bắc</title>
    <link rel="icon" href="AmThucLogo.jpg" type="image/jpg" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Abyssinica+SIL&display=swap" />
    <link rel="stylesheet" href="TrangDauBac.css" />
    <style>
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
        /* Xóa dấu gạch chân và màu xanh mặc định của thẻ <a> */
        .food-item a {
            text-decoration: none;
            color: inherit;
        }
    </style>
</head>


<body>
    <header class="banner-section text-center">
        <img src="<?php echo $banner_image; ?>" alt="Banner Miền Bắc" class="banner-image" />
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
            // 1) Lấy danh sách món Bắc
            $sql = "SELECT 
                        m.*, 
                        r.id AS rid
                    FROM mon_an_bac_trung_nam m
                    LEFT JOIN recipes r 
                        ON m.recipe_id = r.id
                    WHERE m.khu_vuc = 'Bac' AND m.hide = 0";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $recipe_id = $row['rid'];

                    // 2) Tính trung bình sao (nếu có recipe_id)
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

                    // 3) Xuất HTML
                    echo '<div class="col-md-6 d-flex align-items-stretch">';
                    echo '  <div class="food-item">';
                    echo '    <a href="recipe_detail.php?recipe_id=' . htmlspecialchars($recipe_id) . '">';
                    echo '      <img src="' . htmlspecialchars($row['hinh_anh']) . '" alt="' . htmlspecialchars($row['ten_mon']) . '" class="food-image" />';
                    echo '    </a>';
                    echo '    <div class="food-box">';
                    echo '      <a href="recipe_detail.php?recipe_id=' . htmlspecialchars($recipe_id) . '">';
                    echo '        <h3>' . htmlspecialchars($row['ten_mon']) . '</h3>';
                    echo '      </a>';
                    echo '      <p>' . htmlspecialchars($row['mo_ta']) . '</p>';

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
</body>
</html>