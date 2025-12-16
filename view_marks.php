<?php
include 'db.php';

session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}

// Fetch teacher's courses
$teacher_id = $_SESSION['user_id'];
$courses_sql = "SELECT course_id, title FROM courses WHERE teacher_id = ?";
$courses_stmt = $conn->prepare($courses_sql);
$courses_stmt->bind_param("i", $teacher_id);
$courses_stmt->execute();
$courses_result = $courses_stmt->get_result();

// Fetch student marks if a student and course are selected
$marks_data = [];
if (isset($_GET['course_id'], $_GET['student_id'])) {
    $course_id = $_GET['course_id'];
    $student_id = $_GET['student_id'];

    // Fetch all modules for the selected course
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
    <title>View Marks</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">
    <?php include 'sidebar.php'; ?>

    <div class="flex-grow p-8">
        <h2 class="text-3xl font-bold mb-6">View Marks</h2>

        <form action="view_marks.php" method="GET" id="marksForm" class="mb-8">
            <div class="mb-4">
                <label for="course_id" class="block text-sm font-medium text-gray-700 mb-2">Select Course</label>
                <select id="course_id" name="course_id" required onchange="loadStudents(this.value)" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Select a Course</option>
                    <?php while ($course = $courses_result->fetch_assoc()): ?>
                        <option value="<?php echo $course['course_id']; ?>" <?php echo isset($_GET['course_id']) && $_GET['course_id'] == $course['course_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($course['title']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div id="studentDropdown" class="mb-4" style="display: none;">
                <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">Select Student</label>
                <select id="student_id" name="student_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Select a Student</option>
                </select>
            </div>

            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                View Marks
            </button>
        </form>

        <?php if (!empty($marks_data)): ?>
            <h3 class="text-2xl font-semibold mb-4">Marks for Student</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="py-2 px-4 border-b text-left">Module Title</th>
                            <th class="py-2 px-4 border-b text-left">Total Marks</th>
                            <th class="py-2 px-4 border-b text-left">Marks Obtained</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($marks_data as $data): ?>
                            <tr>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($data['title']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($data['total_marks']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($data['marks']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif (isset($_GET['course_id']) && isset($_GET['student_id'])): ?>
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4" role="alert">
                <p>No marks available for the selected student.</p>
            </div>
        <?php endif; ?>
    </div>

    <script>
    function loadStudents(courseId) {
        if (courseId) {
            fetch('get_students.php?course_id=' + courseId)
                .then(response => response.json())
                .then(data => {
                    let studentDropdown = document.getElementById('student_id');
                    studentDropdown.innerHTML = '<option value="">Select a Student</option>';
                    if (data.length > 0) {
                        data.forEach(student => {
                            let option = document.createElement('option');
                            option.value = student.user_id;
                            option.text = student.username;
                            studentDropdown.appendChild(option);
                        });
                        document.getElementById('studentDropdown').style.display = 'block';
                    } else {
                        document.getElementById('studentDropdown').style.display = 'none';
                        alert("No students found for this course.");
                    }
                })
                .catch(error => {
                    console.error('Error fetching students:', error);
                });
        } else {
            document.getElementById('studentDropdown').style.display = 'none';
        }
    }
    </script>
</body>
</html>
