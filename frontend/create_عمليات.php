**create_عمليات.php**

<?php
// Session validation
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6">
    <div class="bg-white rounded-lg shadow-md p-4">
        <h2 class="text-slate-900 text-lg font-bold mb-4">إضافة عمليات جديدة</h2>
        <form id="create-form" class="space-y-4">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label for="name" class="text-slate-900 text-sm font-bold">اسم العمليات</label>
                    <input type="text" id="name" name="name" class="w-full p-2 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label for="description" class="text-slate-900 text-sm font-bold">وصف العمليات</label>
                    <textarea id="description" name="description" class="w-full p-2 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">إضافة</button>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/عمليات.php',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        window.location.href = 'list_عمليات.php';
                    } else {
                        alert('Error: ' + response.message);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**backend/عمليات.php**

<?php
// Database connection
include 'db.php';

// Check if form data is submitted
if (isset($_POST['name']) && isset($_POST['description'])) {
    // Insert data into database
    $name = $_POST['name'];
    $description = $_POST['description'];
    $query = "INSERT INTO عمليات (name, description) VALUES ('$name', '$description')";
    $result = mysqli_query($conn, $query);
    if ($result) {
        echo json_encode(array('success' => true, 'message' => 'عمليات جديدة تمت إضافتها بنجاح'));
    } else {
        echo json_encode(array('success' => false, 'message' => 'خطأ في إضافة العمليات'));
    }
} else {
    echo json_encode(array('success' => false, 'message' => 'بيانات العمليات غير متوفرة'));
}
?>