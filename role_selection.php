<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Role</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-lg w-full space-y-8 p-8 bg-white shadow-lg rounded-lg text-center">
        <h2 class="text-3xl font-extrabold text-gray-900">Select Your Role</h2>
        <p class="text-lg text-gray-600">Are you registering as a student or a teacher?</p>
        <div class="mt-6 flex justify-center gap-4">
            <a href="register.php?role=student" class="w-48 py-2 px-4 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Register as Student
            </a>
            <a href="register.php?role=teacher" class="w-48 py-2 px-4 bg-gray-600 text-white font-semibold rounded-lg shadow-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                Register as Teacher
            </a>
        </div>
    </div>
</body>
</html>
