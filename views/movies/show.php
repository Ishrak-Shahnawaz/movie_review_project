<?php require 'views/templates/header.php'; ?>

<div class="header">
    <h1><?= e($movie['name']) ?></h1>
    <div class="links">
        <a href="index.php?action=dashboard">Home</a>
        <a href="index.php?action=profile">Profile</a>
        <a href="index.php?action=favorites">Favorites</a>
        <a href="index.php?action=logout">Logout</a>
    </div>
</div>

<?php if (!empty($_GET['message'])): ?>
    <div class="message"><?= e($_GET['message']) ?></div>
<?php endif; ?>

<div class="movie-details">
    <img src="<?= e($movie['poster']) ?>" alt="<?= e($movie['name']) ?>">
    
    <div class="movie-info">
        <p><strong>Type:</strong> <?= e($movie['type']) ?></p>
        <p><strong>Release Date:</strong> <?= e($movie['release_date']) ?></p>
        <p><strong>Description:</strong> <?= e($movie['description']) ?></p>
        
        <div class="rating-section">
            <h3>Average Rating: <?= e($avg_rating) ?>/5</h3>
            
            <?php if ($user_rated): ?>
                <p>Your rating: <?= e($user_rating) ?>/5</p>
                <div class="user-rating-display">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <?php if ($i <= $user_rating): ?>
                            <i class="fas fa-star" style="color: #e50914;"></i>
                        <?php else: ?>
                            <i class="far fa-star" style="color: #666;"></i>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
            <?php else: ?>
                <form method="post" id="ratingForm">
                    <label>Rate this movie:</label>
                    <div class="star-rating">
                        <i class="far fa-star" data-rating="1"></i>
                        <i class="far fa-star" data-rating="2"></i>
                        <i class="far fa-star" data-rating="3"></i>
                        <i class="far fa-star" data-rating="4"></i>
                        <i class="far fa-star" data-rating="5"></i>
                    </div>
                    <input type="hidden" name="rating" id="selectedRating" value="0" required>
                    <button type="submit" name="rate" id="submitRatingBtn" disabled>Submit Rating</button>
                </form>
            <?php endif; ?>
        </div>

        <div class="favorite-section" style="margin-top: 20px;">
            <form method="post">
                <button type="submit" name="favorite_toggle" style="background-color: <?= $is_favorite ? '#e74c3c' : '#3498db' ?>;">
                    <?= $is_favorite ? '❤️ Remove from Favorites' : '☆ Add to Favorites' ?>
                </button>
            </form>
        </div>
    </div>
</div>

<div class="comments-section">
    <h2>Comments</h2>
    
    <form method="post" class="comment-form">
        <textarea name="comment_text" placeholder="Write your comment..." required></textarea>
        <button type="submit" name="comment">Add Comment</button>
    </form>
    
    <?php if (empty($comments)): ?>
        <p>No comments yet.</p>
    <?php else: ?>
        <?php foreach ($comments as $comment): ?>
            <div class="comment">
                <strong><?= e($comment['username']) ?></strong>
                <span><?= e($comment['created_at']) ?></span>
                <p><?= e($comment['comment']) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const starContainer = document.querySelector('.star-rating');
    if (!starContainer) return;
    
    const stars = document.querySelectorAll('.star-rating .fa-star');
    const selectedRatingInput = document.getElementById('selectedRating');
    const submitBtn = document.getElementById('submitRatingBtn');
    
    if (stars.length > 0) {
        stars.forEach(star => {
            star.addEventListener('mouseover', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                resetStars();
                highlightStars(rating);
            });
            
            star.addEventListener('mouseout', function() {
                resetStars();
                highlightStars(parseInt(selectedRatingInput.value));
            });
            
            star.addEventListener('click', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                selectedRatingInput.value = rating;
                submitBtn.disabled = false;
                highlightStars(rating);
            });
        });
    }
    
    function resetStars() {
        stars.forEach(star => {
            star.classList.remove('fas');
            star.classList.add('far');
            star.style.color = '#666';
        });
    }
    
    function highlightStars(rating) {
        for (let i = 0; i < rating; i++) {
            if (stars[i]) {
                stars[i].classList.remove('far');
                stars[i].classList.add('fas');
                stars[i].style.color = '#e50914';
            }
        }
    }
});
</script>

<?php require 'views/templates/footer.php'; ?>