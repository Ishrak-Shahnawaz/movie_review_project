<?php
class Movie {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function getAll() {
        $sql = "SELECT m.id, m.name, m.poster, 
                COALESCE(ROUND(AVG(r.rating), 1), 0) AS avg_rating
                FROM movies m
                LEFT JOIN reviews r ON r.movie_id = m.id
                GROUP BY m.id
                ORDER BY m.name";
        
        $result = $this->db->query($sql);
        $movies = [];
        
        while ($row = $result->fetch_assoc()) {
            $movies[] = $row;
        }
        
        return $movies;
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM movies WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public function getFavorites($user_id) {
        $sql = "SELECT m.id, m.name, m.poster, 
                COALESCE(ROUND(AVG(r.rating), 1), 0) AS avg_rating
                FROM movies m
                INNER JOIN user_favorites uf ON uf.movie_id = m.id
                LEFT JOIN reviews r ON r.movie_id = m.id
                WHERE uf.user_id = ?
                GROUP BY m.id
                ORDER BY uf.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $movies = [];
        while ($row = $result->fetch_assoc()) {
            $movies[] = $row;
        }
        
        return $movies;
    }
    
    public function isFavorite($user_id, $movie_id) {
        $stmt = $this->db->prepare("SELECT id FROM user_favorites WHERE user_id = ? AND movie_id = ?");
        $stmt->bind_param("ii", $user_id, $movie_id);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }
    
    public function addFavorite($user_id, $movie_id) {
        $stmt = $this->db->prepare("INSERT INTO user_favorites (user_id, movie_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $user_id, $movie_id);
        return $stmt->execute();
    }
    
    public function removeFavorite($user_id, $movie_id) {
        $stmt = $this->db->prepare("DELETE FROM user_favorites WHERE user_id = ? AND movie_id = ?");
        $stmt->bind_param("ii", $user_id, $movie_id);
        return $stmt->execute();
    }
}
?>