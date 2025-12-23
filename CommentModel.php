<?php
class CommentModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getComments($recipeId, $limit, $offset) {
        $sql = "
            SELECT 
                c.id_cmt AS id, 
                c.name, 
                c.comment, 
                c.created_at, 
                COALESCE(cr.rating, 0) AS rating
            FROM comments c
            LEFT JOIN comment_ratings cr ON cr.comment_id = c.id_cmt
            WHERE c.recipe_id = ?
            ORDER BY c.created_at DESC
            LIMIT ? OFFSET ?
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iii", $recipeId, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        $comments = [];
        while ($row = $result->fetch_assoc()) {
            $comments[] = $row;
        }
        $stmt->close();
        return $comments;
    }

    public function addComment($recipeId, $name, $comment, $rating) {
        // Insert comment
        $sql = "INSERT INTO comments (recipe_id, name, comment, created_at) VALUES (?, ?, ?, NOW())";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iss", $recipeId, $name, $comment);
        $stmt->execute();
        $commentId = $stmt->insert_id;
        $stmt->close();

        // Insert rating
        $sql = "INSERT INTO comment_ratings (comment_id, rating) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $commentId, $rating);
        $stmt->execute();
        $stmt->close();

        return $commentId;
    }

    public function deleteComment($id) {
        // Delete ratings first
        $sql = "DELETE FROM comment_ratings WHERE comment_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        // Delete comment
        $sql = "DELETE FROM comments WHERE id_cmt = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $affectedRows = $stmt->affected_rows;
        $stmt->close();

        return $affectedRows > 0;
    }
}
?>
