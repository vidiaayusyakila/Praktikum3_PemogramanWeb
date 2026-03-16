<?php
session_start();

if(isset($_POST['login'])){
    $_SESSION['user'] = $_POST['email'];
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login DineSpot</title>
</head>
<body>

<h2>Login DineSpot</h2>
<p>Aplikasi Reservasi Restoran di Bandung</p>

<form method="POST">
    Email <br>
    <input type="email" name="email" required><br><br>

    Password <br>
    <input type="password" name="password" required><br><br>

    <input type="submit" name="login" value="Login">
</form>

</body>
</html>