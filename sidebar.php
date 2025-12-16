<div class="sidebar">
    <h4><b>Navigation</b></h4>
    <a href="index.php">Home</a>

    <?php if ($_SESSION['usertype'] === 'teacher'): ?>
        <!-- Links for teachers -->
        <a href="add_attendance.php">Add Attendance</a>
        <a href="view_attendance.php">View Attendance</a>
        <a href="add_marks.php">Add Marks</a>
        <a href="view_marks.php">View Marks</a>
        <a href="view_students.php">View Students</a>
        <a href="add_course.php">Add Course</a>
        <a href="view_course.php">View Course</a>
    <?php elseif ($_SESSION['usertype'] === 'student'): ?>
        <!-- Links for students -->
        <a href="available_courses.php">Available Courses</a>
        <a href="view_mycourses.php">My Courses</a>
        <a href="view_mymarks.php">View My Marks</a>
        <a href="view_myattendance.php">View My Attendance</a>
        <a href="view_transcript.php">View Transcript</a>
        
    <?php endif; ?>
    
    <a href="logout.php" class="nav-link" style="color: black;">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>
<style>
    .sidebar {
        min-width: 250px;
        background-color: #f8f9fa;
        height: 100vh;
        padding: 15px;
        box-shadow: 2px 0px 5px rgba(0, 0, 0, 0.1);
    }

    .sidebar h4 {
        font-weight: bold;
        margin-bottom: 20px;
        text-align: center;
    }

    .sidebar a {
        display: block;
        padding: 10px;
        margin: 10px 0;
        text-decoration: none;
        color: #000;
        font-weight: 600;
        border-radius: 5px;
        transition: all 0.3s ease;
    }

    .sidebar a:hover {
        background-color: #007bff;
        color: #fff;
    }

    .sidebar .logout-section {
        margin-top: 30px;
        border-top: 1px solid #ddd;
        padding-top: 20px;
    }

    .sidebar .logout-section a {
        font-weight: 500;
        color: #dc3545;
        transition: all 0.3s ease;
    }

    .sidebar .logout-section a:hover {
        background-color: #dc3545;
        color: #fff;
    }
</style>