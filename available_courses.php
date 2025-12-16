<?php 
include 'db.php'; 
session_start();

// Check if the user is logged in and is a student
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'student') {
    header("Location: login.php"); // Redirect to login page if not logged in or not a student
    exit();
}

// Fetch all available courses along with the teacher's username, duration, and modules
$sql = "SELECT courses.course_id, courses.title, courses.description, courses.duration, users.username AS teacher_name
        FROM courses
        JOIN teachers ON courses.teacher_id = teachers.teacher_id
        JOIN users ON teachers.teacher_id = users.user_id";  // Join with users table to get the teacher's username

$result = $conn->query($sql);

// Check if the query was successful
if (!$result) {
    // Display the error message if the query failed
    echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Courses</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

    <?php include 'sidebar.php'; // Include sidebar.php for navigation ?>

    <div class="flex-grow p-8">
        <h2 class="text-3xl font-semibold mb-6">Available Courses</h2>

        <?php if ($result->num_rows > 0): ?>
            <table class="min-w-full bg-white border border-gray-300 rounded-lg shadow-md">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Course Name</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Description</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Duration</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Teacher</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Modules</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4"><?php echo htmlspecialchars($row['title']); ?></td>
                            <td class="px-6 py-4"><?php echo htmlspecialchars($row['description']); ?></td>
                            <td class="px-6 py-4"><?php echo htmlspecialchars($row['duration']); ?></td>
                            <td class="px-6 py-4"><?php echo htmlspecialchars($row['teacher_name']); ?></td>
                            
                            <!-- Fetch and display the course modules -->
                            <td class="px-6 py-4">
                                <?php
                                $course_id = $row['course_id'];
                                $module_sql = "SELECT title FROM modules WHERE course_id = ?";
                                $module_stmt = $conn->prepare($module_sql);
                                $module_stmt->bind_param("i", $course_id);
                                $module_stmt->execute();
                                $module_result = $module_stmt->get_result();
                                
                                if ($module_result->num_rows > 0) {
                                    while ($module_row = $module_result->fetch_assoc()) {
                                        echo htmlspecialchars($module_row['title']) . "<br>";
                                    }
                                } else {
                                    echo "No modules available.";
                                }
                                ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php
                                $student_id = $_SESSION['user_id'];

                                // Check if the student is already enrolled in this course
                                $enrollment_check_sql = "SELECT * FROM enrollments WHERE student_id = ? AND course_id = ?";
                                $enrollment_stmt = $conn->prepare($enrollment_check_sql);
                                $enrollment_stmt->bind_param("ii", $student_id, $course_id);
                                $enrollment_stmt->execute();
                                $enrollment_stmt->store_result();

                                if ($enrollment_stmt->num_rows > 0) {
                                    // Student is enrolled
                                    echo "<span class='text-green-500 font-semibold'>Enrolled</span>";
                                } else {
                                    // Student is not enrolled, show enroll button
                                    echo "<a href='enroll_course.php?course_id={$row['course_id']}' class='inline-block bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600'>Enroll</a>";
                                }
                                ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-center text-gray-700">No available courses at the moment.</p>
        <?php endif; ?>
    </div>

</body>
</html>
