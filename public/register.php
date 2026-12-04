<?php

//load the session and database connection
session_start();

require __DIR__ . "/../app/database.php";

$message = "";

//process the registration when the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    //trim the username, email and password
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    //allow 3-30 characters for the username, including numbers or underscores
    if (!preg_match("/^[a-zA-Z0-9_]{3,30}$/", $username)) {
        $message = "Username must be between 3 and 30 characters and can only contain letters, numbers, and underscores.";

        //check if the email is valid
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email address.";

        //check if the password is between 6 and 100 characters
    } elseif (strlen($password) < 6 || strlen($password) > 100) {
        $message = "Password must be between 6 and 100 characters.";
    } else {

    //use a prepared statement to check if the username or email already exists in the database
        $query = $db->prepare("SELECT * FROM users WHERE username = :username OR email = :email");
        $query->execute(["username" => $username, "email" => $email]);

        if ($query->fetch()){
            $message = "That username is taken";
        } else {

        //Secure, store the password as a hash in the database, using password_hash(), which defaults to brypt
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        //use a prepared statement to insert the new user into the database
        $query = $db->prepare(
            "INSERT INTO users (username, email, password_hash) VALUES (:username, :email, :password_hash)"
        );
        
        $query->execute(["username" => $username, "email" => $email, "password_hash" => $passwordHash]);

        header("Location: login.php?registered=1");
        exit();
            
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register for to-do page</title>
</head>
<body>
    <h1>Register for to-do page</h1>
    
    <?php if ($message !== ""): ?>
        <p><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p>
    <?php endif; ?>

    <form action ="register.php" method ="post">
        <label for="username">Username</label>
        <br>
        <input type="text" name="username" id="username" required minlength="3" maxlength="30">
        <br> <br>

        <label for="email">Email</label>
        <br>
        <input type="email" name="email" id="email" required maxlength="100">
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