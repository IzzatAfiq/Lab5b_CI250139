Lab 5b - PHP & MySQL User Management

A simple web application built with PHP and MySQL (`Lab_5b` database) that covers user registration, login authentication, session protection, and CRUD (Create, Read, Update, Delete) operations on a `users` table[cite: 1, 2, 3, 4].

## Features
- Database Setup: Creates the `Lab_5b` database and `users` table (`matric`, `name`, `password`, `role`)[cite: 1].
- User Registration (`register.php`): Inserts new user records with hashed passwords (`password_hash`) and role selection (`student` / `lecturer`)[cite: 2].
- Login & Session Guard (`login.php`, `logout.php`): Authenticates users with `password_verify` and protects pages so unauthenticated users are redirected to the login page[cite: 2, 3, 4].
- **View, Update & Delete Users (`users.php`, `update.php`, `delete.php`):** Displays registered users and lets logged-in users edit or delete records[cite: 3, 4].

## Project Files
- `db.php` — Database connection to `Lab_5b`[cite: 1]
- `register.php` — Registration form and insert logic[cite: 2]
- `login.php` — Login form and authentication logic[cite: 2, 3]
- `users.php` — User list with Update and Delete actions[cite: 2, 3]
- `update.php` — Edit user name and role
- `delete.php` — Delete user record[cite: 3]
- `logout.php` — End user session

## How to Run Locally (XAMPP)
1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/phpmyadmin` and run the SQL query to create `Lab_5b` and the `users` table[cite: 1].
3. Place the project folder inside `C:\xampp\htdocs\lab_5b`.
4. Open `http://localhost/lab_5b/login.php` (or `register.php`) in your browser[cite: 2, 3].# Lab5_CI250139
