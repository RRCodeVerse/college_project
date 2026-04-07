
CREATE DATABASE school_portal;
USE school_portal;


CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('student', 'teacher'),
    roll_number VARCHAR(20),       
    subject VARCHAR(100)           
);

\
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    roll_number VARCHAR(20),
    class VARCHAR(20),
    fee_status ENUM('paid', 'unpaid') DEFAULT 'unpaid',
    FOREIGN KEY (user_id) REFERENCES users(id)
);


CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    teacher_id INT,
    FOREIGN KEY (teacher_id) REFERENCES users(id)
);


CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    subject_id INT,
    date DATE,
    status ENUM('present', 'absent'),
    FOREIGN KEY (student_id) REFERENCES users(id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id)
);


CREATE TABLE marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    subject_id INT,
    exam_name VARCHAR(100),
    marks_obtained INT,
    total_marks INT,
    FOREIGN KEY (student_id) REFERENCES users(id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id)
);

CREATE TABLE timetable (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_id INT,
    day VARCHAR(20),
    time_slot VARCHAR(50),
    FOREIGN KEY (subject_id) REFERENCES subjects(id)
);


CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT,
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES users(id)
);


INSERT INTO users VALUES
(1, 'Mr. Sharma', 'sharma@school.com', MD5('teacher123'), 'teacher', NULL, 'Math'),
(2, 'Rahul Kumar', 'rahul@school.com', MD5('student123'), 'student', 'CS101', NULL);

INSERT INTO students VALUES (1, 2, 'CS101', '10-A', 'paid');

INSERT INTO subjects VALUES (1, 'Mathematics', 1), (2, 'Science', 1);

INSERT INTO attendance VALUES
(1, 2, 1, '2024-01-10', 'present'),
(2, 2, 1, '2024-01-11', 'absent'),
(3, 2, 2, '2024-01-10', 'present');

INSERT INTO marks VALUES (1, 2, 1, 'Unit Test 1', 45, 50), (2, 2, 2, 'Mid Term', 38, 50);

INSERT INTO timetable VALUES (1, 1, 'Monday', '9:00 AM - 10:00 AM'), (2, 2, 'Tuesday', '10:00 AM - 11:00 AM');

INSERT INTO announcements VALUES (1, 1, 'Unit test next Monday. Study chapters 3 and 4.', NOW());
