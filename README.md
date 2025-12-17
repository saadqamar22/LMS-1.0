# Learning Management System

A fully functional **Learning Management System** built using **PHP**, **MySQL**, **HTML**, **CSS**, **Bootstrap**, and **Tailwind CSS**. This application provides a comprehensive platform for managing students, courses, attendance, and marks with role-based access control for both students and teachers.

## 🚀 Features

### For Students:
- **User Registration**: Register as a student with automatic enrollment number generation
- **Course Enrollment**: Browse and enroll in available courses
- **My Courses**: View all enrolled courses
- **Marks Tracking**: View marks for all modules in enrolled courses
- **Attendance Tracking**: View personal attendance records
- **Transcript**: View academic transcript with GPA calculation

### For Teachers:
- **User Registration**: Register as a teacher with department and specialization
- **Student Management**: Add, view, edit, and delete student records
- **Course Management**: Create, view, edit, and delete courses with modules
- **Module Management**: Define modules with total marks for each course
- **Attendance Management**: Record and view attendance for students in courses
- **Marks Management**: Add and view marks for students by module
- **Course Categories**: Organize courses by categories (Programming, Data Science, Cybersecurity, AI, Database Systems)

### General Features:
- **Role-Based Access Control**: Separate dashboards and functionalities for students and teachers
- **Secure Authentication**: Password hashing with bcrypt for secure login
- **Session Management**: Secure session handling with logout functionality
- **Responsive UI**: Modern design using Bootstrap and Tailwind CSS
- **Database Relationships**: Well-structured database with proper foreign key relationships

## 🛠️ Technologies Used

- **Frontend**: HTML, CSS, Bootstrap 5, Tailwind CSS
- **Backend**: PHP (with prepared statements for SQL injection prevention)
- **Database**: MySQL
- **Libraries**: 
  - Select2 (for searchable dropdowns in some forms)
  - Font Awesome (for icons)
  - Bootstrap 5 (for UI components)
  - Tailwind CSS (for modern styling)

