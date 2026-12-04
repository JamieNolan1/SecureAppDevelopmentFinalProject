this is a simple php and SQLite project for the Secure Application Development Modules final project. This project aims to compare the insecure and secure implementations of the same project.

this branch is the main branch, which is the same as rhe secure branch in terms of features.

this project has the following capabilties:

-users can register an account
-users can log in or out of their account
-users can post tasks to their to-do lists
-users can search their to-do lists by keywords
-unsuccessful attempts to connect to the database will create a log 


this version has all the required fixes for the lines highlighted with comments, which state "security fixed" etc

Requirements:
This app requires at least PHP 8.2
a web browser
XAMMP
git or github for version control between branches

the SQLite database should be created automatically when the code runs, but the code to manually create the database has also been left in the upload just in case.

to run this repository locally:
download or clone the repository
open the command terminal in the folder containing "public"

to start the server, input this command:
C:\xampp\php\php.exe -S localhost:3000 -t public

when the server is started, go to 
http://localhost:3000/index.php

This will automatically bring you to the login page

click the "register" button to head to the register page

then, create an account, and log in with said account.

The Application uses two SQLite tables
the users table, which saves user details such as username, email, password etc

and the tasks table, which saves details such as the task name, the user id it is associated with, the task description, and the time of creation of the task.

the passwords in this version of the project are hashed and encyrpted using PHPS password_hash() function, and are checked using password_verify

