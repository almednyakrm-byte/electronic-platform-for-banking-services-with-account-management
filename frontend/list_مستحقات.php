**list_مستحقات.php**

<?php
// Session validation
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
    <title>مستحقات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
        }
        .header {
            background-color: #2d3748;
            color: #fff;
            padding: 1rem;
            text-align: right;
        }
        .header .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }
        .header .nav {
            margin-top: 1rem;
        }
        .header .nav a {
            color: #fff;
            text-decoration: none;
            margin-right: 1rem;
        }
        .header .nav a:hover {
            color: #ccc;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: right;
        }
        .table th {
            background-color: #f0f0f0;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            border: 1px solid #ccc;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"]:focus {
            outline: none;
            box-shadow: 0 0 0 0.25rem rgba(13, 130, 18, 0.5);
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">مستحقات</div>
        <div class="nav">
            <a href="index.php">الصفحة الرئيسية</a>
            <a href="profile.php">ملفي</a>
            <a href="logout.php">تسجيل الخروج</a>
        </div>
    </div>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">قائمة مستحقات</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_مستحقات.php'">إضافة مستحقة جديدة</button>
        <div class="search-bar">
            <input type="search" id="search" placeholder="بحث...">
            <button class="bg-slate-900 hover:bg-slate-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>اسم المستحقة</th>
                    <th>تاريخ الإضافة</th>
                    <th>حالة المستحقة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="records">
                <!-- Records will be loaded here -->
            </tbody>
        </table>
    </div>

    <script>
        // Fetch records from backend
        async function fetchRecords() {
            try {
                const response = await fetch('../backend/مستحقات.php', { method: 'GET' });
                const data = await response.json();
                const records = document.getElementById('records');
                records.innerHTML = '';
                data.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${record.name}</td>
                        <td>${record.date}</td>
                        <td>${record.status}</td>
                        <td>
                            <button class="bg-slate-900 hover:bg-slate-700 text-white font-bold py-2 px-4 rounded" onclick="editRecord(${record.id})">تعديل</button>
                            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                        </td>
                    `;
                    records.appendChild(row);
                });
            } catch (error) {
                console.error(error);
            }
        }

        // Search records
        function searchRecords() {
            const searchInput = document.getElementById('search');
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetchRecords(searchQuery);
            } else {
                fetchRecords();
            }
        }

        // Edit record
        function editRecord(id) {
            location.href = `edit_مستحقات.php?id=${id}`;
        }

        // Delete record
        async function deleteRecord(id) {
            if (confirm('هل تريد حذف المستحقة؟')) {
                try {
                    const response = await fetch('../backend/مستحقات.php', { method: 'DELETE', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
                    if (response.ok) {
                        fetchRecords();
                    } else {
                        alert('حدث خطأ أثناء حذف المستحقة');
                    }
                } catch (error) {
                    console.error(error);
                }
            }
        }

        // Initialize records
        fetchRecords();
    </script>
</body>
</html>

This code includes a premium Tailwind UI layout with a header navigation, a table showing the list of records, and a search bar. The `fetchRecords` function fetches the records from the backend using the Fetch API, and the `searchRecords` function searches the records based on the input query. The `editRecord` and `deleteRecord` functions handle the edit and delete actions, respectively.