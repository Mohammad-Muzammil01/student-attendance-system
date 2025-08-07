# 📝 Student Attendance Management System

A simple web-based system built using **HTML**, **CSS**, **JavaScript**, **PHP**, and **MySQL** that allows administrators to manage students and track their daily attendance.

---

## 🚀 Features

- Add new students
- Mark daily attendance (Present/Absent)
- View attendance records
- Clean and simple UI
- Built with core web technologies (no frameworks)

---

## 🛠 Tech Stack

- **Frontend**: HTML, CSS, JavaScript
- **Backend**: PHP
- **Database**: MySQL (via phpMyAdmin)
- **Web Server**: Apache (via XAMPP)

---

## 📂 Folder Structure

student-attendance-system/
├── index.php
├── add_student.php
├── mark_attendance.php
├── view_attendance.php
├── db.php
├── style.css


---

## ⚙️ Setup Instructions

### 1. Prerequisites

- [XAMPP](https://www.apachefriends.org/index.html) installed
- VS Code or any text editor

### 2. Clone or Download

Place the project inside the XAMPP web directory:


### 3. Create Database

- Start Apache and MySQL via XAMPP Control Panel
- Open [phpMyAdmin](http://localhost/phpmyadmin)
- Create a new database:

attendance_db
- Run this SQL to create tables:

```sql
CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100)
);

CREATE TABLE attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT,
  date DATE,
  FOREIGN KEY (student_id) REFERENCES students(id)
);

4. Run the App
Open in your browser:
http://localhost/student-attendance-system/
