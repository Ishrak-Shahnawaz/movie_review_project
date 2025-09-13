<?php require 'views/templates/header.php'; ?>

<div class="card">
    <h2>ReviewFlex</h2>
    
    <div class="form-section">
        <h3>Login to Your Account</h3>
        <?php if (!empty($error)): ?>
            <div class="alert err"><?= e($error) ?></div>
        <?php endif; ?>
        
        <form method="post" action="index.php?action=login">
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="<?= isset($_POST['email']) ? e($_POST['email']) : '' ?>" placeholder="Your email" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" placeholder="Your password" required>
            </div>
            <button type="submit">Login</button>
        </form>
        
        <p style="margin-top: 20px; text-align: center;">
            Don't have an account? <a href="index.php?action=register">Register here</a>
        </p>
    </div>
</div>

<?php require 'views/templates/footer.php'; ?>