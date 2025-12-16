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
if ($courses_stmt === false) {
    die('MySQL prepare error: ' . $conn->error);
}
$courses_stmt->bind_param("i", $teacher_id);
$courses_stmt->execute();
$courses_result = $courses_stmt->get_result();

// Handle form submission for adding or updating marks
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course_id'], $_POST['student_id'], $_POST['module_id'], $_POST['marks'])) {
    $course_id = $_POST['course_id'];
    $student_id = $_POST['student_id'];
    $module_id = $_POST['module_id'];
    $marks = $_POST['marks'];

    // Check if marks already exist for this student and module
    $check_sql = "SELECT mark_id FROM marks WHERE student_id = ? AND module_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    if ($check_stmt === false) {
        die('MySQL prepare error: ' . $conn->error);
    }
    $check_stmt->bind_param("ii", $student_id, $module_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        // If marks exist, update them
        $update_sql = "UPDATE marks SET marks = ? WHERE student_id = ? AND module_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        if ($update_stmt === false) {
            die('MySQL prepare error: ' . $conn->error);
        }
        $update_stmt->bind_param("iii", $marks, $student_id, $module_id);
        if ($update_stmt->execute()) {
            echo "<div class='alert alert-success mt-3 bg-green-100 text-green-800 p-4 rounded'>Marks updated successfully.</div>";
        } else {
            echo "<div class='alert alert-danger mt-3 bg-red-100 text-red-800 p-4 rounded'>Error: " . $conn->error . "</div>";
        }
    } else {
        // If marks don't exist, insert new marks
        $insert_sql = "INSERT INTO marks (student_id, module_id, marks) VALUES (?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        if ($insert_stmt === false) {
            die('MySQL prepare error: ' . $conn->error);
        }
        $insert_stmt->bind_param("iii", $student_id, $module_id, $marks);
        if ($insert_stmt->execute()) {
            echo "<div class='alert alert-success mt-3 bg-green-100 text-green-800 p-4 rounded'>Marks added successfully.</div>";
        } else {
            echo "<div class='alert alert-danger mt-3 bg-red-100 text-red-800 p-4 rounded'>Error: " . $conn->error . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Marks</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">

<?php include 'sidebar.php'; ?>

<div class="flex-grow p-6">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Add Marks</h2>
    <form action="add_marks.php" method="POST" id="marksForm">
        <!-- Dropdown for courses -->
        <div class="mb-4">
            <label for="course_id" class="block text-sm font-medium text-gray-700">Select Course</label>
            <select class="form-select mt-2 p-2 w-full border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" id="course_id" name="course_id" required onchange="loadStudentsAndModules(this.value)">
                <option value="">Select a Course</option>
                <?php while ($course = $courses_result->fetch_assoc()): ?>
                    <option value="<?php echo $course['course_id']; ?>" <?php echo isset($_POST['course_id']) && $_POST['course_id'] == $course['course_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($course['title']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Dropdown for students (will be populated dynamically) -->
        <div class="mb-4" id="studentDropdown" style="display: none;">
            <label for="student_id" class="block text-sm font-medium text-gray-700">Select Student</label>
            <select class="form-select mt-2 p-2 w-full border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" id="student_id" name="student_id" required>
                <option value="">Select a Student</option>
            </select>
        </div>

        <!-- Dropdown for modules (will be populated dynamically) -->
        <div class="mb-4" id="moduleDropdown" style="display: none;">
            <label for="module_id" class="block text-sm font-medium text-gray-700">Select Module</label>
            <select class="form-select mt-2 p-2 w-full border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" id="module_id" name="module_id" required onchange="updateTotalMarks(this.value)">
                <option value="">Select a Module</option>
            </select>
        </div>

        <!-- Display total marks for the selected module -->
        <div class="mb-4" id="totalMarks" style="display: none;">
            <label for="marks" class="block text-sm font-medium text-gray-700">Marks (Max: <span id="maxMarks">0</span>)</label>
            <input type="number" class="form-input mt-2 p-2 w-full border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" id="marks" name="marks" required max="0" min="0">
        </div>

        <button type="submit" class="btn btn-primary bg-blue-600 text-white p-2 px-4 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">Add Marks</button>
    </form>
</div>

<script>
// Fetch students and modules based on selected course
function loadStudentsAndModules(courseId) {
    if (courseId) {
        // Fetch students for the selected course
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

        // Fetch modules for the selected course
        fetch('get_modules.php?course_id=' + courseId)
            .then(response => response.json())
            .then(data => {
                let moduleDropdown = document.getElementById('module_id');
                moduleDropdown.innerHTML = '<option value="">Select a Module</option>';
                if (data.length > 0) {
                    data.forEach(module => {
                        let option = document.createElement('option');
                        option.value = module.module_id;
                        option.text = module.title;
                        moduleDropdown.appendChild(option);
                    });
                    document.getElementById('moduleDropdown').style.display = 'block';
                } else {
                    document.getElementById('moduleDropdown').style.display = 'none';
                    alert("No modules found for this course.");
                }
            })
            .catch(error => {
                console.error('Error fetching modules:', error);
            });
    } else {
        document.getElementById('studentDropdown').style.display = 'none';
        document.getElementById('moduleDropdown').style.display = 'none';
    }
}

// Fetch total marks for the selected module
function updateTotalMarks(moduleId) {
    if (moduleId) {
        fetch('get_module_marks.php?module_id=' + moduleId)
            .then(response => response.json())
            .then(data => {
                if (data) {
                    document.getElementById('maxMarks').innerText = data.total_marks;
                    document.getElementById('marks').max = data.total_marks;
                    document.getElementById('totalMarks').style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Error fetching module marks:', error);
            });
    } else {
        document.getElementById('totalMarks').style.display = 'none';
    }
}
</script>

</body>
</html>
