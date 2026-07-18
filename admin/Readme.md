# SkillHub - Online Platform for Self-Paced Short Courses

## Project Overview

SkillHub is a web-based Learning Management System (LMS) developed using PHP and MySQL. The platform enables teachers to create and manage online classes, upload learning materials, create quizzes and assignments, while allowing students to access courses, submit assignments, and participate in quizzes through a user-friendly interface.

The project is designed to simplify online learning by providing an organized platform for course management, communication, and assessment.

---

## Features

### Admin Module

- Manage students
- Manage teachers
- Manage classes
- Manage departments
- Manage school years
- Manage subjects
- Manage feedback questions
- Monitor overall system activities

### Teacher Module

- Teacher authentication
- Create and manage classes
- Add students to classes
- Upload downloadable learning materials
- Create assignments
- Create quizzes
- Manage quiz questions
- Review student submissions
- Update profile and password

### Student Module

- Student authentication
- Access enrolled classes
- View study materials
- Download course resources
- Submit assignments
- Attempt quizzes
- View announcements
- Update profile and password

---

## Project Structure

```
SkillHub/
│
├── admin/
├── db/
│   └── db_skillhub.sql
├── css/
├── js/
├── images/
├── uploads/
├── dashboard_student.php
├── dashboard_teacher.php
├── dbcon.php
├── login.php
├── index.php
└── ...
```

---

## Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- Bootstrap
- Apache (XAMPP)

---

## Database

The project includes a MySQL database.

```
db/
└── db_skillhub.sql
```

Import this SQL file into phpMyAdmin before running the project.

---

## Installation

### 1. Clone Repository

```bash
git clone https://github.com/your-username/SkillHub.git
```

### 2. Move Project

Copy the project folder into your XAMPP `htdocs` directory.

Example:

```
C:\xampp\htdocs\SkillHub
```

### 3. Import Database

- Open phpMyAdmin
- Create a new database
- Import

```
db_skillhub.sql
```

### 4. Configure Database

Update the database credentials inside:

```
dbcon.php
```

### 5. Run the Project

Start:

- Apache
- MySQL

Open:

http://localhost/SkillHub

---

## Learning Objectives

- User Authentication
- Role-Based Access Control
- CRUD Operations
- Course Management
- Assignment Management
- Quiz Management
- File Upload System
- Database Connectivity
- Session Management

---

## License

This project is developed for educational and learning purposes.
