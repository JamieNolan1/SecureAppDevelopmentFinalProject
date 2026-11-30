<?php
echo "Registration page";
?>

<Doctsype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register for to-do page</title>
</head>
<body>
    <h1>Register for to-do page</h1>

    <form action ="register.php" method ="post">
        <label for="username">Username</label>
        <br>
        <input type="text" name="username" id="username" required minlength="3" maxlength="30">
        <br> <br>

        <label for="password">Password</label>
        <br>
        <input type="password" name="password" id="password" required minlength="6" maxlength="100">
        <br> <br>

        <button type ="submit">Register</button>

        <p>Already have an account? <a href="login.php">Login here</a></p>
    </form>
</body>
</html>