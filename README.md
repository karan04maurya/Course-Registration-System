# Course Registration System

A complete, professional, production-style Course Registration System for a BCA college project.
Developed by: **Karan Maurya**

**Live Demo:** [https://courseregistration.infinityfreeapp.com/index.php](https://courseregistration.infinityfreeapp.com/index.php)

## 1. Project Overview
This web-based system allows students to register securely, browse available courses, check real-time seat availability, and manage their course registrations. The administrative panel provides full control over courses, students, registrations, and analytics.

## 2. Features
**Student Features:**
* Secure Authentication (Login/Register)
* Student Dashboard
* Profile Management
* Browse and Search Courses
* Real-time Seat Availability Tracking
* Course Registration and Dropping
* Registration History

**Admin Features:**
* Secure Admin Login
* Admin Dashboard with Statistics
* Manage Students (View/Search/Filter)
* Manage Courses (Add/Edit/Delete)
* Capacity Management
* Manage Registrations
* Generate Reports and Analytics

## 3. Technology Stack
* **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5, Font Awesome, Google Fonts
* **Backend:** Core PHP (PHP 8+)
* **Database:** MySQL
* **Security:** PDO Prepared Statements, bcrypt Password Hashing, Session Management
* **Server:** Apache (XAMPP)

## 4. Requirements
* XAMPP Server (PHP 8.0 or higher recommended)
* MySQL Database (via phpMyAdmin)
* Modern Web Browser

## 5. Installation & Setup
1. **Install XAMPP:** Ensure Apache and MySQL are running.
2. **Move Project:** Place the `CourseRegistrationSystem` folder inside your `C:\xampp\htdocs\` directory.
3. **Database Setup:**
   * Open `http://localhost/phpmyadmin/`
   * Import the `database/database.sql` file. This will automatically create the database `course_registration_system`, necessary tables, and sample data.
4. **Configuration:** 
   * If your MySQL root password is NOT empty, open `config/database.php` and update the database credentials.
5. **Run the Project:**
   * Open your browser and go to: `http://localhost/CourseRegistrationSystem/`

## 6. Demo Credentials
If you imported the `database.sql` file, you can log in using:

**Admin Account:**
* **Email:** admin@example.com
* **Password:** Admin@123

**Student Account:**
* **Email:** student@example.com
* **Password:** Student@123

*(Note: Passwords are securely hashed in the database using bcrypt `password_hash()`)*

## 7. Project Structure
```text
CourseRegistrationSystem/
├── index.php                 # Landing Page
├── login.php                 # Secure Login
├── register.php              # Student Registration
├── logout.php                # Secure Logout
│
├── student/                  # Student Module
│   ├── dashboard.php         # Student Dashboard
│   ├── profile.php           # Update Profile
│   ├── courses.php           # Browse/Filter Courses
│   ├── course-details.php    # Detailed Course View
│   ├── register-course.php   # Registration Logic
│   ├── drop-course.php       # Drop Course Logic
│   ├── my-courses.php        # Active Registrations
│   └── registration-history.php # Registration Logs
│
├── admin/                    # Admin Module
│   ├── dashboard.php         # Admin Analytics
│   ├── students.php          # Manage Students
│   ├── courses.php           # Manage Courses
│   ├── add-course.php        # Add New Course
│   ├── edit-course.php       # Edit Existing Course
│   ├── delete-course.php     # Remove Course
│   ├── registrations.php     # View All Registrations
│   ├── reports.php           # Detailed Statistics
│   └── profile.php           # Update Admin Profile
│
├── config/
│   └── database.php          # PDO Database Connection
│
├── includes/
│   ├── auth.php              # Authentication/Authorization Logic
│   ├── functions.php         # Reusable Helper Functions
│   ├── header.php            # HTML Header & CSS Links
│   ├── footer.php            # HTML Footer & JS Links
│   └── navbar.php            # Responsive Navigation Bar
│
├── css/
│   └── style.css             # Custom UI Styles
│
├── js/
│   └── script.js             # Client-side Logic & Interactions
│
└── database/
    └── database.sql          # Database Schema & Seed Data
```

## 8. Security Implementation
* **SQL Injection Prevention:** 100% usage of PDO prepared statements for database queries.
* **Password Security:** Passwords are hashed using the robust bcrypt algorithm before storage.
* **XSS Prevention:** Output escaping using `htmlspecialchars()` for user-generated content.
* **Session Management:** Secure sessions with role-based access control (Student vs Admin).
* **Data Integrity:** Database foreign key constraints (`ON DELETE CASCADE`) and unique indexes prevent invalid data states (e.g. duplicate course registrations).

## 9. Future Improvements (Scope)
* Email notifications for registration success/failure.
* Advanced Analytics Dashboard using Chart.js.
* Waitlisting functionality for full courses.
* Downloadable PDF reports for Admin and Student schedules.

---
**© Karan Maurya** - Developed as a BCA Academic Project.
