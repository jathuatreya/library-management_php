<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "../config/db.php";
$categories = mysqli_query($conn, "SELECT * FROM categories");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Categories - LMS</title>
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
    <h2>Categories List</h2>
    <a href="add_category.php">
        <button style="margin-bottom:10px;">Add New Category</button>
    </a>

    <table border="1" width="100%" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Category Name</th>
            <th>Actions</th>
        </tr>

        <?php while($c = mysqli_fetch_assoc($categories)): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= $c['category_name'] ?></td>
            <td>
                <a href="edit_category.php?id=<?= $c['id'] ?>">Edit</a> |
                <a href="delete_category.php?id=<?= $c['id'] ?>"
                   onclick="return confirm('Are you sure to delete?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
