<?php
include 'db.php'; 
session_start();

// Check if the user is logged in and is a student
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'student') {
    header("Location: login.php"); // Redirect to login page if not logged in or not a student
    exit();
}

$student_id = $_SESSION['user_id']; // Get the logged-in student's ID

// Fetch the courses that the student is enrolled in, including the course details
$sql = "SELECT courses.course_id, courses.title, courses.description, courses.duration, users.username AS teacher_name
        FROM enrollments
        JOIN courses ON enrollments.course_id = courses.course_id
        JOIN teachers ON courses.teacher_id = teachers.teacher_id
        JOIN users ON teachers.teacher_id = users.user_id
        WHERE enrollments.student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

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
    <title>My Enrolled Courses</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

    <?php include 'sidebar.php'; // Include sidebar.php for navigation ?>

    <div class="flex-grow p-8">
        <h2 class="text-3xl font-semibold mb-6">My Enrolled Courses</h2>

        <?php if ($result->num_rows > 0): ?>
            <table class="min-w-full bg-white border border-gray-300 rounded-lg shadow-md">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Course Name</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Description</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Duration</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Teacher</th>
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
                            <td class="px-6 py-4">
                                <!-- Drop Course button -->
                                <a href="drop_course.php?course_id=<?php echo $row['course_id']; ?>" class="inline-block bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600">Drop</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-center text-gray-700">You have not enrolled in any courses yet.</p>
        <?php endif; ?>
    </div>

</body>
</html>
