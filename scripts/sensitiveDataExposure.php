<?php
//script to demonstrate sensitive data exposure by exposing user passwords
// run by using C:\xammpp\php\php.exe sensitiveDataExposure.php in the command line when you go to the scripts folder in the FinalProjectApp directory
$db = new PDO ("sqlite:" . __DIR__ . "/../database/toDoList.db");
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

echo str_pad("user_id", 10) . str_pad("username", 20) . str_pad("password_hash", 30) . str_pad("email", 30) . "created_at\n";
echo str_repeat ("-", 60) . "\n";

foreach ($db->query("SELECT * FROM users") as $r) {
    echo str_pad($r["user_id"], 10) . str_pad($r["username"], 20) . str_pad($r["password_hash"], 30) . str_pad($r["email"], 30) . $r["created_at"] . "\n";
}