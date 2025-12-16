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

// Initialize $attendance_exists
$attendance_exists = false;

// Get the selected course and date from POST parameters
$course_id = isset($_POST['course_id']) ? $_POST['course_id'] : '';
$date = isset($_POST['date']) ? $_POST['date'] : date('Y-m-d'); // Default to today's date

// If a course is selected, fetch the students enrolled in the course
$students_data = [];
if ($course_id) {
    // Fetch students enrolled in the selected course
    $students_sql = "SELECT s.student_id, u.username 
                     FROM enrollments e 
                     JOIN students s ON e.student_id = s.student_id 
                     JOIN users u ON s.student_id = u.user_id 
                     WHERE e.course_id = ?";
    $students_stmt = $conn->prepare($students_sql);

    if (!$students_stmt) {
        die("Error preparing student query: " . $conn->error);
    }

    $students_stmt->bind_param("i", $course_id);

    if (!$students_stmt->execute()) {
        die("Error executing student query: " . $conn->error);
    }

    $students_result = $students_stmt->get_result();

    while ($row = $students_result->fetch_assoc()) {
        $students_data[] = $row;
    }

    // Check if attendance already exists for this course and date
    $attendance_check_sql = "SELECT * FROM attendance WHERE course_id = ? AND date = ?";
    $attendance_check_stmt = $conn->prepare($attendance_check_sql);

    if (!$attendance_check_stmt) {
        die("Error preparing attendance check query: " . $conn->error);
    }

    $attendance_check_stmt->bind_param("is", $course_id, $date);

    if (!$attendance_check_stmt->execute()) {
        die("Error executing attendance check query: " . $conn->error);
    }

    $attendance_check_result = $attendance_check_stmt->get_result();
    $attendance_exists = $attendance_check_result->num_rows > 0;
}

// Handle attendance form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['attendance'])) {
    // Start a transaction to ensure the data integrity
    $conn->begin_transaction();

    try {
        foreach ($_POST['attendance'] as $student_id => $status) {
            // Ensure that status is either present or absent
            $status = ($status == 'present') ? 'present' : 'absent';

            // Check if the course and student exist in the courses and enrollments table
            $course_check_sql = "SELECT * FROM courses WHERE course_id = ?";
            $course_check_stmt = $conn->prepare($course_check_sql);
            $course_check_stmt->bind_param("i", $course_id);
            $course_check_stmt->execute();
            $course_check_result = $course_check_stmt->get_result();

            if ($course_check_result->num_rows == 0) {
                throw new Exception("Course does not exist or is not found.");
            }

            $enrollment_check_sql = "SELECT * FROM enrollments WHERE student_id = ? AND course_id = ?";
            $enrollment_check_stmt = $conn->prepare($enrollment_check_sql);
            $enrollment_check_stmt->bind_param("ii", $student_id, $course_id);
            $enrollment_check_stmt->execute();
            $enrollment_check_result = $enrollment_check_stmt->get_result();

            if ($enrollment_check_result->num_rows == 0) {
                throw new Exception("Student is not enrolled in this course.");
            }

            // Insert or update attendance for the student
            $attendance_sql = "INSERT INTO attendance (student_id, course_id, date, status) 
                               VALUES (?, ?, ?, ?) 
                               ON DUPLICATE KEY UPDATE status = ?";
            $attendance_stmt = $conn->prepare($attendance_sql);

            if (!$attendance_stmt) {
                throw new Exception("Error preparing attendance query: " . $conn->error);
            }

            $attendance_stmt->bind_param("iisss", $student_id, $course_id, $date, $status, $status);

            if (!$attendance_stmt->execute()) {
                throw new Exception("Error executing attendance query: " . $conn->error);
            }
        }

        // Commit the transaction
        $conn->commit();

        echo "<div class='bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4' role='alert'>
                <p>Attendance marked successfully!</p>
              </div>";
    } catch (Exception $e) {
        // Rollback the transaction on error
        $conn->rollback();
        echo "<div class='bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4' role='alert'>
                <p>Error: " . $e->getMessage() . "</p>
              </div>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">
    <?php include 'sidebar.php'; ?>

    <div class="flex-grow p-8">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl font-bold mb-6">Mark Attendance</h2>
            
            <!-- Form to select course and date -->
            <form action="add_attendance.php" method="POST" class="mb-8">
                <div class="mb-4">
                    <label for="course_id" class="block text-sm font-medium text-gray-700 mb-2">Select Course</label>
                    <select id="course_id" name="course_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Select a Course</option>
                        <?php while ($course = $courses_result->fetch_assoc()): ?>
                            <option value="<?php echo $course['course_id']; ?>" <?php echo $course_id == $course['course_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($course['title']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Select Date</label>
                    <input type="date" id="date" name="date" value="<?php echo $date; ?>" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Load Students
                </button>
            </form>

            <?php if ($course_id && !$attendance_exists): ?>
                <h3 class="text-2xl font-semibold mb-4">Mark Attendance for <?php echo htmlspecialchars($date); ?></h3>
                <form action="add_attendance.php" method="POST">
                    <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                    <input type="hidden" name="date" value="<?php echo $date; ?>">

                    <div class="space-y-4">
                        <?php foreach ($students_data as $student): ?>
                            <div class="flex items-center">
                                <label class="w-1/3 text-sm font-medium text-gray-700"><?php echo htmlspecialchars($student['username']); ?></label>
                                <select name="attendance[<?php echo $student['student_id']; ?>]" required class="w-2/3 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="present">Present</option>
                                    <option value="absent">Absent</option>
                                </select>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <button type="submit" class="mt-6 bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Submit Attendance
                    </button>
                </form>
            <?php elseif ($attendance_exists): ?>
                <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4" role="alert">
                    <p>Attendance for this course on <?php echo htmlspecialchars($date); ?> has already been marked.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
