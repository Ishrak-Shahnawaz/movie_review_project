<?php
require_once 'models/User.php';
require_once 'helpers/helpers.php';

class ProfileController {
    public function index() {
        global $mysqli;
        
        require_login();
        
        $userModel = new User($mysqli);
        $user = $userModel->findById($_SESSION['user_id']);
        
        $message = '';
        $message_type = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $phone = trim($_POST['phone']);
            $new_password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            
            // Validation
            if (empty($username) || empty($phone)) {
                $message = "Please fill in all required fields";
                $message_type = 'err';
            } elseif (!validate_username($username)) {
                $message = "Username can only contain letters and spaces";
                $message_type = 'err';
            } elseif (!validate_phone($phone)) {
                $message = "Please enter a valid phone number";
                $message_type = 'err';
            } elseif (!empty($new_password) && !validate_password($new_password)) {
                $message = "Password must be at least 8 characters long";
                $message_type = 'err';
            } elseif (!empty($new_password) && $new_password !== $confirm_password) {
                $message = "Passwords do not match";
                $message_type = 'err';
            } else {
                $password_to_use = empty($new_password) ? null : $new_password;
                
                if ($userModel->update($_SESSION['user_id'], $username, $phone, $password_to_use)) {
                    $_SESSION['username'] = $username;
                    $message = "Profile updated successfully";
                    $message_type = 'ok';
                    $user = $userModel->findById($_SESSION['user_id']); // Refresh data
                } else {
                    $message = "Error updating profile";
                    $message_type = 'err';
                }
            }
        }
        
        require 'views/profile/index.php';
    }
}
?>