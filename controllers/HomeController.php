<?php
require_once 'models/Movie.php';

class HomeController {
    public function index() {
        global $mysqli;
        
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        
        $movieModel = new Movie($mysqli);
        $movies = $movieModel->getAll();
        
        require 'views/movies/dashboard.php';
    }
}
?>