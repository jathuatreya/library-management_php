<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "../config/db.php";

$categories = mysqli_query($conn, "SELECT * FROM categories");

if (isset($_POST['add_book'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category_id = $_POST['category_id'];
    $qty = $_POST['qty'];

    $sql = "INSERT INTO books (title, author, category_id, qty)
            VALUES ('$title', '$author', '$category_id', '$qty')";
    mysqli_query($conn, $sql);

    header("Location: books.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="books.php">Books</a>
</nav>

<div class="container">
    <h2>Add New Book</h2>

    <form method="POST">
        <input type="text" name="title" placeholder="Book Title" required>
        <input type="text" name="author" placeholder="Author" required>

        <select name="category_id" required>
            <option value="">Select Category</option>
            <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                <option value="<?= $cat['id'] ?>"><?= $cat['category_name'] ?></option>
            <?php endwhile; ?>
        </select>

        <input type="number" name="qty" placeholder="Quantity" required>

        <button name="add_book">Add Book</button>
    </form>
</div>

</body>
</html>
