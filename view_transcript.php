<?php
include 'db.php';
session_start();

// Check if the user is logged in and is a student
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'student') {
    header("Location: login.php"); // Redirect to login page if not logged in or not a student
    exit();
}

// Get the logged-in student's ID
$student_id = $_SESSION['user_id'];

// Fetch courses that the student is enrolled in
$courses_sql = "SELECT c.course_id, c.title 
                FROM enrollments e 
                JOIN courses c ON e.course_id = c.course_id 
                WHERE e.student_id = ?";
$courses_stmt = $conn->prepare($courses_sql);
$courses_stmt->bind_param("i", $student_id);
$courses_stmt->execute();
$courses_result = $courses_stmt->get_result();

// Initialize an array to hold course details and GPA data
$courses_data = [];

// Fetch grade points for each course
while ($course = $courses_result->fetch_assoc()) {
    $course_id = $course['course_id'];
    $course_title = $course['title'];

    // Fetch all modules for the course and their marks
    $modules_sql = "SELECT m.module_id, m.title, m.total_marks, COALESCE(ma.marks, 0) AS marks 
                    FROM modules m
                    LEFT JOIN marks ma ON ma.module_id = m.module_id AND ma.student_id = ?
                    WHERE m.course_id = ?";
    $modules_stmt = $conn->prepare($modules_sql);
    $modules_stmt->bind_param("ii", $student_id, $course_id);
    $modules_stmt->execute();
    $modules_result = $modules_stmt->get_result();

    $total_marks = 0;
    $obtained_marks = 0;

    while ($module = $modules_result->fetch_assoc()) {
        $total_marks += $module['total_marks'];
        $obtained_marks += $module['marks'];
    }

    // Calculate grade point (out of 4.0)
    $grade_point = $total_marks > 0 ? ($obtained_marks / $total_marks) * 4 : 0;

    // Store course data
    $courses_data[] = [
        'course_title' => $course_title,
        'total_marks' => $total_marks,
        'obtained_marks' => $obtained_marks,
        'grade_point' => round($grade_point, 2)
    ];
}

// Calculate GPA (sum of grade points / number of courses)
$total_grade_points = 0;
$course_count = count($courses_data);
foreach ($courses_data as $course) {
    $total_grade_points += $course['grade_point'];
}

$gpa = $course_count > 0 ? $total_grade_points / $course_count : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Transcript</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.0.0/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

    <div class="flex">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>

        <div class="flex-1 p-6">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-2xl font-bold text-center mb-4">Student Transcript</h2>

                <!-- Courses and Grade Points Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2 text-left">Course Title</th>
                                <th class="px-4 py-2 text-left">Total Marks</th>
                                <th class="px-4 py-2 text-left">Marks Obtained</th>
                                <th class="px-4 py-2 text-left">Grade Point</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses_data as $course): ?>
                                <tr class="border-t">
                                    <td class="px-4 py-2"><?php echo htmlspecialchars($course['course_title']); ?></td>
                                    <td class="px-4 py-2"><?php echo htmlspecialchars($course['total_marks']); ?></td>
                                    <td class="px-4 py-2"><?php echo htmlspecialchars($course['obtained_marks']); ?></td>
                                    <td class="px-4 py-2"><?php echo htmlspecialchars($course['grade_point']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- GPA Section -->
                <div class="mt-6">
                    <h3 class="text-xl font-semibold">GPA: <?php echo number_format($gpa, 2); ?></h3>
                    <div class="bg-gray-200 h-4 mt-2 rounded">
                        <div class="bg-blue-500 h-full rounded" style="width: <?php echo ($gpa / 4) * 100; ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
