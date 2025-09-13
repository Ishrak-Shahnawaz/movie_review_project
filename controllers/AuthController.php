<?php
require_once 'models/User.php';
require_once 'helpers/helpers.php';

class AuthController {
    public function login() {
        global $mysqli;
        
        if (is_logged_in()) {
            redirect('index.php?action=dashboard');
        }
        
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = strtolower(trim($_POST['email']));
            $password = $_POST['password'];
            
            if (empty($email) || empty($password)) {
                $error = "Please fill in all fields";
            } else {
                $userModel = new User($mysqli);
                $user = $userModel->findByEmail($email);
                
                if ($user && $password === $user['password']) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    set_flash_message("Welcome back, " . $user['username'] . "!", 'ok');
                    redirect('index.php?action=dashboard');
                } else {
                    $error = "Invalid email or password";
                }
            }
        }
        
        require 'views/auth/login.php';
    }
    
    public function register() {
        global $mysqli;
        
        if (is_logged_in()) {
            redirect('index.php?action=dashboard');
        }
        
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $email = strtolower(trim($_POST['email']));
            $phone = trim($_POST['phone']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            
            // Validation
            if (empty($username) || empty($email) || empty($phone) || empty($password)) {
                $error = "Please fill in all fields";
            } elseif (!validate_username($username)) {
                $error = "Username can only contain letters and spaces";
            } elseif (!validate_email($email)) {
                $error = "Please enter a valid email address";
            } elseif (!validate_phone($phone)) {
                $error = "Please enter a valid phone number (11 digits starting with 01)";
            } elseif (!validate_password($password)) {
                $error = "Password must be at least 8 characters long";
            } elseif ($password !== $confirm_password) {
                $error = "Passwords do not match";
            } else {
                $userModel = new User($mysqli);
                if ($userModel->emailExists($email)) {
                    $error = "Email already exists";
                } else {
                    if ($userModel->create($username, $email, $phone, $password)) {
                        set_flash_message("Registration successful! Please login.", 'ok');
                        redirect('index.php?action=login');
                    } else {
                        $error = "Registration failed. Please try again.";
                    }
                }
            }
        }
        
        require 'views/auth/register.php';
    }
    
    public function logout() {
        session_destroy();
        set_flash_message("You have been logged out successfully", 'ok');
        redirect('index.php?action=login');
    }
}
?>