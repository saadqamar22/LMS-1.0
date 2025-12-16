<?php
include 'db.php';

if (isset($_GET['module_id'])) {
    $module_id = $_GET['module_id'];
    $module_sql = "SELECT total_marks FROM modules WHERE module_id = ?";
    $module_stmt = $conn->prepare($module_sql);
    $module_stmt->bind_param("i", $module_id);
    $module_stmt->execute();
    $module_result = $module_stmt->get_result();
    if ($row = $module_result->fetch_assoc()) {
        echo json_encode($row);
    } else {
        echo json_encode(null);
    }
}
?>
