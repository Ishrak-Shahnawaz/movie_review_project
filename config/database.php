<?php
// config/database.php
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "movie_review_db";

// Create database connection
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// Check connection
if ($mysqli->connect_errno) {
    die("Database connection failed");
}

// Set charset
$mysqli->set_charset("utf8mb4");
?>