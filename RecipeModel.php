<?php
class RecipeModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Lấy tất cả bài viết
    public function getAllRecipes() {
        $sql = "SELECT r.id, r.title, r.description, r.banner_image, r.date_created, 
                m.tieu_de AS mon_tieu_de, m.id_de_muc, mbt.khu_vuc AS region
                FROM recipes r
                LEFT JOIN mon_an m ON r.id = m.recipe_id
                LEFT JOIN mon_an_bac_trung_nam mbt ON r.id = mbt.recipe_id
                WHERE r.hide = 0
                ORDER BY r.date_created DESC";
        $result = $this->conn->query($sql);
        $recipes = [];
        while ($row = $result->fetch_assoc()) {
            $recipes[] = $row;
        }
        return $recipes;
    }

    // Lấy bài viết theo ID
    public function getRecipeById($id) {
        $sql = "SELECT r.id, r.title, r.description, r.banner_image, r.date_created, 
                m.tieu_de, m.mo_ta_ngan, m.id_de_muc, mbt.khu_vuc AS region
                FROM recipes r
                LEFT JOIN mon_an m ON r.id = m.recipe_id
                LEFT JOIN mon_an_bac_trung_nam mbt ON r.id = mbt.recipe_id
                WHERE r.id = ? AND r.hide = 0";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Thêm bài viết
    public function addRecipe($title, $description, $banner_image, $region, $category, $userId) {
        $sql = "INSERT INTO recipes (title, description, banner_image, date_created) 
                VALUES (?, ?, ?, NOW())";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $title, $description, $banner_image);
        $result = $stmt->execute();
        $recipeId = $this->conn->insert_id;

        // Thêm vào mon_an (Trang chủ)
        if ($category == 'home' || $category == 'home_new') {
            $sql = "INSERT INTO mon_an (recipe_id, hinh_anh, tieu_de, mo_ta_ngan, ngay_dang, hide, `order`, xem_them, id_de_muc) 
                    VALUES (?, ?, ?, ?, CURDATE(), 0, 0, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $xemThem = "recipe_detail.php?id=" . $recipeId;
            $idDeMuc = ($category == 'home_new') ? 2 : 1;
            $stmt->bind_param("isssi", $recipeId, $banner_image, $title, $description, $xemThem, $idDeMuc);
            $stmt->execute();
        }

        // Thêm vào mon_an_bac_trung_nam (vùng miền)
        if ($region) {
            $sql = "INSERT INTO mon_an_bac_trung_nam (recipe_id, ten_mon, mo_ta, hinh_anh, khu_vuc, hide, order_index) 
                    VALUES (?, ?, ?, ?, ?, 0, 0)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("issss", $recipeId, $title, $description, $banner_image, $region);
            $stmt->execute();
        }

        return $result;
    }

    // Sửa bài viết
    public function updateRecipe($id, $title, $description, $banner_image, $region, $category) {
        $sql = "UPDATE recipes SET title = ?, description = ?, banner_image = ?, date_updated = NOW() 
                WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssi", $title, $description, $banner_image, $id);
        $result = $stmt->execute();

        // Cập nhật mon_an (Trang chủ)
        if ($category == 'home' || $category == 'home_new') {
            $sql = "INSERT INTO mon_an (recipe_id, hinh_anh, tieu_de, mo_ta_ngan, ngay_dang, hide, `order`, xem_them, id_de_muc) 
                    VALUES (?, ?, ?, ?, CURDATE(), 0, 0, ?, ?) 
                    ON DUPLICATE KEY UPDATE tieu_de = ?, mo_ta_ngan = ?, hinh_anh = ?, id_de_muc = ?";
            $stmt = $this->conn->prepare($sql);
            $xemThem = "recipe_detail.php?id=" . $id;
            $idDeMuc = ($category == 'home_new') ? 2 : 1;
            $stmt->bind_param("issssisssi", $id, $banner_image, $title, $description, $xemThem, $idDeMuc, $title, $description, $banner_image, $idDeMuc);
            $stmt->execute();
        } elseif ($category == 'none' && $this->checkMonAnExists($id)) {
            $sql = "DELETE FROM mon_an WHERE recipe_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
        }

        // Cập nhật mon_an_bac_trung_nam (vùng miền)
        if ($region) {
            $sql = "INSERT INTO mon_an_bac_trung_nam (recipe_id, ten_mon, mo_ta, hinh_anh, khu_vuc, hide, order_index) 
                    VALUES (?, ?, ?, ?, ?, 0, 0) 
                    ON DUPLICATE KEY UPDATE ten_mon = ?, mo_ta = ?, hinh_anh = ?, khu_vuc = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("issssssss", $id, $title, $description, $banner_image, $region, $title, $description, $banner_image, $region);
            $stmt->execute();
        } elseif ($this->checkMonAnBacTrungNamExists($id)) {
            $sql = "DELETE FROM mon_an_bac_trung_nam WHERE recipe_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
        }

        return $result;
    }

    // Kiểm tra tồn tại trong mon_an
    private function checkMonAnExists($id) {
        $sql = "SELECT COUNT(*) FROM mon_an WHERE recipe_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_row()[0];
        return $result > 0;
    }

    // Kiểm tra tồn tại trong mon_an_bac_trung_nam
    private function checkMonAnBacTrungNamExists($id) {
        $sql = "SELECT COUNT(*) FROM mon_an_bac_trung_nam WHERE recipe_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_row()[0];
        return $result > 0;
    }

    // Xóa bài viết
    public function deleteRecipe($id) {
        // Xóa đánh giá bình luận
        $sql = "DELETE cr FROM comment_ratings cr 
                JOIN comments c ON cr.comment_id = c.id_cmt 
                WHERE c.recipe_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        // Xóa bình luận
        $sql = "DELETE FROM comments WHERE recipe_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        // Xóa mon_an
        $sql = "DELETE FROM mon_an WHERE recipe_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        // Xóa mon_an_bac_trung_nam
        $sql = "DELETE FROM mon_an_bac_trung_nam WHERE recipe_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        // Ẩn bài viết
        $sql = "UPDATE recipes SET hide = 1 WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>