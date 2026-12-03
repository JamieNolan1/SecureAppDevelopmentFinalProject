<?php

//make the path to the SQLite database
$path = __DIR__ . "/../database/toDoList.db";

//make the PDO connection to the SQLite database
$path = __DIR__ . "/../database/toDoList.db";

$db = new PDO("sqlite:$path");

//throw an exception if there is an error opening the database
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//return query results as arrays, rather than objects
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

//Enable foreign key constraints for SQLite connections. This is necessary because SQLite does not enforce foreign key constraints by default.
$db->exec("PRAGMA foreign_keys = ON");

//Create the users table if it does not exist already
$db->exec("
    CREATE TABLE IF NOT EXISTS users (
    user_id INT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
);

//Create the tasks table if it does not exist already
$db->exec("
    CREATE TABLE IF NOT EXISTS tasks (
    task_id INT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE CASCADE
    )"
);