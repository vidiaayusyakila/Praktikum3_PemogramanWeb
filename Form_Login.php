<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - DineSpot</title>
</head>
<body>

<h2>Login DineSpot</h2>
<p>Aplikasi Reservasi Restoran di Bandung</p>

<form method="POST" action="login.php">

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <input type="submit" name="login" value="Login">

</form>

<?php

if(isset($_POST['login'])){

    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);

    echo "<h3>Data Login</h3>";
    echo "Email : " . $email . "<br>";
    echo "Password : " . $password . "<br>";
    
    echo "<br>Login berhasil (simulasi tanpa database).";

}

?>

</body>
</html>