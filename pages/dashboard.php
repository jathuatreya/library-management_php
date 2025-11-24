<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - LMS</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="books.php">Books</a>
    <a href="members.php">Members</a>
    <a href="categories.php">Categories</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">
    <h2>Welcome to Library Management System</h2>
</div>

</body>
</html>
