<?php
include 'db.php';
session_start();

// Check if the user is logged in and is a teacher
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'teacher') {
    header("Location: login.php"); // Redirect to login page if not logged in or not a teacher
    exit();
}

// Fetch courses taught by the teacher
$teacher_id = $_SESSION['user_id'];
$courses_sql = "SELECT c.course_id, c.title FROM courses c WHERE c.teacher_id = ?";
$courses_stmt = $conn->prepare($courses_sql);

if (!$courses_stmt) {
    die("Error preparing course query: " . $conn->error);
}

$courses_stmt->bind_param("i", $teacher_id);

if (!$courses_stmt->execute()) {
    die("Error executing course query: " . $conn->error);
}

$courses_result = $courses_stmt->get_result();

// Initialize variables
$course_id = isset($_POST['course_id']) ? $_POST['course_id'] : '';
$date = isset($_POST['date']) ? $_POST['date'] : '';

// Fetch available dates for the selected course
$dates_data = [];
if ($course_id) {
    $dates_sql = "SELECT DISTINCT date FROM attendance WHERE course_id = ? ORDER BY date DESC";
    $dates_stmt = $conn->prepare($dates_sql);

    if (!$dates_stmt) {
        die("Error preparing date query: " . $conn->error);
    }

    $dates_stmt->bind_param("i", $course_id);

    if (!$dates_stmt->execute()) {
        die("Error executing date query: " . $conn->error);
    }

    $dates_result = $dates_stmt->get_result();

    while ($row = $dates_result->fetch_assoc()) {
        $dates_data[] = $row['date'];
    }
}

// Fetch attendance data for the selected course and date
$attendance_data = [];
if ($course_id && $date) {
    $attendance_sql = "SELECT s.student_id, u.username, a.status 
                       FROM attendance a 
                       JOIN students s ON a.student_id = s.student_id 
                       JOIN users u ON s.student_id = u.user_id 
                       WHERE a.course_id = ? AND a.date = ?";
    $attendance_stmt = $conn->prepare($attendance_sql);

    if (!$attendance_stmt) {
        die("Error preparing attendance data query: " . $conn->error);
    }

    $attendance_stmt->bind_param("is", $course_id, $date);

    if (!$attendance_stmt->execute()) {
        die("Error executing attendance data query: " . $conn->error);
    }

    $attendance_result = $attendance_stmt->get_result();

    while ($row = $attendance_result->fetch_assoc()) {
        $attendance_data[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Attendance</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">
    <?php include 'sidebar.php'; ?>

    <div class="flex-grow p-8">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl font-bold mb-6">View Attendance</h2>

            <!-- Form to select course and date -->
            <form action="view_attendance.php" method="POST" class="space-y-6">
                <!-- Dropdown for courses -->
                <div class="mb-4">
                    <label for="course_id" class="block text-sm font-medium text-gray-700">Select Course</label>
                    <select class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" id="course_id" name="course_id" required>
                        <option value="">Select a Course</option>
                        <?php while ($course = $courses_result->fetch_assoc()): ?>
                            <option value="<?php echo $course['course_id']; ?>" <?php echo $course_id == $course['course_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($course['title']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Dropdown for dates -->
                <?php if ($course_id): ?>
                    <div class="mb-4">
                        <label for="date" class="block text-sm font-medium text-gray-700">Select Date</label>
                        <select class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" id="date" name="date" required>
                            <option value="">Select a Date</option>
                            <?php foreach ($dates_data as $d): ?>
                                <option value="<?php echo $d; ?>" <?php echo $d == $date ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($d); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Load Attendance
                </button>
            </form>

            <!-- Display attendance data -->
            <?php if ($course_id && $date && $attendance_data): ?>
                <h3 class="text-2xl font-semibold mt-6 mb-4">Attendance for <?php echo htmlspecialchars($date); ?></h3>
                <table class="min-w-full table-auto border-collapse">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Student Name</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendance_data as $attendance): ?>
                            <tr class="bg-white border-b hover:bg-gray-50">
                                <td class="px-6 py-3 text-sm text-gray-700"><?php echo htmlspecialchars($attendance['username']); ?></td>
                                <td class="px-6 py-3 text-sm text-gray-700"><?php echo htmlspecialchars($attendance['status']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php elseif ($course_id && $date): ?>
                <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mt-4" role="alert">
                    <p>No attendance data found for this course and date.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
