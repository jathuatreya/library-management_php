<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "../config/db.php";

$id = $_GET['id'];
$member = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM members WHERE id=$id"));

if (isset($_POST['update_member'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "UPDATE members 
            SET name='$name', email='$email', phone='$phone'
            WHERE id=$id";

    mysqli_query($conn, $sql);

    header("Location: members.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Member</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="members.php">Members</a>
</nav>

<div class="container">
    <h2>Edit Member</h2>

    <form method="POST">
        <input type="text" name="name" value="<?= $member['name'] ?>" required>
        <input type="email" name="email" value="<?= $member['email'] ?>" required>
        <input type="text" name="phone" value="<?= $member['phone'] ?>" required>

        <button name="update_member">Update Member</button>
    </form>
</div>

</body>
</html>
