<?php

//load the user session to be cleared
session_start();

//only accept POST requests from the logout form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Method Not Allowed");
}

//clear session variables and destroy the session
session_unset();
session_destroy();

//redict the user to the login page after logout
header("Location: login.php");
exit;