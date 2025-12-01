# Responsive-Signup-login-web-page


Sure bhai! Here’s the **README** fully in English for your **Signup/Login Web Page**:

---

# Signup/Login Web Page

## Description

This project is a **simple user registration and login system** built using **PHP, MySQL, and HTML**.
Users can enter their **name, email, and password** to signup and login.
The system uses **prepared statements** to ensure basic security.

## Features

* User signup with name, email, and password
* Password stored in the database (for learning purposes; hashing can be added)
* Database connection using MySQLi
* Input validation for empty fields
* Error handling for connection and SQL issues

## Technology Stack

* **Frontend:** HTML, CSS
* **Backend:** PHP
* **Database:** MySQL (XAMPP)

## Setup Instructions

1. Install **XAMPP** and start **Apache** and **MySQL**.
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) and create the database:

```sql
CREATE DATABASE sonudb;
```

3. Create the `users` table:

```sql
CREATE TABLE users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
);
```

4. Copy project files to the `htdocs` folder (e.g., `C:\xampp\htdocs\signup_login`)
5. Open your browser: `http://localhost/signup_login/signup.html`
6. Fill out the form and submit

## Usage

* **Signup:** Enter name, email, and password → Submit
* **Login:** Enter email and password → Submit

## Notes

* Currently, passwords are stored in plain text for learning purposes.
* For production, it is recommended to use **password hashing** (e.g., `password_hash()` in PHP).

---

Agar chaho, mai is README ko **GitHub-ready version** me bana du jisme **badges, screenshot, and live preview section** bhi ho, taaki professional lage.

Chahoge mai wo bana du?
