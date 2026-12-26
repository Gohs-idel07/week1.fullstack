<?php
require 'auth_check.php';
require 'connect.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Resource</title>
</head>
<body>
    <h1>Edit Resource</h1>
    <p>Logged in as <?= htmlspecialchars($_SESSION['username']) ?>.</p>
    <a href="index.php">Home</a> | <a href="logout.php">Logout</a>
</body>
</html>
