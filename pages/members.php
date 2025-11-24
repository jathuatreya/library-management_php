<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "../config/db.php";
$members = mysqli_query($conn, "SELECT * FROM members");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Members - LMS</title>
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
    <h2>Members List</h2>
    <a href="add_member.php">
        <button style="margin-bottom:10px;">Add New Member</button>
    </a>

    <table border="1" width="100%" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>

        <?php while($m = mysqli_fetch_assoc($members)): ?>
        <tr>
            <td><?= $m['id'] ?></td>
            <td><?= $m['name'] ?></td>
            <td><?= $m['email'] ?></td>
            <td><?= $m['phone'] ?></td>
            <td>
                <a href="edit_member.php?id=<?= $m['id'] ?>">Edit</a> |
                <a href="delete_member.php?id=<?= $m['id'] ?>"
                   onclick="return confirm('Delete this member?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
