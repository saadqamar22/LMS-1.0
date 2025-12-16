<?php 
include 'db.php'; 
session_start();

// Check if the user is logged in and is a student
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'student') {
    header("Location: login.php"); // Redirect to login page if not logged in or not a student
    exit();
}

// Check if the course_id is provided
if (isset($_GET['course_id'])) {
    $course_id = $_GET['course_id'];
    $student_id = $_SESSION['user_id']; // Get the logged-in student's ID

    // Check if the student is already enrolled in the course
    $check_enrollment = "SELECT * FROM enrollments WHERE student_id = ? AND course_id = ?";
    $stmt = $conn->prepare($check_enrollment);
    $stmt->bind_param("ii", $student_id, $course_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['message'] = 'You are already enrolled in this course.';
        $_SESSION['message_type'] = 'warning';
    } else {
        // Enroll the student in the course
        $enroll_sql = "INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)";
        $stmt = $conn->prepare($enroll_sql);
        $stmt->bind_param("ii", $student_id, $course_id);
        if ($stmt->execute()) {
            $_SESSION['message'] = 'You have successfully enrolled in the course.';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Error enrolling in the course: ' . $conn->error;
            $_SESSION['message_type'] = 'danger';
        }
    }

    // Redirect to the available courses page with the message
    header('Location: available_courses.php');
    exit();
} else {
    $_SESSION['message'] = 'Course ID not provided.';
    $_SESSION['message_type'] = 'danger';
    header('Location: available_courses.php');
    exit();
}
?>
