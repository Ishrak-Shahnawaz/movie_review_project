<?php
class Review {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function getAverageRating($movie_id) {
        $stmt = $this->db->prepare("SELECT COALESCE(ROUND(AVG(rating), 1), 0) FROM reviews WHERE movie_id = ?");
        $stmt->bind_param("i", $movie_id);
        $stmt->execute();
        $stmt->bind_result($avg_rating);
        $stmt->fetch();
        return $avg_rating;
    }
    
    public function getUserRating($user_id, $movie_id) {
        $stmt = $this->db->prepare("SELECT rating FROM reviews WHERE user_id = ? AND movie_id = ?");
        $stmt->bind_param("ii", $user_id, $movie_id);
        $stmt->execute();
        $stmt->bind_result($rating);
        return $stmt->fetch() ? $rating : 0;
    }
    
    public function hasRated($user_id, $movie_id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM reviews WHERE user_id = ? AND movie_id = ?");
        $stmt->bind_param("ii", $user_id, $movie_id);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        return $count > 0;
    }
    
    public function addRating($user_id, $movie_id, $rating) {
        $stmt = $this->db->prepare("INSERT INTO reviews (user_id, movie_id, rating) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $user_id, $movie_id, $rating);
        return $stmt->execute();
    }
    
    public function getComments($movie_id) {
        $stmt = $this->db->prepare("SELECT c.comment, c.created_at, u.username 
                                  FROM comments c
                                  JOIN users u ON u.id = c.user_id
                                  WHERE c.movie_id = ?
                                  ORDER BY c.created_at DESC");
        $stmt->bind_param("i", $movie_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $comments = [];
        while ($row = $result->fetch_assoc()) {
            $comments[] = $row;
        }
        
        return $comments;
    }
    
    public function addComment($user_id, $movie_id, $comment) {
        $stmt = $this->db->prepare("INSERT INTO comments (user_id, movie_id, comment) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $user_id, $movie_id, $comment);
        return $stmt->execute();
    }
}
?>