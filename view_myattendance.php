<?php
include 'db.php';
session_start();

// Check if the user is logged in and is a student
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'student') {
    header("Location: login.php"); // Redirect to login page if not logged in or not a student
    exit();
}

// Fetch courses the student is enrolled in
$student_id = $_SESSION['user_id'];
$courses_sql = "SELECT c.course_id, c.title 
                FROM enrollments e 
                JOIN courses c ON e.course_id = c.course_id 
                WHERE e.student_id = ?";
$courses_stmt = $conn->prepare($courses_sql);

if (!$courses_stmt) {
    die("Error preparing course query: " . $conn->error);
}

$courses_stmt->bind_param("i", $student_id);

if (!$courses_stmt->execute()) {
    die("Error executing course query: " . $conn->error);
}

$courses_result = $courses_stmt->get_result();

// Initialize variables
$course_id = isset($_POST['course_id']) ? $_POST['course_id'] : '';

// Fetch attendance data for the selected course
$attendance_data = [];
$attendance_percentage = 0;
if ($course_id) {
    // Fetch attendance records for the selected course and student
    $attendance_sql = "SELECT a.date, a.status 
                       FROM attendance a 
                       JOIN enrollments e ON a.course_id = e.course_id 
                       WHERE e.student_id = ? AND a.course_id = ?";
    $attendance_stmt = $conn->prepare($attendance_sql);

    if (!$attendance_stmt) {
        die("Error preparing attendance data query: " . $conn->error);
    }

    $attendance_stmt->bind_param("ii", $student_id, $course_id);

    if (!$attendance_stmt->execute()) {
        die("Error executing attendance data query: " . $conn->error);
    }

    $attendance_result = $attendance_stmt->get_result();

    while ($row = $attendance_result->fetch_assoc()) {
        $attendance_data[] = $row;
    }

    // Calculate attendance percentage
    $total_days = count($attendance_data);
    $present_days = 0;

    foreach ($attendance_data as $attendance) {
        if ($attendance['status'] == 'present') {
            $present_days++;
        }
    }

    if ($total_days > 0) {
        $attendance_percentage = ($present_days / $total_days) * 100;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View My Attendance</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

    <?php include 'sidebar.php'; ?>

    <div class="flex-grow p-8">
        <h2 class="text-3xl font-semibold mb-6">View My Attendance</h2>

        <!-- Form to select course -->
        <form action="view_myattendance.php" method="POST">
            <!-- Dropdown for courses -->
            <div class="mb-6">
                <label for="course_id" class="block text-lg font-medium text-gray-700">Select Course</label>
                <select class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                        id="course_id" name="course_id" required>
                    <option value="">Select a Course</option>
                    <?php while ($course = $courses_result->fetch_assoc()): ?>
                        <option value="<?php echo $course['course_id']; ?>" <?php echo $course_id == $course['course_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($course['title']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">View Attendance</button>
        </form>

        <!-- Display attendance data and percentage if course is selected -->
        <?php if ($course_id && $attendance_data): ?>
            <h3 class="text-2xl font-semibold mt-6">Attendance for Course: <?php echo htmlspecialchars($course_id); ?></h3>
            <table class="min-w-full bg-white border border-gray-300 mt-4 rounded-lg shadow-md">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Date</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attendance_data as $attendance): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4"><?php echo htmlspecialchars($attendance['date']); ?></td>
                            <td class="px-6 py-4"><?php echo htmlspecialchars($attendance['status']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Display attendance percentage -->
            <h4 class="text-xl font-semibold mt-6">Attendance Percentage</h4>
            <div class="w-full bg-gray-200 rounded-full h-6">
                <div class="h-6 rounded-full <?php echo ($attendance_percentage == 100) ? 'bg-green-500' : ($attendance_percentage > 50 ? 'bg-yellow-400' : 'bg-red-500'); ?>" 
                     style="width: <?php echo $attendance_percentage; ?>%;">
                    <span class="absolute text-center text-white w-full"><?php echo round($attendance_percentage, 2); ?>%</span>
                </div>
            </div>
        <?php elseif ($course_id): ?>
            <div class="mt-4 p-4 bg-yellow-100 text-yellow-800 rounded-md">
                No attendance data found for this course.
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
