<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إلكترونية لتقديم الخدمات المصرفية مع إدارة الحسابات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-slate-900 text-white">
    <div class="container mx-auto p-4 pt-6">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">منصة إلكترونية لتقديم الخدمات المصرفية مع إدارة الحسابات</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
        </div>
        <div class="glassmorphism bg-slate-900 p-4 rounded-lg shadow-lg">
            <h2 class="text-2xl font-bold mb-4">معلومات عامة</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-slate-800 p-4 rounded-lg shadow-lg">
                    <h3 class="text-lg font-bold mb-2">حسابات</h3>
                    <p id="accounts-count" class="text-lg"></p>
                </div>
                <div class="bg-slate-800 p-4 rounded-lg shadow-lg">
                    <h3 class="text-lg font-bold mb-2">عمليات</h3>
                    <p id="operations-count" class="text-lg"></p>
                </div>
                <div class="bg-slate-800 p-4 rounded-lg shadow-lg">
                    <h3 class="text-lg font-bold mb-2">مستحقات</h3>
                    <p id="debts-count" class="text-lg"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism bg-slate-900 p-4 rounded-lg shadow-lg mt-4">
            <h2 class="text-2xl font-bold mb-4">روابط سريعة</h2>
            <ul class="list-none p-0 mb-0">
                <li class="mb-2">
                    <a href="#" class="text-lg font-bold hover:text-indigo-500">حسابات</a>
                </li>
                <li class="mb-2">
                    <a href="#" class="text-lg font-bold hover:text-indigo-500">عمليات</a>
                </li>
                <li class="mb-2">
                    <a href="#" class="text-lg font-bold hover:text-indigo-500">مستحقات</a>
                </li>
            </ul>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios@0.21.1/dist/axios.min.js"></script>
    <script>
        axios.get('/api/stats')
            .then(response => {
                document.getElementById('accounts-count').textContent = response.data.accounts_count;
                document.getElementById('operations-count').textContent = response.data.operations_count;
                document.getElementById('debts-count').textContent = response.data.debts_count;
            })
            .catch(error => {
                console.error(error);
            });
    </script>
</body>
</html>


This code assumes you have a backend API that returns the stats data in JSON format. You'll need to replace `/api/stats` with the actual URL of your API endpoint.

Also, make sure to create a `logout.php` file that handles the logout logic and redirects the user to the login page.

Note: This code uses Tailwind CSS for styling, so make sure to include the necessary CSS files in your project.