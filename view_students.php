<?php
include 'db.php'; 

session_start();

// Check if the user is logged in and is a teacher
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'teacher') {
    header("Location: login.php"); // Redirect to login page if not logged in or not a teacher
    exit();
}

// Get the teacher's ID from the session
$teacher_id = $_SESSION['user_id']; // Assuming user_id in session is the teacher's ID

// Fetch the list of courses taught by the teacher
$sql_courses = "SELECT course_id, title FROM courses WHERE teacher_id = ?";
$stmt_courses = $conn->prepare($sql_courses);
$stmt_courses->bind_param("i", $teacher_id);
$stmt_courses->execute();
$courses_result = $stmt_courses->get_result();

// Get the course ID from the URL or default to the first course
$course_id = isset($_GET['course_id']) ? $_GET['course_id'] : null;

// If no course ID is provided, select the first course from the list
if ($course_id === null && $courses_result->num_rows > 0) {
    $first_course = $courses_result->fetch_assoc();
    $course_id = $first_course['course_id'];
    // Reset the result pointer to start from the first course
    $courses_result->data_seek(0);
}

// Fetch the list of students enrolled in the selected course
$sql_students = "SELECT users.user_id, users.username AS student_name, students.enrollment_no, students.phone, students.dob, students.address, courses.title AS course_name
                 FROM students
                 JOIN enrollments ON students.student_id = enrollments.student_id
                 JOIN courses ON enrollments.course_id = courses.course_id
                 JOIN users ON students.student_id = users.user_id
                 WHERE courses.course_id = ?";

$stmt_students = $conn->prepare($sql_students);
$stmt_students->bind_param("i", $course_id);
$stmt_students->execute();
$students_result = $stmt_students->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

    <?php include 'sidebar.php'; ?>

    <div class="flex-grow p-8">
        <h2 class="text-3xl font-bold mb-6">Students Enrolled in Your Courses</h2>

        <!-- Course selection dropdown -->
        <form method="get" action="view_students.php" class="mb-6">
            <label for="course_select" class="block text-sm font-medium text-gray-700 mb-2">Select a Course:</label>
            <select id="course_select" name="course_id" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" onchange="this.form.submit()">
                <?php while ($course = $courses_result->fetch_assoc()): ?>
                    <option value="<?php echo $course['course_id']; ?>" <?php echo ($course['course_id'] == $course_id) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($course['title']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </form>

        <!-- Check if there are any students -->
        <?php if ($students_result->num_rows > 0): ?>
            <div class="overflow-x-auto bg-white shadow-lg rounded-lg">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Student ID</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Enrollment No</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Student Name</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Phone</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Course Name</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $students_result->fetch_assoc()): ?>
                            <tr class="border-t border-gray-200">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['user_id']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-700"><?php echo htmlspecialchars($row['enrollment_no']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-700"><?php echo htmlspecialchars($row['student_name']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-700"><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-700"><?php echo htmlspecialchars($row['course_name']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    <button class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500" onclick="confirmDrop(<?php echo $row['user_id']; ?>, <?php echo $course_id; ?>)">
                                        Drop Student
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mt-4" role="alert">
                <p>No students enrolled in this course yet.</p>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function confirmDrop(studentId, courseId) {
            // Show a confirmation dialog
            var confirmation = confirm("Are you sure you want to drop this student from the course?");
            
            // If confirmed, redirect to drop_student.php with the student_id and course_id
            if (confirmation) {
                window.location.href = "drop_student.php?student_id=" + studentId + "&course_id=" + courseId;
            }
        }
    </script>

</body>
</html>
