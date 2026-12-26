<?php
require 'session_config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Learning Resource Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
    <header class="topbar">
        <a class="brand" href="index.php">Student Learning</a>
        <nav class="nav">
            <?php if (isset($_SESSION['username'])): ?>
                <a href="add.php">Add</a>
                <a href="edit.php">Edit</a>
                <a href="delete.php">Delete</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="hero">
        <div class="art" aria-hidden="true">
            <div class="art-bar"></div>
            <div class="art-bars"><span></span><span></span><span></span></div>
            <div class="art-arc"></div>
            <div class="art-dot"></div>
        </div>
        <div>
            <p class="kicker">Full Stack / Workshop 5</p>
            <h1>Student Learning Resource Platform</h1>
            <?php if (isset($_SESSION['username'])): ?>
                <p class="sublink">Signed in as <?= htmlspecialchars($_SESSION['username']) ?></p>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>
