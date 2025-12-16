<?php
include 'db.php';

// Get course_id from query parameters
if (isset($_GET['course_id'])) {
    $course_id = $_GET['course_id'];

    // Fetch students enrolled in the course using the enrollments table
    $sql = "SELECT u.user_id, u.username FROM enrollments e
            JOIN users u ON e.student_id = u.user_id
            WHERE e.course_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $students = [];
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    // Output the result as JSON
    if (empty($students)) {
        echo json_encode(['error' => 'No students found for this course.']);
    } else {
        echo json_encode($students);
    }
}
?>
