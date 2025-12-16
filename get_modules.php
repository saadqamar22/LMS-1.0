<?php
include 'db.php';

if (isset($_GET['course_id'])) {
    $course_id = $_GET['course_id'];
    $modules_sql = "SELECT module_id, title FROM modules WHERE course_id = ?";
    $modules_stmt = $conn->prepare($modules_sql);
    $modules_stmt->bind_param("i", $course_id);
    $modules_stmt->execute();
    $modules_result = $modules_stmt->get_result();

    $modules = [];
    while ($module = $modules_result->fetch_assoc()) {
        $modules[] = $module;
    }
    echo json_encode($modules);
}
?>
