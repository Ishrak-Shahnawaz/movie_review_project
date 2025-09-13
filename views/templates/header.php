<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Movie Review - ReviewFlex</title>
    <link rel="stylesheet" href="assets/css/new.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <?php
        // Display flash messages
        $flash = get_flash_message();
        if ($flash): ?>
            <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>