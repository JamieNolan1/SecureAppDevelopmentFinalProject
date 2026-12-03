<?php
//script to clean up the database to prevent certaim alerts from displaying everytime the page is run
//run by using C:\xampp\php\php.exe cleanup.php in the scripts directory 
$db = new PDO ("sqlite:" . __DIR__ . "/../database/toDoList.db");
 $db->exec("DELETE FROM tasks WHERE description LIKE '%<script>%'"); 
echo "deleted all tasks with <script> in the description";