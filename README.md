The Library Management System is a PHP and MySQL based web application developed to manage library operations efficiently.
It helps administrators manage books, students, issue records, and return records digitally.

Features
Admin Module
Admin Login
Dashboard
Add Books
View Books
Delete Books
Manage Students
Issue Books
Return Books
View Issued Books
Student Module
Student Login
View Available Books
View Issued Books
Return Status
Technologies Used
PHP
MySQL
HTML
CSS
JavaScript
Bootstrap
XAMPP Server
Project Structure
library-management-system/
│
├── admin_login.php
├── student_login.php
├── admin_dashboard.php
├── student_dashboard.php
├── db.php
├── library_management.sql
├── css/
├── images/
└── README.md
Installation Steps
Step 1: Install XAMPP

Download XAMPP:

XAMPP Download

Step 2: Move Project Folder

Copy project folder into:

xampp/htdocs/

Example:

xampp/htdocs/library-management-system
Database Setup
Step 1: Open phpMyAdmin
http://localhost/phpmyadmin
Step 2: Create Database

Create database:

library_management
Step 3: Import SQL File

Import:

library_management.sql
Run Project

Open browser:
Admin Login
http://localhost/library-management/admin_login.php
Username: admin
Password: admin123
Student Login
http://localhost/library-management/user_login.php
Username: student1
Password: 12345
