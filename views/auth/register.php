<?php require 'views/templates/header.php'; ?>

<div class="card">
    <h2>ReviewFlex</h2>
    
    <div class="form-section">
        <h3>Create a New Account</h3>
        <?php if (!empty($error)): ?>
            <div class="alert err"><?= e($error) ?></div>
        <?php endif; ?>
        
        <form method="post" action="index.php?action=register">
            <div class="form-group">
                <label>Username:</label>
                <input type="text" name="username" value="<?= isset($_POST['username']) ? e($_POST['username']) : '' ?>" placeholder="Your name" required>
            </div>
            
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="<?= isset($_POST['email']) ? e($_POST['email']) : '' ?>" placeholder="Your email" required>
            </div>
            
            <div class="form-group">
                <label>Phone:</label>
                <input type="text" name="phone" value="<?= isset($_POST['phone']) ? e($_POST['phone']) : '' ?>" placeholder="Your phone no." required>
            </div>
            
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" placeholder="Set a password" required>
            </div>
            
            <div class="form-group">
                <label>Confirm Password:</label>
                <input type="password" name="confirm_password" placeholder="Retype the password" required>
            </div>
            
            <button type="submit">Register</button>
        </form>
        
        <p style="margin-top: 20px; text-align: center;">
            Already have an account? <a href="index.php?action=login">Login here</a>
        </p>
    </div>
</div>

<?php require 'views/templates/footer.php'; ?>