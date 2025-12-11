<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <div class="container">
        <div class="log-reg-form">
            <form action="register.php" method="POST" enctype="multipart/form-data">
                <label for="">Username: </label>
                <input type="text" name="username" id="">

                <label for="">Email: </label>
                <input type="email" name="email" id="">

                <label for="">Password: </label>
                <input type="password" name="password" id="">

                <label for="">Profile: </label>
                <input type="file" name="profile" id="">

                <button type="submit">Register</button>
            </form>
        </div>
    </div>
</body>
</html>