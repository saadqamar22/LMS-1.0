<?php
// Start session and include database
session_start();
include 'db.php';

// Check if the user is logged in and is a teacher
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'teacher') {
    header("Location: login.php"); // Redirect to login if not logged in or not a teacher
    exit();
}

$teacher_id = $_SESSION['user_id']; // Get the logged-in teacher's ID

// Check if a specific course is selected for editing
if (isset($_GET['id'])) {
    $course_id = intval($_GET['id']); // Ensure the course ID is an integer

    // Fetch the course details, ensuring it belongs to the logged-in teacher
    $sql = "SELECT * FROM courses WHERE course_id = ? AND teacher_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $course_id, $teacher_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $course = $result->fetch_assoc();
    } else {
        echo "<div class='alert alert-danger'>Course not found or unauthorized access.</div>";
        exit();
    }

    // Fetch associated modules for the course
    $module_sql = "SELECT * FROM modules WHERE course_id = ?";
    $module_stmt = $conn->prepare($module_sql);
    $module_stmt->bind_param("i", $course_id);
    $module_stmt->execute();
    $modules_result = $module_stmt->get_result();

    $modules = [];
    while ($module = $modules_result->fetch_assoc()) {
        $modules[] = $module;
    }
}

// Update the course and its modules if the form is submitted
if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $duration = $_POST['duration'];

    // Update the course
    $update_course_sql = "UPDATE courses SET title = ?, description = ?, duration = ? WHERE course_id = ? AND teacher_id = ?";
    $update_course_stmt = $conn->prepare($update_course_sql);
    $update_course_stmt->bind_param("sssii", $title, $description, $duration, $course_id, $teacher_id);

    if ($update_course_stmt->execute()) {
        // Update each module
        if (isset($_POST['modules'])) {
            foreach ($_POST['modules'] as $module_id => $module_data) {
                $module_title = $module_data['title'];
                $total_marks = intval($module_data['total_marks']);

                $update_module_sql = "UPDATE modules SET title = ?, total_marks = ? WHERE module_id = ? AND course_id = ?";
                $update_module_stmt = $conn->prepare($update_module_sql);
                $update_module_stmt->bind_param("siii", $module_title, $total_marks, $module_id, $course_id);
                $update_module_stmt->execute();
            }
        }

        $_SESSION['success_message'] = "Course and modules updated successfully.";
        header('Location: view_course.php'); // Redirect to the view courses page
        exit();
    } else {
        echo "<div class='alert alert-danger'>Error updating course: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Edit Course</h2>
    
    <form method="POST" action="" class="card p-4">
        <div class="mb-3">
            <label for="title" class="form-label">Course Title</label>
            <input type="text" class="form-control" name="title" id="title" value="<?php echo htmlspecialchars($course['title']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" name="description" id="description" rows="4" required><?php echo htmlspecialchars($course['description']); ?></textarea>
        </div>

        <div class="mb-3">
            <label for="duration" class="form-label">Duration</label>
            <input type="text" class="form-control" name="duration" id="duration" value="<?php echo htmlspecialchars($course['duration']); ?>" required>
        </div>

        <h4 class="mt-4">Modules</h4>
        <?php if (!empty($modules)): ?>
            <?php foreach ($modules as $module): ?>
                <div class="card mb-3 p-3">
                    <h5>Module <?php echo htmlspecialchars($module['module_id']); ?></h5>
                    <div class="mb-3">
                        <label for="module_<?php echo $module['module_id']; ?>_title" class="form-label">Module Title</label>
                        <input type="text" class="form-control" name="modules[<?php echo $module['module_id']; ?>][title]" id="module_<?php echo $module['module_id']; ?>_title" value="<?php echo htmlspecialchars($module['title']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="module_<?php echo $module['module_id']; ?>_marks" class="form-label">Total Marks</label>
                        <input type="number" class="form-control" name="modules[<?php echo $module['module_id']; ?>][total_marks]" id="module_<?php echo $module['module_id']; ?>_marks" value="<?php echo htmlspecialchars($module['total_marks']); ?>" required>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No modules found for this course.</p>
        <?php endif; ?>

        <div class="text-center">
            <button type="submit" class="btn btn-primary" name="update">Update Course</button>
        </div>
    </form>
</div>

</body>
</html>
