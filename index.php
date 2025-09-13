<?php
// index.php - Main entry point
require_once 'config/database.php';
require_once 'helpers/helpers.php';

session_start();

// Get action and ID from URL
$action = $_GET['action'] ?? 'dashboard';
$id = $_GET['id'] ?? 0;

// Route requests
switch ($action) {
    case 'login':
        require 'controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
        break;
        
    case 'register':
        require 'controllers/AuthController.php';
        $controller = new AuthController();
        $controller->register();
        break;
        
    case 'logout':
        require 'controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;
        
    case 'movie':
        require 'controllers/MovieController.php';
        $controller = new MovieController();
        $controller->show($id);
        break;
        
    case 'profile':
        require 'controllers/ProfileController.php';
        $controller = new ProfileController();
        $controller->index();
        break;
        
    case 'favorites':
        require 'controllers/MovieController.php';
        $controller = new MovieController();
        $controller->favorites();
        break;
        
    case 'dashboard':
    default:
        require 'controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;
}
?>