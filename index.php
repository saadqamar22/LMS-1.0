<?php
include 'db.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}

// Fetch user details from the users table
$user_id = $_SESSION['user_id'];
$user_sql = "SELECT username, usertype FROM users WHERE user_id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user_data = $user_result->fetch_assoc();

// Get the username and user type
$username = $user_data['username'];
$user_type = $user_data['usertype'];

// Fetch additional details based on user type
if ($user_type === 'student') {
    // Fetch student details
    $student_sql = "SELECT * FROM students WHERE student_id = ?";
    $student_stmt = $conn->prepare($student_sql);
    $student_stmt->bind_param("i", $user_id);
    $student_stmt->execute();
    $student_result = $student_stmt->get_result();
    $student_data = $student_result->fetch_assoc();
} elseif ($user_type === 'teacher') {
    // Fetch teacher details
    $teacher_sql = "SELECT * FROM teachers WHERE teacher_id = ?";
    $teacher_stmt = $conn->prepare($teacher_sql);
    $teacher_stmt->bind_param("i", $user_id);
    $teacher_stmt->execute();
    $teacher_result = $teacher_stmt->get_result();
    $teacher_data = $teacher_result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9f9f9;
            font-family: 'Arial', sans-serif;
            padding-bottom: 80px;
        }

        header {
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 36px;
            font-weight: bold;
            margin: 0;
        }

        .container {
            margin-top: 50px;
            max-width: 900px;
            text-align: center;
        }

        .container h2 {
            color: #333;
            font-size: 28px;
            font-weight: 600;
        }

        .container p {
            font-size: 18px;
            color: #666;
            margin-bottom: 40px;
        }

        .card {
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .card-header {
            background-color: #343a40;
            color: white;
            font-size: 20px;
            font-weight: bold;
        }

        .card-body {
            padding: 15px;
            font-size: 16px;
            color: #333;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 15px 10px;
            font-size: 16px;
            color: white;
            background-color: #28a745;
            border-radius: 5px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background-color: #218838;
            transform: scale(1.05);
        }

        footer {
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 10px;
            position: fixed;
            left: 0;
            bottom: 0;
            width: 100%;
        }

        .sidebar a {
            color: white;
            font-size: 18px;
            margin-bottom: 12px;
            display: block;
            padding: 10px;
            background-color: #495057;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .sidebar a:hover {
            background-color: #28a745;
        }

        .action-options {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
        }

        .action-options .btn {
            width: 200px;
            text-align: center;
        }

    </style>
</head>
<body>

    <header>
        <h1>Learning Management System</h1>
    </header>

    <div class="container">
        <?php if ($user_type === 'student'): ?>
            <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
            <p>Here are your details:</p>

            <div class="card">
                <div class="card-header">Student Information</div>
                <div class="card-body">
                    <p><strong>Enrollment Number:</strong> <?php echo htmlspecialchars($student_data['enrollment_no']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($student_data['phone']); ?></p>
                    <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($student_data['dob']); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($student_data['address']); ?></p>
                </div>
            </div>

            <p>What would you like to do?</p>
            <div class="action-options">
                <a href="available_courses.php" class="btn">Available Courses</a>
                <a href="view_mycourses.php" class="btn">My Courses</a>
                <a href="view_mymarks.php" class="btn">View My Marks</a>
                <a href="view_myattendance.php" class="btn">View My Attendance</a>
            </div>

        <?php elseif ($user_type === 'teacher'): ?>
            <h2>Welcome, Professor <?php echo htmlspecialchars($username); ?>!</h2>
            <p>Here are your details:</p>

            <div class="card">
                <div class="card-header">Teacher Information</div>
                <div class="card-body">
                    <p><strong>Department:</strong> <?php echo htmlspecialchars($teacher_data['department']); ?></p>
                    <p><strong>Specialization:</strong> <?php echo htmlspecialchars($teacher_data['specialization']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($teacher_data['phone']); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($teacher_data['address']); ?></p>
                </div>
            </div>

            <p>What would you like to do?</p>
            <div class="action-options">
                <a href="add_attendance.php" class="btn">Add Attendance</a>
                <a href="view_attendance.php" class="btn">View Attendance</a>
                <a href="add_marks.php" class="btn">Add Marks</a>
                <a href="view_marks.php" class="btn">View Marks</a>
                <a href="view_students.php" class="btn">View Students</a>
                <a href="add_course.php" class="btn">Add Course</a>
                <a href="view_course.php" class="btn">View Course</a>
            </div>

        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2024 Learning Management System. All rights reserved.</p>
    </footer>

</body>
</html>
