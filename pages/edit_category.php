<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "../config/db.php";

$id = $_GET['id'];
$category = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM categories WHERE id=$id"));

if (isset($_POST['update_category'])) {
    $category_name = $_POST['category_name'];

    mysqli_query($conn, "UPDATE categories SET category_name='$category_name' WHERE id=$id");
    header("Location: categories.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Category</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="categories.php">Categories</a>
</nav>

<div class="container">
    <h2>Edit Category</h2>

    <form method="POST">
        <input type="text" name="category_name" value="<?= $category['category_name'] ?>" required>
        <button name="update_category">Update Category</button>
    </form>
</div>

</body>
</html>
