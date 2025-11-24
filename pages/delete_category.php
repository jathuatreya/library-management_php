<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "../config/db.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM categories WHERE id=$id");

header("Location: categories.php");
?>
