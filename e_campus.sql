-- E-Campus Database
-- Import this file in phpMyAdmin.

CREATE DATABASE IF NOT EXISTS e_campus
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE e_campus;

DROP TABLE IF EXISTS marks;
DROP TABLE IF EXISTS attendance;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS faculty;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS notices;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE courses (
    course_id INT PRIMARY KEY AUTO_INCREMENT,
    course_name VARCHAR(50) NOT NULL UNIQUE,
    total_semesters INT NOT NULL DEFAULT 6
) ENGINE=InnoDB;

CREATE TABLE students (
    student_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL UNIQUE,
    roll_no VARCHAR(20) NOT NULL,
    student_name VARCHAR(50) NOT NULL,
    email VARCHAR(80),
    mobile VARCHAR(15),
    course_id INT,
    semester INT,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE SET NULL,
    UNIQUE (course_id, roll_no)
) ENGINE=InnoDB;

CREATE TABLE faculty (
    faculty_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL UNIQUE,
    faculty_name VARCHAR(50) NOT NULL,
    email VARCHAR(80),
    mobile VARCHAR(15),
    department VARCHAR(30),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE subjects (
    subject_id INT PRIMARY KEY AUTO_INCREMENT,
    subject_code VARCHAR(20) NOT NULL UNIQUE,
    subject_name VARCHAR(50) NOT NULL,
    course_id INT,
    semester INT,
    faculty_id INT,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
    FOREIGN KEY (faculty_id) REFERENCES faculty(faculty_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE attendance (
    attendance_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status VARCHAR(10) NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(subject_id) ON DELETE CASCADE,
    UNIQUE (student_id, subject_id, attendance_date)
) ENGINE=InnoDB;

CREATE TABLE marks (
    mark_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    exam_type VARCHAR(20) NOT NULL,
    marks_obtained INT NOT NULL,
    total_marks INT NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(subject_id) ON DELETE CASCADE,
    UNIQUE (student_id, subject_id, exam_type)
) ENGINE=InnoDB;

CREATE TABLE notices (
    notice_id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    notice_date DATE NOT NULL
) ENGINE=InnoDB;

-- ============================================================
-- Demo Accounts (Username: UPPERCASE, Password: lowercase, hashed)
-- Admin   : ADMIN / demo123
-- Faculty : FAC2601 / fac2601, FAC2602 / fac2602, ...
-- Student : MCA2601 / mca2601, BCA2601 / bca2601, BTECH2601 / btech2601, ...
-- ============================================================

INSERT INTO users (user_id, username, password, role) VALUES
(1, 'ADMIN', '$2y$10$VSccfx0mH/oMJd9bQmf6BeVtqKka0H9Cfp5n1VBjYAcQU6p32FESm', 'admin'),
(2, 'FAC2601', '$2y$10$QsLZ8IPqSRFqnYELOULhPO9Pu/lM86og/acTUFFc1i0DWq./ni4ym', 'faculty'),
(3, 'FAC2602', '$2y$10$r30TSAecr6owbf2QAkMdouRjISNwD85ZCKVmex63IKfp2oZOtV7e.', 'faculty'),
(4, 'FAC2603', '$2y$10$sCmzPy/RRICqJVHPBRc.3eOdmoCqjZ4vvDX6FtYH1EeMrMBf2ctM6', 'faculty'),
(5, 'FAC2604', '$2y$10$d.aVrmxbMMOU9N7TaHI3huXSHVWkquq1znnLvffhVmFQ8ut7BkU4a', 'faculty'),
(6, 'MCA2601', '$2y$10$UQ02i5GrFpwESfaRUWjKi.FYXZGeX8rPeop5rvAur2mx66AzxtLsG', 'student'),
(7, 'MCA2602', '$2y$10$wzjvFT.TzqczI46JVPsKc.oQGtUrVYJdcOFdHn2Fse7FEr5RutFTq', 'student'),
(8, 'MCA2603', '$2y$10$Ia8Ml6pHbboULWWMhY2hN.A5ZOHMLczRgcAK24h/Ta.pkGT.uFfgG', 'student'),
(9, 'MCA2604', '$2y$10$.gTkisQLcNcfpbYz5Tg18OnRZw40CwpKTCFozir963C6FVLuTvI9y', 'student'),
(10, 'BCA2601', '$2y$10$rD74nGRNWxPPX6tYQgqXmupZTNnvTL7cUVYYMcBEJLlB9U.DPxt7S', 'student'),
(11, 'BCA2602', '$2y$10$064.InrymQ5P5MKPYD3rVO8Nag/wOak0dvi6AhCU8zBWpmJ3jz4bm', 'student'),
(12, 'BTECH2601', '$2y$10$0XDmH7WhQmXv2PZT2LbQ8ebPtsUE4FzhDnrfGpNdjFJOnE1XzHyAC', 'student'),
(13, 'BTECH2602', '$2y$10$0Qemz2oZzYyv95EoA1z8yuEk./8B.M44l7k7FrgfR9zh1ibT5CR5u', 'student');

INSERT INTO courses (course_id, course_name, total_semesters) VALUES
(1, 'MCA', 4),
(2, 'BCA', 6),
(3, 'B.Tech', 8);

INSERT INTO faculty (faculty_id, user_id, faculty_name, email, mobile, department) VALUES
(1, 2, 'Dr. Rajesh Sharma', 'rajesh@ecampus.com', '9876543210', 'Computer Science'),
(2, 3, 'Prof. Anita Verma', 'anita@ecampus.com', '9876543211', 'Computer Science'),
(3, 4, 'Prof. Suresh Nair', 'suresh@ecampus.com', '9876543212', 'Information Technology'),
(4, 5, 'Dr. Meena Patel', 'meena@ecampus.com', '9876543213', 'Engineering');

INSERT INTO students (student_id, user_id, roll_no, student_name, email, mobile, course_id, semester) VALUES
(1, 6, '1', 'Amit Kumar', 'amit@ecampus.com', '9123456701', 1, 1),
(2, 7, '2', 'Priya Singh', 'priya@ecampus.com', '9123456702', 1, 1),
(3, 8, '3', 'Rahul Das', 'rahul@ecampus.com', '9123456703', 1, 1),
(4, 9, '4', 'Sneha Mishra', 'sneha@ecampus.com', '9123456704', 1, 1),
(5, 10, '1', 'Rohan Gupta', 'rohan@ecampus.com', '9123456705', 2, 1),
(6, 11, '2', 'Neha Roy', 'neha@ecampus.com', '9123456706', 2, 1),
(7, 12, '1', 'Vikram Joshi', 'vikram@ecampus.com', '9123456707', 3, 1),
(8, 13, '2', 'Pooja Mehta', 'pooja@ecampus.com', '9123456708', 3, 1);

INSERT INTO subjects (subject_id, subject_code, subject_name, course_id, semester, faculty_id) VALUES
(1, 'MCA001', 'Web Application Development', 1, 1, 1),
(2, 'MCA002', 'Database Management System', 1, 1, 1),
(3, 'MCA003', 'Data Structures', 1, 1, 2),
(4, 'BCA001', 'C Programming', 2, 1, 2),
(5, 'BCA002', 'Computer Fundamentals', 2, 1, 3),
(6, 'BTECH001', 'Engineering Mathematics', 3, 1, 4),
(7, 'BTECH002', 'Object Oriented Programming', 3, 1, 3);

INSERT INTO attendance (student_id, subject_id, attendance_date, status) VALUES
(1, 1, '2026-11-24', 'Present'),
(2, 1, '2026-11-24', 'Present'),
(3, 1, '2026-11-24', 'Absent'),
(4, 1, '2026-11-24', 'Present'),
(1, 1, '2026-11-25', 'Present'),
(2, 1, '2026-11-25', 'Absent'),
(3, 1, '2026-11-25', 'Present'),
(4, 1, '2026-11-25', 'Present'),
(1, 1, '2026-11-26', 'Absent'),
(2, 1, '2026-11-26', 'Present'),
(3, 1, '2026-11-26', 'Present'),
(4, 1, '2026-11-26', 'Present'),
(1, 2, '2026-11-24', 'Present'),
(2, 2, '2026-11-24', 'Present'),
(3, 2, '2026-11-24', 'Present'),
(4, 2, '2026-11-24', 'Absent');

INSERT INTO marks (student_id, subject_id, exam_type, marks_obtained, total_marks) VALUES
(1, 1, 'Mid Term', 42, 50),
(2, 1, 'Mid Term', 38, 50),
(3, 1, 'Mid Term', 35, 50),
(4, 1, 'Mid Term', 45, 50),
(1, 2, 'Mid Term', 40, 50),
(2, 2, 'Mid Term', 44, 50),
(3, 2, 'Mid Term', 32, 50),
(4, 2, 'Mid Term', 41, 50);

INSERT INTO notices (notice_id, title, description, notice_date) VALUES
(1, 'Welcome to E-Campus', 'New semester classes start from Monday. Please check your assigned subjects.', '2026-11-25'),
(2, 'Mid Term Exam Schedule', 'Mid Term examinations for MCA, BCA, and B.Tech will commence from 10th December.', '2026-11-26'),
(3, 'Attendance Reminder', 'Minimum 75% attendance is mandatory to appear in End Term examinations.', '2026-11-27');
