<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "../config/db.php";

if (isset($_POST['add_member'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO members (name, email, phone)
            VALUES ('$name', '$email', '$phone')";
    mysqli_query($conn, $sql);

    header("Location: members.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Member</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="members.php">Members</a>
</nav>

<div class="container">
    <h2>Add New Member</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Member Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="phone" placeholder="Phone Number" required>

        <button name="add_member">Add Member</button>
    </form>
</div>

</body>
</html>
