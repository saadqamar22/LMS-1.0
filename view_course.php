<?php
include 'db.php';

session_start();

// Check if the user is logged in and if they are a teacher
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'teacher') {
    header("Location: login.php"); // Redirect to login page if not logged in or not a teacher
    exit();
}

$teacher_id = $_SESSION['user_id']; // Get the logged-in teacher's ID

// Query to fetch the courses and associated module details for the logged-in teacher
$sql = "
    SELECT 
        c.course_id, 
        c.title AS course_title, 
        c.description AS course_description, 
        c.duration AS course_duration,
        cat.category_name,
        m.module_id, 
        m.title AS module_title, 
        m.total_marks
    FROM courses c
    LEFT JOIN categories cat ON c.category_id = cat.category_id
    LEFT JOIN modules m ON c.course_id = m.course_id
    WHERE c.teacher_id = ?
    ORDER BY c.course_id, m.module_id";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

// Organize data into a structured format
$courses = [];
while ($row = $result->fetch_assoc()) {
    $course_id = $row['course_id'];

    if (!isset($courses[$course_id])) {
        $courses[$course_id] = [
            'course_id' => $row['course_id'],
            'course_title' => $row['course_title'],
            'course_description' => $row['course_description'],
            'course_duration' => $row['course_duration'],
            'category_name' => $row['category_name'],
            'modules' => [],
        ];
    }

    if (!empty($row['module_id'])) {
        $courses[$course_id]['modules'][] = [
            'module_id' => $row['module_id'],
            'module_title' => $row['module_title'],
            'total_marks' => $row['total_marks'],
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Courses</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

    <?php include 'sidebar.php'; ?>

    <div class="flex-grow p-8">
        <h2 class="text-3xl font-semibold mb-6">My Courses</h2>
        <?php if (!empty($courses)): ?>
            <?php foreach ($courses as $course): ?>
                <div class="bg-white shadow-lg rounded-lg mb-6 p-6">
                    <div class="mb-4">
                        <h3 class="text-xl font-semibold"><?php echo htmlspecialchars($course['course_title']); ?></h3>
                    </div>
                    <p><strong>Category:</strong> <?php echo htmlspecialchars($course['category_name']); ?></p>
                    <p><strong>Description:</strong> <?php echo htmlspecialchars($course['course_description']); ?></p>
                    <p><strong>Duration:</strong> <?php echo htmlspecialchars($course['course_duration']); ?></p>
                    <h4 class="mt-4 text-lg font-medium">Modules:</h4>
                    <?php if (!empty($course['modules'])): ?>
                        <ul class="list-disc pl-6">
                            <?php foreach ($course['modules'] as $module): ?>
                                <li>
                                    <strong><?php echo htmlspecialchars($module['module_title']); ?></strong> 
                                    (Marks: <?php echo htmlspecialchars($module['total_marks']); ?>)
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>No modules added for this course yet.</p>
                    <?php endif; ?>
                    <div class="mt-4 space-x-2">
                        <a href="edit_course.php?id=<?php echo $course['course_id']; ?>" class="inline-block bg-yellow-500 text-white px-4 py-2 rounded-md hover:bg-yellow-600">Edit</a>
                        <a href="delete_course.php?id=<?php echo $course['course_id']; ?>" class="inline-block bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600" onclick="return confirm('Are you sure you want to delete this course?');">Delete</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-gray-700">You have not added any courses yet.</p>
        <?php endif; ?>
    </div>

</body>
</html>
