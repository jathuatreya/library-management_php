<?php
include "../config/db.php";

if (isset($_POST['register'])) {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $pass = md5($_POST['password']);

    $sql = "INSERT INTO users (username, email, password)
            VALUES ('$username', '$email', '$pass')";

    mysqli_query($conn, $sql);

    header("Location: login.php?success=1");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - LMS</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/validation.js"></script>
</head>
<body>

<div class="container">
    <h2>Register</h2>

    <form method="POST" onsubmit="return validateRegister()">
        <input id="username" type="text" name="username" placeholder="Enter Username">
        <input id="email" type="email" name="email" placeholder="Enter Email">
        <input id="password" type="password" name="password" placeholder="Enter Password">
        <button name="register">Register</button>
    </form>

</div>

</body>
</html>
