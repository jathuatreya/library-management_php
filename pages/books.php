<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "../config/db.php";
$books = mysqli_query($conn, "SELECT books.*, categories.category_name 
                              FROM books 
                              JOIN categories ON books.category_id = categories.id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Books - LMS</title>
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
    <h2>Books List</h2>
    <a href="add_book.php">
        <button style="margin-bottom:10px;">Add New Book</button>
    </a>

    <table border="1" width="100%" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>Qty</th>
            <th>Actions</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($books)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['title'] ?></td>
            <td><?= $row['author'] ?></td>
            <td><?= $row['category_name'] ?></td>
            <td><?= $row['qty'] ?></td>
            <td>
                <a href="edit_book.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="delete_book.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
