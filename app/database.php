<?php

//make the path to the SQLite database
$path = __DIR__ . "/../database/toDoList.db";

$db = new PDO("sqlite:$path");



//throw an exception if there is an error opening the database
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//return query results as arrays, rather than objects
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

//catch any uncaught exceptions and log them to a file, while displaying a generic error message to the user
set_exception_handler(function ($e) {

//log the error to a file, so that it can be reviewed later
    error_log($e->getMessage(), 3, __DIR__ . "/../logs/error.log");

    //display a generic error message to the user
    http_response_code(500);
    echo "An error occurred. Please try again later.";
    exit();
});

//Enable foreign key constraints for SQLite connections. This is necessary because SQLite does not enforce foreign key constraints by default.
$db->exec("PRAGMA foreign_keys = ON");

//Create the users table if it does not exist already
$db->exec("
    CREATE TABLE IF NOT EXISTS users (
    user_id INTEGER PRIMARY KEY AUTOINCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
);

//Create the tasks table if it does not exist already
$db->exec("
    CREATE TABLE IF NOT EXISTS tasks (
    task_id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
    )"
);