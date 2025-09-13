<?php
// helpers/helpers.php

// Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Redirect to login if not logged in
function require_login() {
    if (!is_logged_in()) {
        header("Location: index.php?action=login");
        exit;
    }
}

// Make text safe for HTML output
function e($str) {
    return htmlspecialchars($str ?? "", ENT_QUOTES, 'UTF-8');
}

// Redirect to a page
function redirect($path) {
    header("Location: " . $path);
    exit;
}

// Check if username is valid (letters and spaces only)
function validate_username($username) {
    return preg_match('/^[A-Za-z\s]+$/', $username);
}

// Check if email is valid
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Check if phone is valid (11 digits, starts with 01)
function validate_phone($phone) {
    return preg_match('/^01[0-9]{9}$/', $phone);
}

// Check if password is strong enough
function validate_password($password) {
    return strlen($password) >= 8;
}

// Set flash message
function set_flash_message($message, $type = 'ok') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
}

// Get flash message
function get_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'ok';
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}
?>