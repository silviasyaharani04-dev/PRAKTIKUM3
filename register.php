<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Bike Path</title>
</head>
<body>

<h2>Registrasi User 🚴‍♂️</h2>

<form action="proses.php" method="POST">
    Username : <input type="text" name="username"><br><br>
    Password : <input type="password" name="password"><br><br>

    <button type="submit" name="register">Register</button>
</form>

<p>Sudah punya akun? <a href="login.php">Login</a></p>

</body>
</html>