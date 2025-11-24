<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "../config/db.php";

$id = $_GET['id'];

$book = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM books WHERE id=$id"));
$categories = mysqli_query($conn, "SELECT * FROM categories");

if (isset($_POST['update_book'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category_id = $_POST['category_id'];
    $qty = $_POST['qty'];

    $sql = "UPDATE books SET 
            title='$title',
            author='$author',
            category_id='$category_id',
            qty='$qty'
            WHERE id=$id";

    mysqli_query($conn, $sql);

    header("Location: books.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="books.php">Books</a>
</nav>

<div class="container">
    <h2>Edit Book</h2>

    <form method="POST">
        <input type="text" name="title" value="<?= $book['title'] ?>" required>
        <input type="text" name="author" value="<?= $book['author'] ?>" required>

        <select name="category_id">
            <?php while($c = mysqli_fetch_assoc($categories)): ?>
                <option value="<?= $c['id'] ?>" 
                        <?= ($c['id'] == $book['category_id']) ? 'selected' : '' ?>>
                    <?= $c['category_name'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <input type="number" name="qty" value="<?= $book['qty'] ?>" required>

        <button name="update_book">Update Book</button>
    </form>
</div>

</body>
</html>
