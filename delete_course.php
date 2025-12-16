<?php
include 'db.php';

session_start();

// Check if the user is logged in and is a teacher
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'teacher') {
    header("Location: login.php"); // Redirect to login page if not logged in or not a teacher
    exit();
}

$teacher_id = $_SESSION['user_id']; // Get the logged-in teacher's ID

// Check if the course ID is provided
if (isset($_GET['id'])) {
    $course_id = intval($_GET['id']); // Ensure it's an integer for safety

    // Verify that the course belongs to the logged-in teacher
    $sql = "SELECT * FROM courses WHERE course_id = ? AND teacher_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $course_id, $teacher_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // The course exists and belongs to the teacher, proceed to delete

        // First, delete the associated modules (if needed, depending on ON DELETE CASCADE)
        $delete_modules_sql = "DELETE FROM modules WHERE course_id = ?";
        $delete_modules_stmt = $conn->prepare($delete_modules_sql);
        $delete_modules_stmt->bind_param("i", $course_id);
        $delete_modules_stmt->execute();

        // Delete the course itself
        $delete_course_sql = "DELETE FROM courses WHERE course_id = ?";
        $delete_course_stmt = $conn->prepare($delete_course_sql);
        $delete_course_stmt->bind_param("i", $course_id);

        if ($delete_course_stmt->execute()) {
            // Deletion successful
            $_SESSION['success_message'] = "Course and associated modules deleted successfully.";
        } else {
            // Error in deletion
            $_SESSION['error_message'] = "Error deleting the course. Please try again.";
        }
    } else {
        // The course doesn't belong to the teacher or doesn't exist
        $_SESSION['error_message'] = "Invalid course ID or unauthorized action.";
    }
} else {
    // No course ID provided
    $_SESSION['error_message'] = "No course ID provided.";
}

// Redirect back to the view courses page
header("Location: view_course.php");
exit();
?>
