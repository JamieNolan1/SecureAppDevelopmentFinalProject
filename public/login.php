<?php
//start the users session
session_start();

//load the database connection
require __DIR__ . "/../app/database.php";

$message = "";



//check the login details when the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    //use a prepared statement to select the user from the database
    $query = $db->prepare(
        "SELECT user_id, username, password_hash FROM users WHERE username = :username"  
        );

    $query->execute([":username" => $username]);

    $user = $query->fetch();

    //secure, compare the provided password with the hashed password
    if ($user && password_verify($password, $user["password_hash"])) {
        //replace the session id to prevent session fixation attacks
        session_regenerate_id(true);

        //store all user details so the other pages can use them
        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["username"] = $user["username"];

        header("Location: index.php");
        exit();
         } else {
        //show the same error message for both invalid username and password to prevent user enumeration attacks
        $message = "Invalid username or password.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login to to-do page</title>
</head>
<body>
    <h1>Login to to-do page</h1>

    <?php if (isset($_GET['registered'])): ?>
        <p style="color: green;">Account created. You can now log in.</p>
    <?php endif; ?>

    <?php if ($message !== ""): ?>
        <p style="color: red;"><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p>
    <?php endif; ?>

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