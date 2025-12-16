<?php
include 'db.php'; 
session_start();

// Check if the user is logged in and is a student
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'student') {
    header("Location: login.php"); // Redirect to login page if not logged in or not a student
    exit();
}

$student_id = $_SESSION['user_id']; // Get the logged-in student's ID

// Check if the course_id is provided
if (isset($_GET['course_id'])) {
    $course_id = $_GET['course_id'];

    // Delete the course enrollment
    $sql = "DELETE FROM enrollments WHERE student_id = ? AND course_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $student_id, $course_id);
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "You have successfully dropped the course.";
    } else {
        $_SESSION['error_message'] = "Error dropping the course. Please try again.";
    }

    // Redirect back to the "My Courses" page
    header('Location: view_mycourses.php');
    exit();
} else {
    $_SESSION['error_message'] = "Course ID not provided.";
    header('Location: view_mycourses.php');
    exit();
}
?>
