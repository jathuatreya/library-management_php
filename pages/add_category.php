<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "../config/db.php";

if (isset($_POST['add_category'])) {
    $category_name = $_POST['category_name'];

    mysqli_query($conn, "INSERT INTO categories (category_name) VALUES ('$category_name')");
    header("Location: categories.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Category</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="categories.php">Categories</a>
</nav>

<div class="container">
    <h2>Add New Category</h2>

    <form method="POST">
        <input type="text" name="category_name" placeholder="Category Name" required>
        <button name="add_category">Add Category</button>
    </form>
</div>

</body>
</html>
