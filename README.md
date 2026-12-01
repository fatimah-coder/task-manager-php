# Task Manager

A PHP and MySQL task management app where each user has their own private tasks.

## Features
- User registration and login (passwords hashed with `password_hash`)
- Session-based authentication
- Add, complete and delete tasks (CRUD)
- Each user sees only their own tasks
- SQL injection protection using PDO prepared statements

## Tech Stack
PHP 8, MySQL, PDO, HTML, CSS

## Setup
1. Install XAMPP and start Apache and MySQL.
2. Copy this folder to `C:\xampp\htdocs\taskmanager`.
3. Open phpMyAdmin, go to the **Import** tab and import `database.sql`.
4. Open `http://localhost/taskmanager/register.php` and create an account.

## Author
Fatima Tu Zahra