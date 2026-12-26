<?php
require 'auth_check.php';
require 'connect.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Resource</title>
</head>
<body>
    <h1>Delete Resource</h1>
    <p>Logged in as <?= htmlspecialchars($_SESSION['username']) ?>.</p>
    <a href="index.php">Home</a> | <a href="logout.php">Logout</a>
</body>
</html>
