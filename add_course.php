<?php
include 'db.php';

session_start();

// Ensure the session contains the required variables
if (!isset($_SESSION['username']) || !isset($_SESSION['user_id']) || $_SESSION['usertype'] !== 'teacher') {
    header("Location: login.php"); // Redirect to login page if session data is incomplete or not a teacher
    exit();
}

$teacher_id = $_SESSION['user_id']; // Retrieve the logged-in teacher's ID

// Handle form submission for adding a course and its modules
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_name = $_POST['course_name'];
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];
    $duration = $_POST['duration'];
    $modules = json_decode($_POST['modules'], true); // Decode the modules JSON

    // Start transaction
    $conn->begin_transaction();

    try {
        // Insert course details
        $stmt = $conn->prepare("INSERT INTO courses (title, description, duration, teacher_id, category_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssii", $course_name, $description, $duration, $teacher_id, $category_id);

        if (!$stmt->execute()) {
            throw new Exception("Error adding course: " . $stmt->error);
        }

        $course_id = $stmt->insert_id; // Get the inserted course ID
        $stmt->close();

        // Insert module details
        $module_stmt = $conn->prepare("INSERT INTO modules (course_id, title, total_marks) VALUES (?, ?, ?)");

        foreach ($modules as $module) {
            $module_stmt->bind_param("isi", $course_id, $module['title'], $module['total_marks']);
            if (!$module_stmt->execute()) {
                throw new Exception("Error adding module: " . $module_stmt->error);
            }
        }

        $module_stmt->close();

        // Commit transaction
        $conn->commit();

        echo "<div class='alert alert-success'>Course and modules added successfully.</div>";
    } catch (Exception $e) {
        // Rollback transaction in case of error
        $conn->rollback();
        echo "<div class='alert alert-danger'>" . $e->getMessage() . "</div>";
    }
}

// Fetch all categories to display in the form
$categories = [];
$result = $conn->query("SELECT category_id, category_name FROM categories");

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

    <?php include 'sidebar.php'; ?>

    <div class="flex-grow p-8">
        <h2 class="text-3xl font-semibold mb-6">Add Course</h2>
        <form action="add_course.php" method="POST" onsubmit="handleFormSubmit(event)">
            <div class="mb-4">
                <label for="course_name" class="block text-sm font-medium text-gray-700">Course Name</label>
                <input type="text" class="mt-1 block w-full p-2.5 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" id="course_name" name="course_name" required>
            </div>
            <div class="mb-4">
                <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
                <select class="mt-1 block w-full p-2.5 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" id="category_id" name="category_id" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['category_id']; ?>">
                            <?php echo htmlspecialchars($category['category_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700">Course Description</label>
                <textarea class="mt-1 block w-full p-2.5 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" id="description" name="description" required></textarea>
            </div>
            <div class="mb-4">
                <label for="duration" class="block text-sm font-medium text-gray-700">Course Duration</label>
                <input type="text" class="mt-1 block w-full p-2.5 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" id="duration" name="duration" required>
            </div>
            <div class="mb-4">
                <label for="module_count" class="block text-sm font-medium text-gray-700">Number of Modules</label>
                <input type="number" class="mt-1 block w-full p-2.5 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" id="module_count" name="module_count" min="1" required onchange="generateModuleFields()">
            </div>
            <div id="module_fields"></div>
            <input type="hidden" id="modules_input" name="modules">
            <button type="submit" class="mt-4 bg-blue-500 text-white p-2.5 rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">Add Course</button>
        </form>
    </div>

    <script>
        function generateModuleFields() {
            const moduleCount = parseInt(document.getElementById('module_count').value);
            const moduleContainer = document.getElementById('module_fields');
            moduleContainer.innerHTML = '';

            for (let i = 0; i < moduleCount; i++) {
                const moduleHTML = `
                    <div class="mb-4">
                        <label for="module_title_${i}" class="block text-sm font-medium text-gray-700">Module Title</label>
                        <input type="text" class="mt-1 block w-full p-2.5 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" id="module_title_${i}" name="module_title[]" required>
                    </div>
                    <div class="mb-4">
                        <label for="module_marks_${i}" class="block text-sm font-medium text-gray-700">Total Marks</label>
                        <input type="number" class="mt-1 block w-full p-2.5 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" id="module_marks_${i}" name="module_marks[]" required>
                    </div>`;
                moduleContainer.insertAdjacentHTML('beforeend', moduleHTML);
            }
        }

        function handleFormSubmit(event) {
            const moduleCount = document.getElementById('module_count').value;
            const modules = [];

            for (let i = 0; i < moduleCount; i++) {
                modules.push({
                    title: document.getElementById(`module_title_${i}`).value,
                    total_marks: parseInt(document.getElementById(`module_marks_${i}`).value),
                });
            }

            document.getElementById('modules_input').value = JSON.stringify(modules);
        }
    </script>

</body>
</html>
