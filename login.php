<?php
session_start();
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="log-reg.css">
    <title>Login</title>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <form action="proses_login.php" method="post">
            <h2>LOGIN</h2>
            <input type="email" name="email" placeholder="email"><br><br>

            <input type="password" name="password" placeholder="passsword"><br><br>

            <button type="submit" class="log-reg-btn">Login</button>
        </form>
        </div>
    </div>
</body>
</html>