<?php require 'views/templates/header.php'; ?>

<div class="header">
    <h1>Profile</h1>
    <div class="links">
        <a href="index.php?action=dashboard">Home</a>
        <a href="index.php?action=profile">Profile</a>
        <a href="index.php?action=favorites">Favorites</a>
        <a href="index.php?action=logout">Logout</a>
    </div>
</div>

<?php if (!empty($message)): ?>
    <div class="message"><?= e($message) ?></div>
<?php endif; ?>

<form method="post" class="profile-form">
    <div class="form-group">
        <label>Username:</label>
        <input type="text" name="username" value="<?= e($user['username']) ?>" required>
    </div>
    
    <div class="form-group">
        <label>Email:</label>
        <input type="email" value="<?= e($user['email']) ?>" disabled>
        <small>Email cannot be changed</small>
    </div>
    
    <div class="form-group">
        <label>Phone:</label>
        <input type="text" name="phone" value="<?= e($user['phone']) ?>" required>
    </div>
    
    <div class="form-group">
        <label>New Password (leave blank to keep current):</label>
        <input type="password" name="password">
    </div>
    
    <div class="form-group">
        <label>Confirm New Password:</label>
        <input type="password" name="confirm_password">
    </div>
    
    <button type="submit">Save Changes</button>
</form>

<?php require 'views/templates/footer.php'; ?>