## 📸 Screenshots
![Dashboard Screenshot](https://github.com/user-attachments/assets/1458f1a1-6da1-440c-8984-de26cd958a29)
---
![View Student Screenshot](https://github.com/user-attachments/assets/a1f44e89-46e1-41a1-8c37-6731529617b1)
---
![Add Student Screenshot](https://github.com/user-attachments/assets/5bc0e03a-4e81-4559-891e-7fb9722dcdd8)


## 📂 Project Structure

### Core Files:
- `index.php` - Main dashboard page with role-based views
- `db.php` - Database connection configuration
- `login.php` - User authentication page
- `register.php` - User registration page (supports student/teacher roles)
- `role_selection.php` - Role selection page for registration
- `logout.php` - Session termination
- `sidebar.php` - Navigation sidebar component

### Student Management:
- `add_student.php` - Add new student records (teacher only)
- `view_students.php` - View all students (teacher only)
- `edit_student.php` - Edit student information
- `delete_student.php` - Delete student records
- `drop_student.php` - Drop student from courses

### Course Management:
- `add_course.php` - Create new courses (teacher only)
- `view_course.php` - View all courses
- `edit_course.php` - Edit course details
- `delete_course.php` - Delete courses
- `available_courses.php` - Browse available courses (student)
- `enroll_course.php` - Enroll in courses (student)
- `view_mycourses.php` - View enrolled courses (student)
- `drop_course.php` - Drop course enrollment (student)

### Attendance Management:
- `add_attendance.php` - Record attendance (teacher)
- `view_attendance.php` - View attendance records (teacher)
- `edit_attendance.php` - Edit attendance records
- `delete_attendance.php` - Delete attendance records
- `view_myattendance.php` - View personal attendance (student)

### Marks Management:
- `add_marks.php` - Add marks for modules (teacher)
- `view_marks.php` - View marks records (teacher)
- `edit_marks.php` - Edit marks
- `delete_marks.php` - Delete marks records
- `view_mymarks.php` - View personal marks (student)
- `view_transcript.php` - View academic transcript with GPA (student)
- `get_modules.php` - API endpoint to fetch modules
- `get_module_marks.php` - API endpoint to fetch module marks
- `get_students.php` - API endpoint to fetch students

### Database:
- `databbase.sql` - Database schema and initial data (note: filename has a typo)
- `hash_passwords.php` - Utility script for password hashing
- `test_connection.php` - Database connection testing utility

## 📝 Getting Started

### Prerequisites

- [XAMPP](https://www.apachefriends.org/index.html) or similar (for running PHP and MySQL).
- Web browser to view the application.

### Installation

1. **Clone the repository**:
   ```bash
   git clone https://github.com/saadqamar22/LMS-1.0.git
   ```
   
2. **Move the project to XAMPP's htdocs folder:**

    - Place the cloned `LMS-1.0` folder inside the `htdocs` directory of your XAMPP installation.
    - Alternatively, rename the folder to `student-management-system` if you prefer that name in your URL.

3. **Set up the database:**

   - Open phpMyAdmin (usually accessible at [http://localhost/phpmyadmin](http://localhost/phpmyadmin)).
   - Create a new database named `student_management` (or import the SQL file which will create it automatically).
   - Import the provided SQL file (`databbase.sql`) in the repository to set up the necessary tables and initial data (categories).

4. **Update database configurations:**

   - In the `db.php` file, ensure the database credentials match your local environment:
     - Default database name: `student_management`
     - Default username: `root`
     - Default password: `` (empty for XAMPP)
   - Modify these values if your MySQL setup differs.

### Running the Application

1. **Start XAMPP:**
   - Open XAMPP Control Panel
   - Start Apache and MySQL services

2. **Access the Application:**
   - Navigate to `http://localhost/LMS-1.0/` in your browser (or `http://localhost/student-management-system/` if you renamed the folder)
   - You will be redirected to the login page if not authenticated

3. **First Time Setup:**
   - Click on "Register" to create a new account
   - Select your role (Student or Teacher)
   - Fill in the registration form
   - After registration, you'll be able to log in

### 🔄 Usage

**For Students:**
- **Dashboard**: View personal information and quick access to features
- **Available Courses**: Browse and enroll in courses
- **My Courses**: View all enrolled courses
- **View Marks**: Check marks for all modules in enrolled courses
- **View Attendance**: Track personal attendance records
- **Transcript**: View academic transcript with calculated GPA

**For Teachers:**
- **Dashboard**: Access to all management features
- **Student Management**: Add, view, edit, or delete student records
- **Course Management**: Create courses with modules, edit, or delete courses
- **Attendance**: Record and view attendance for students
- **Marks**: Add and view marks for students by module
- **View Students**: See all registered students

### 🔒 Authentication and Security

- **Password Security**: All passwords are hashed using bcrypt
- **Session Management**: Secure session handling prevents unauthorized access
- **Role-Based Access**: Different features available based on user role (student/teacher)
- **SQL Injection Prevention**: All database queries use prepared statements
- **Logout**: Use the logout functionality to securely end your session

### 🤝 Contributing
Contributions are welcome! To contribute:
- Fork the repository.
- Create a branch with descriptive naming (e.g., feature/new-feature).
- Make your changes and create a pull request.
  
## 📊 Database Schema

The system uses the following main tables:
- `users` - User accounts with authentication
- `students` - Student-specific information
- `teachers` - Teacher-specific information
- `categories` - Course categories
- `courses` - Course information
- `modules` - Course modules with total marks
- `enrollments` - Student course enrollments
- `attendance` - Attendance records
- `marks` - Student marks for modules

## ⚠️ Important Notes

- The SQL file is named `databbase.sql` (note the typo in the filename)
- Default database name is `student_management` (not `student_system`)
- Ensure MySQL is running before accessing the application
- All passwords must be hashed using the `hash_passwords.php` utility if adding users directly to the database

## 📄 License
This open-source project is available under the [MIT License](LICENSE).

---
**Author**: Saad Qamar  
**GitHub**: [@saadqamar22](https://github.com/saadqamar22)  
**Repository**: [LMS-1.0](https://github.com/saadqamar22/LMS-1.0)  

For any inquiries, feel free to contact via GitHub or other platforms.
