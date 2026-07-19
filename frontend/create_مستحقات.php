**create_مستحقات.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';

// Get module slug
$mod_slug = 'مستحقات';

// Get form data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process form data
    $name = $_POST['name'];
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];

    // Validate form data
    if (empty($name) || empty($description) || empty($amount) || empty($date)) {
        $error = 'Please fill in all fields';
    } else {
        // Insert new record
        $sql = "INSERT INTO مستحقات (name, description, amount, date) VALUES ('$name', '$description', '$amount', '$date')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            // Redirect back to list page
            header('Location: list_' . $mod_slug . '.php');
            exit;
        } else {
            $error = 'Error inserting record';
        }
    }
}

// Display form
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
    <div class="bg-white rounded-lg shadow-md p-4">
        <h2 class="text-slate-900 font-bold text-lg mb-4">Create New مستحقات</h2>
        <form id="create-form" method="post">
            <div class="mb-4">
                <label for="name" class="text-slate-900 font-bold text-sm mb-2">Name:</label>
                <input type="text" id="name" name="name" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="description" class="text-slate-900 font-bold text-sm mb-2">Description:</label>
                <textarea id="description" name="description" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" required></textarea>
            </div>
            <div class="mb-4">
                <label for="amount" class="text-slate-900 font-bold text-sm mb-2">Amount:</label>
                <input type="number" id="amount" name="amount" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="date" class="text-slate-900 font-bold text-sm mb-2">Date:</label>
                <input type="date" id="date" name="date" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Create</button>
        </form>
        <?php if (isset($error)) : ?>
            <p class="text-red-500 text-sm mt-2"><?= $error ?></p>
        <?php endif; ?>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/مستحقات.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_' + 'مستحقات' + '.php';
                    } else {
                        alert('Error creating record');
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


**Note:** This code assumes you have a `header.php`, `navigation.php`, and `footer.php` files that include the necessary HTML for the header, navigation, and footer of your application. It also assumes you have a `mysqli` connection established in your `backend/مستحقات.php` file.