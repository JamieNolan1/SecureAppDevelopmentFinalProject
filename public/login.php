<?php
echo "Login page";
?>


<Doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login to to-do page</title>
</head>
<body>
    <h1>Login to to-do page</h1>

    <form action ="login.php" method ="post">
        <label for="username">Username</label>
        <br>
        <input type="text" name="username" id="username" required>
        <br> <br>

        <label for="password">Password</label>
        <br>
        <input type="password" name="password" id="password" required>
        <br> <br>

        <button type ="submit">Login</button>

        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </form>
</body>
</html>