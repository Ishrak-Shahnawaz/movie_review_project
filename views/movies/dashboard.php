<?php require 'views/templates/header.php'; ?>

<div class="header">
    <h1><?= e($_SESSION['username']) ?></h1>
    <div class="links">
        <a href="index.php?action=dashboard">Home</a>
        <a href="index.php?action=profile">Profile</a>
        <a href="index.php?action=favorites">Favorites</a>
        <a href="index.php?action=logout">Logout</a>
    </div>
</div>

<h2>Movies</h2>

<?php if (empty($movies)): ?>
    <div class="message">
        No movies found. <a href="seed_movies.php">Add sample movies</a>
    </div>
<?php else: ?>
    <div class="movie-grid">
        <?php foreach ($movies as $movie): ?>
            <a href="index.php?action=movie&id=<?= (int)$movie['id'] ?>" class="movie-card">
                <img src="<?= e($movie['poster']) ?>" alt="<?= e($movie['name']) ?>">
                <h3><?= e($movie['name']) ?></h3>
                <div class="rating">
                    Rating: <?= e($movie['avg_rating']) ?>/5
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require 'views/templates/footer.php'; ?>