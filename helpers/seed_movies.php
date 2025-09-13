<?php
// seed_movies.php
require_once 'config/database.php';

// Sample movies data
$movies = [
    [
        'name' => 'Toofan',
        'poster' => 'assets/posters/toofan.jpg',
        'description' => 'Action thriller movie starring Shakib Khan. A high-octane action film with intense sequences.',
        'type' => 'Action',
        'release_date' => '2024-03-15'
    ],
    [
        'name' => 'Jongli',
        'poster' => 'assets/posters/jongli.jpg',
        'description' => 'Adventure comedy film featuring Siam Ahmed. A wild jungle adventure with comedic moments.',
        'type' => 'Comedy',
        'release_date' => '2024-04-20'
    ],
    [
        'name' => 'Daagi',
        'poster' => 'assets/posters/daagi.jpg',
        'description' => 'Romantic drama story with Afran Nisho. A heartwarming tale of love and relationships.',
        'type' => 'Romance',
        'release_date' => '2024-05-10'
    ],
    [
        'name' => 'Chokkor 302',
        'poster' => 'assets/posters/chokkor302.jpg',
        'description' => 'Mystery thriller that keeps you guessing. A psychological thriller with unexpected twists.',
        'type' => 'Thriller',
        'release_date' => '2024-06-05'
    ],
    [
        'name' => 'Insaaf',
        'poster' => 'assets/posters/insaaf.jpg',
        'description' => 'Courtroom drama about justice and truth. A powerful legal drama based on true events.',
        'type' => 'Drama',
        'release_date' => '2024-07-12'
    ],
    [
        'name' => 'Priyo Maloti',
        'poster' => 'assets/posters/priyomaloti.jpg',
        'description' => 'Family relationship story with Mehazabien Chowdhury. A family drama about bonds and sacrifices.',
        'type' => 'Family',
        'release_date' => '2024-08-18'
    ],
    [
        'name' => 'Utshob',
        'poster' => 'assets/posters/utshob.jpg',
        'description' => 'Cultural festival movie celebrating traditions. A colorful celebration of Bangladeshi culture.',
        'type' => 'Cultural',
        'release_date' => '2024-09-22'
    ],
    [
        'name' => 'Debi',
        'poster' => 'assets/posters/debi.jpg',
        'description' => 'Supernatural horror film with eerie moments. A spine-chilling horror story based on folklore.',
        'type' => 'Horror',
        'release_date' => '2024-10-30'
    ],
    [
        'name' => 'Tandav',
        'poster' => 'assets/posters/tandav.jpg',
        'description' => 'Political drama about power and corruption. A intense political thriller with strong performances.',
        'type' => 'Political',
        'release_date' => '2024-11-15'
    ],
    [
        'name' => 'Borbaad',
        'poster' => 'assets/posters/borbaad.jpg',
        'description' => 'Action drama film starring Shakib Khan. A story of revenge and redemption with action sequences.',
        'type' => 'Action',
        'release_date' => '2024-12-20'
    ]
];

// Clear existing movies
$mysqli->query("DELETE FROM movies");
$mysqli->query("ALTER TABLE movies AUTO_INCREMENT = 1");

// Insert new movies
$success_count = 0;
foreach ($movies as $movie) {
    $stmt = $mysqli->prepare("INSERT INTO movies (name, poster, description, type, release_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $movie['name'], $movie['poster'], $movie['description'], $movie['type'], $movie['release_date']);
    
    if ($stmt->execute()) {
        $success_count++;
    } else {
        echo "Error inserting movie: " . $movie['name'] . " - " . $stmt->error . "<br>";
    }
    $stmt->close();
}

echo "<h2>Movie Seeding Complete!</h2>";
echo "<p>Successfully inserted $success_count out of " . count($movies) . " movies.</p>";
echo "<p><a href='index.php?action=login'>Go to Login Page</a></p>";

// Close connection
$mysqli->close();
?>