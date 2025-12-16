<?php
include 'db.php'; 

session_start();

// Check if the user is logged in and is a teacher
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'teacher') {
    header("Location: login.php");
    exit();
}

// Get teacher's ID from the session
$teacher_id = $_SESSION['user_id'];

// Check if student_id and course_id are provided
if (isset($_GET['student_id']) && isset($_GET['course_id'])) {
    $student_id = $_GET['student_id'];
    $course_id = $_GET['course_id'];

    // Ensure the teacher is allowed to drop the student from the course
    $check_teacher = "SELECT * FROM courses WHERE course_id = ? AND teacher_id = ?";
    $stmt_check = $conn->prepare($check_teacher);
    $stmt_check->bind_param("ii", $course_id, $teacher_id);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    // If the course doesn't belong to this teacher, redirect with an error
    if ($result_check->num_rows == 0) {
        $_SESSION['message'] = 'You are not authorized to modify this course.';
        $_SESSION['message_type'] = 'alert-danger';
        header("Location: view_students.php");
        exit();
    }

    // Delete the student from the course (drop the student from enrollments)
    $sql_drop = "DELETE FROM enrollments WHERE student_id = ? AND course_id = ?";
    $stmt_drop = $conn->prepare($sql_drop);
    $stmt_drop->bind_param("ii", $student_id, $course_id);

    if ($stmt_drop->execute()) {
        $_SESSION['message'] = 'Student successfully removed from the course.';
        $_SESSION['message_type'] = 'alert-success';
    } else {
        $_SESSION['message'] = 'Error occurred while removing the student from the course.';
        $_SESSION['message_type'] = 'alert-danger';
    }

    // Redirect back to the view_students page
    header("Location: view_students.php");
    exit();
} else {
    // If necessary parameters are not provided, redirect back to view_students.php
    header("Location: view_students.php");
    exit();
}
