<?php
require_once 'models/Movie.php';
require_once 'models/Review.php';

class MovieController {
    public function show($movie_id) {
        global $mysqli;
        
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        
        $movieModel = new Movie($mysqli);
        $reviewModel = new Review($mysqli);
        
        $movie = $movieModel->getById($movie_id);
        if (!$movie) {
            header("Location: index.php?action=dashboard");
            exit;
        }
        
        // Handle form submissions
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['rate'])) {
                $rating = (int)$_POST['rating'];
                if ($rating >= 1 && $rating <= 5) {
                    $reviewModel->addRating($_SESSION['user_id'], $movie_id, $rating);
                }
            }
            elseif (isset($_POST['comment'])) {
                $comment = trim($_POST['comment_text']);
                if (!empty($comment)) {
                    $reviewModel->addComment($_SESSION['user_id'], $movie_id, $comment);
                }
            }
            elseif (isset($_POST['favorite_toggle'])) {
                if ($movieModel->isFavorite($_SESSION['user_id'], $movie_id)) {
                    $movieModel->removeFavorite($_SESSION['user_id'], $movie_id);
                } else {
                    $movieModel->addFavorite($_SESSION['user_id'], $movie_id);
                }
            }
            
            header("Location: index.php?action=movie&id=$movie_id");
            exit;
        }
        
        $avg_rating = $reviewModel->getAverageRating($movie_id);
        $user_rating = $reviewModel->getUserRating($_SESSION['user_id'], $movie_id);
        $user_rated = $reviewModel->hasRated($_SESSION['user_id'], $movie_id);
        $is_favorite = $movieModel->isFavorite($_SESSION['user_id'], $movie_id);
        $comments = $reviewModel->getComments($movie_id);
        
        require 'views/movies/show.php';
    }
    
    public function favorites() {
        global $mysqli;
        
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        
        $movieModel = new Movie($mysqli);
        $favorites = $movieModel->getFavorites($_SESSION['user_id']);
        
        require 'views/movies/favorites.php';
    }
}
?>