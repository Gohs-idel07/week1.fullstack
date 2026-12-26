<?php
require 'session_config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>
    <h1>Student Learning Resource Platform</h1>
    <?php if (isset($_SESSION['username'])): ?>
        <p>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</p>
        <a href="add.php">Add</a> |
        <a href="edit.php">Edit</a> |
        <a href="delete.php">Delete</a> |
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a> |
        <a href="register.php">Register</a>
    <?php endif; ?>
</body>
</html>
