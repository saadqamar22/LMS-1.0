<?php
// Include the database connection
include 'db.php';

// Start the session
session_start();

// Get the selected role from the query parameter
$usertype = isset($_GET['role']) ? htmlspecialchars($_GET['role']) : 'student'; // Corrected 'role' to 'usertype'
$roleMessage = $usertype === 'teacher' ? "Register as a Teacher" : "Register as a Student";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Hash the password
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];

    // Insert new user into the users table
    $sql = "INSERT INTO users (username, password, email, usertype) VALUES (?, ?, ?, ?)"; // Corrected 'role' to 'usertype'
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error preparing statement for 'users': " . $conn->error);
    }

    $stmt->bind_param("ssss", $username, $password, $email, $usertype); // 'usertype' instead of 'role'

    if ($stmt->execute()) {
        $userId = $stmt->insert_id; // Get the ID of the newly created user

        if ($usertype === 'student') {
            // Generate enrollment number
            $enrollmentNo = "ENROLL-" . str_pad($userId, 5, "0", STR_PAD_LEFT);

            // Insert student data into the students table
            $sql = "INSERT INTO students (student_id, phone, dob, address, enrollment_no) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);

            if (!$stmt) {
                die("Error preparing statement for 'students': " . $conn->error);
            }

            $stmt->bind_param("issss", $userId, $phone, $dob, $address, $enrollmentNo);

            if (!$stmt->execute()) {
                die("Error inserting into students table: " . $stmt->error);
            }
        } elseif ($usertype === 'teacher') {
            // Insert teacher-specific details
            $department = $_POST['department'] ?? null;
            $specialization = $_POST['specialization'] ?? null;

            $sql = "INSERT INTO teachers (teacher_id, department, specialization, phone, address)
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);

            if (!$stmt) {
                die("Error preparing statement for 'teachers': " . $conn->error);
            }

            $stmt->bind_param("issss", $userId, $department, $specialization, $phone, $address);

            if (!$stmt->execute()) {
                die("Error inserting into teachers table: " . $stmt->error);
            }
        }

        $success = "Registration successful! You can now <a href='login.php'>login</a>.";
    } else {
        die("Error inserting into users table: " . $stmt->error);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-lg w-full space-y-8 p-8 bg-white shadow-lg rounded-lg">
        <h2 class="text-3xl font-extrabold text-center text-gray-900"><?= $roleMessage ?></h2>
        <?php if (!empty($success)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline"><?= $success ?></span>
            </div>
        <?php elseif (!empty($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline"><?= $error ?></span>
            </div>
        <?php endif; ?>
        <form method="POST" action="" class="mt-8 space-y-6">
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                <input type="text" name="username" id="username" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="email" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" id="password" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                <input type="text" name="phone" id="phone" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label for="dob" class="block text-sm font-medium text-gray-700">Date of Birth</label>
                <input type="date" name="dob" id="dob" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                <textarea name="address" id="address" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"></textarea>
            </div>
            <?php if ($usertype === 'teacher'): ?>
                <div>
                    <label for="department" class="block text-sm font-medium text-gray-700">Department</label>
                    <input type="text" name="department" id="department" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label for="specialization" class="block text-sm font-medium text-gray-700">Specialization</label>
                    <input type="text" name="specialization" id="specialization" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            <?php endif; ?>
            <div class="text-center">
                <button type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Register
                </button>
                <a href="login.php" class="block text-center text-indigo-600 hover:text-indigo-500 mt-4">Already have an account? Login</a>
            </div>
        </form>
    </div>
</body>
</html>
