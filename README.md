# Student Management System

A simple web-based Student Management System developed using PHP and MySQL. This project helps manage student records easily.

## Features

- Add new student records
- View all students
- Edit student details
- Delete student records
- Search students by name or email
- Simple and user-friendly interface

## Technologies Used

- **Frontend:** HTML, CSS
- **Backend:** PHP
- **Database:** MySQL
- **Local Server:** XAMPP
- **Code Editor:** Visual Studio Code

## Project Structure

```text
student-management-system/
│
├── index.php
├── add.php
├── view.php
├── edit.php
├── delete.php
├── search.php
│
├── css/
│   └── style.css
│
└── includes/
    └── db.php
```

## How to Run the Project

1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Copy the project folder into the `htdocs` directory.
4. Open phpMyAdmin.
5. Create a database named `student_management`.
6. Create a table named `students` with these columns:

| Column | Type |
|---|---|
| id | INT, Primary Key, Auto Increment |
| Name | VARCHAR(100) |
| Email | VARCHAR(100) |
| Phone | VARCHAR(20) |
| Course | VARCHAR(100) |

7. Check the database connection settings in `includes/db.php`.
8. Open your browser and visit:

`http://localhost/student-management-system/`

## Author

**Astha Mehta**  
Computer Engineering Student

This project was developed as part of my learning journey in web development using PHP and MySQL.

## Purpose

This project was developed to understand PHP, MySQL database connectivity, and CRUD operations (Create, Read, Update, Delete).
## Project Screenshot

![Student Management System](home-page.png)

