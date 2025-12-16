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
$courses_sql = "SELECT c.course_id, c.title FROM enrollments e JOIN courses c ON e.course_id = c.course_id WHERE e.student_id = ?";
$courses_stmt = $conn->prepare($courses_sql);
$courses_stmt->bind_param("i", $student_id);
$courses_stmt->execute();
$courses_result = $courses_stmt->get_result();

// Get selected course ID or default to the first course
$course_id = isset($_GET['course_id']) ? $_GET['course_id'] : (isset($courses_result->fetch_assoc()['course_id']) ? $courses_result->fetch_assoc()['course_id'] : null);

// Fetch course details (title) for the selected course
$course_title = '';
if ($course_id) {
    $course_details_sql = "SELECT title FROM courses WHERE course_id = ?";
    $course_details_stmt = $conn->prepare($course_details_sql);
    $course_details_stmt->bind_param("i", $course_id);
    $course_details_stmt->execute();
    $course_details_result = $course_details_stmt->get_result();
    if ($course_details_result->num_rows > 0) {
        $course_title = $course_details_result->fetch_assoc()['title'];
    }

    // Fetch marks for the selected course
    $marks_data = [];
    $modules_sql = "SELECT m.module_id, m.title, m.total_marks, COALESCE(ma.marks, 0) AS marks 
                    FROM modules m 
                    LEFT JOIN marks ma ON ma.module_id = m.module_id AND ma.student_id = ? 
                    WHERE m.course_id = ?";
    $modules_stmt = $conn->prepare($modules_sql);
    $modules_stmt->bind_param("ii", $student_id, $course_id);
    $modules_stmt->execute();
    $marks_result = $modules_stmt->get_result();

    while ($row = $marks_result->fetch_assoc()) {
        $marks_data[] = $row;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View My Marks</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

    <?php include 'sidebar.php'; ?>

    <div class="flex-grow p-8">
        <h2 class="text-3xl font-semibold mb-6">View My Marks</h2>

        <form action="view_mymarks.php" method="GET" id="marksForm">
            <!-- Dropdown for courses -->
            <div class="mb-6">
                <label for="course_id" class="block text-lg font-medium text-gray-700">Select Course</label>
                <select class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" id="course_id" name="course_id" required onchange="loadMarks(this.value)">
                    <option value="">Select a Course</option>
                    <?php
                    // Reset the pointer to the result set to get courses again
                    $courses_result->data_seek(0);
                    while ($course = $courses_result->fetch_assoc()):
                    ?>
                        <option value="<?php echo $course['course_id']; ?>" <?php echo isset($_GET['course_id']) && $_GET['course_id'] == $course['course_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($course['title']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </form>

        <?php if (!empty($marks_data)): ?>
            <h3 class="text-2xl font-semibold mt-6">Marks for <?php echo htmlspecialchars($course_title); ?></h3>
            <table class="min-w-full bg-white border border-gray-300 mt-4 rounded-lg shadow-md">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Module Title</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Total Marks</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Marks Obtained</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($marks_data as $data): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4"><?php echo htmlspecialchars($data['title']); ?></td>
                            <td class="px-6 py-4"><?php echo htmlspecialchars($data['total_marks']); ?></td>
                            <td class="px-6 py-4"><?php echo htmlspecialchars($data['marks']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php elseif (isset($_GET['course_id'])): ?>
            <div class="alert alert-warning mt-3 text-yellow-600 bg-yellow-100 p-4 rounded-md">
                No marks available for the selected course.
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Fetch and display marks based on the selected course
        function loadMarks(courseId) {
            if (courseId) {
                window.location.href = "view_mymarks.php?course_id=" + courseId;
            }
        }
    </script>

</body>
</html>
