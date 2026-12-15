
-- Course Registration System
-- InfinityFree Hosting Database Setup

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') DEFAULT 'student',
    semester INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL UNIQUE,
    course_name VARCHAR(255) NOT NULL,
    description TEXT,
    credits INT NOT NULL,
    semester INT NOT NULL,
    instructor VARCHAR(100),
    capacity INT NOT NULL,
    available_seats INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('registered', 'dropped', 'waitlisted')
        DEFAULT 'registered',
    FOREIGN KEY (student_id) REFERENCES users(id)
        ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id)
        ON DELETE CASCADE,
    UNIQUE KEY unique_registration (student_id, course_id)
);

INSERT IGNORE INTO users
(name, email, password, role)
VALUES
('System Admin', 'admin@example.com',
'$2y$10$w19Bw4x6tq7B1jBv4nZ1buiIeYt1fJ.9M/N0S5P4E.V.nOa72zI0e',
'admin');

INSERT IGNORE INTO users
(name, email, password, role, semester)
VALUES
('Karan Maurya', 'student@example.com',
'$2y$10$1b2g.531/V8H.Hh5y1Y3Eudq/l74uA.l.lOa72zI0eE/V1Z8e0Y2W',
'student', 4),
('John Doe', 'john@example.com',
'$2y$10$1b2g.531/V8H.Hh5y1Y3Eudq/l74uA.l.lOa72zI0eE/V1Z8e0Y2W',
'student', 3);

INSERT IGNORE INTO courses
(course_code, course_name, description, credits,
semester, instructor, capacity, available_seats)
VALUES
('BCA101', 'Introduction to Programming',
'Learn basics of programming using C.', 4, 1, 'Prof. Smith', 60, 60),
('BCA202', 'Data Structures',
'Advanced data structures and algorithms.', 4, 2, 'Dr. Allen', 50, 49),
('BCA303', 'Database Management Systems',
'Relational database concepts and SQL.', 4, 3, 'Prof. Johnson', 40, 40),
('BCA404', 'Web Technologies',
'HTML, CSS, JS, and PHP basics.', 3, 4, 'Mr. Davis', 50, 50),
('BCA505', 'Software Engineering',
'Software development life cycles.', 3, 5, 'Dr. Wilson', 45, 45);

INSERT IGNORE INTO registrations
(student_id, course_id, status)
VALUES (2, 2, 'registered');
