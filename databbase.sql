-- Create database
CREATE DATABASE student_management;

-- Use the database
USE student_management;

-- Create users table
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    usertype ENUM('student', 'teacher') NOT NULL
);

-- Create students table
CREATE TABLE students (
    student_id INT PRIMARY KEY, -- Same as users.user_id
    phone VARCHAR(15),
    dob DATE,
    address TEXT,
    enrollment_no VARCHAR(255) UNIQUE, -- Assuming enrollment_no should be unique
    FOREIGN KEY (student_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Create teachers table
CREATE TABLE teachers (
    teacher_id INT PRIMARY KEY, -- Same as users.user_id
    department VARCHAR(255),
    specialization VARCHAR(255),
    phone VARCHAR(15),
    address TEXT,
    FOREIGN KEY (teacher_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Create categories table
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(255) NOT NULL UNIQUE
);

-- Create courses table
CREATE TABLE courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    category_id INT NOT NULL, -- Foreign key linking to categories table
    title VARCHAR(255) NOT NULL,
    description TEXT,
    duration VARCHAR(50),
    FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE CASCADE
);

-- Create modules table
CREATE TABLE modules (
    module_id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,           -- The course to which this module belongs
    title VARCHAR(255) NOT NULL,      -- Title of the module
    total_marks INT NOT NULL,         -- Total marks for the module
    obtained_marks INT DEFAULT NULL,  -- Marks obtained by the student in this module (can be NULL initially)
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE
);

CREATE TABLE marks (
    mark_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    module_id INT NOT NULL,
    marks INT NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (module_id) REFERENCES modules(module_id) ON DELETE CASCADE
);


-- Create enrollments table
CREATE TABLE enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrollment_date DATE DEFAULT CURRENT_DATE,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE
);

-- Create attendance table
CREATE TABLE attendance (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('present', 'absent') NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
    UNIQUE (student_id, course_id, date) -- To ensure each student has only one record per course per date
);



-- Insert categories data
INSERT INTO categories (category_id, category_name) VALUES
(1, 'Programming'),
(2, 'Data Science'),
(3, 'Cybersecurity'),
(4, 'Artificial Intelligence'),
(5, 'Database Systems');


