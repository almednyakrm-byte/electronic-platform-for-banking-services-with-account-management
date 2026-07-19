**edit_حسابات.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get record ID from URL
$id = $_GET['id'];

// Fetch existing record details via AJAX
$js = "
    $(document).ready(function() {
        $.get('../backend/حسابات.php?id=" . $id . "')
            .done(function(data) {
                $('#account_name').val(data.account_name);
                $('#account_number').val(data.account_number);
                $('#account_balance').val(data.account_balance);
            })
            .fail(function() {
                alert('Error fetching record details');
            });
    });
";

// Include JavaScript code
echo "<script>$js</script>";

// Form HTML
?>

<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-slate-900 mb-4">Edit Account</h2>
    <form id="edit-account-form" class="space-y-4">
        <div>
            <label for="account_name" class="block text-sm font-medium text-slate-900">Account Name</label>
            <input type="text" id="account_name" name="account_name" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-slate-400 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
        </div>
        <div>
            <label for="account_number" class="block text-sm font-medium text-slate-900">Account Number</label>
            <input type="text" id="account_number" name="account_number" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-slate-400 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
        </div>
        <div>
            <label for="account_balance" class="block text-sm font-medium text-slate-900">Account Balance</label>
            <input type="number" id="account_balance" name="account_balance" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-slate-400 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
        </div>
        <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white bg-indigo-500 rounded-md hover:bg-indigo-600 focus:outline-none focus:ring-1 focus:ring-indigo-500">Update Account</button>
    </form>
</div>

<?php
// JavaScript code for form submission
$js = "
    $(document).ready(function() {
        $('#edit-account-form').submit(function(event) {
            event.preventDefault();
            $.ajax({
                type: 'PUT',
                url: '../backend/حسابات.php',
                data: $(this).serialize(),
                success: function(data) {
                    if (data.success) {
                        window.location.href = 'list_حسابات.php';
                    } else {
                        alert('Error updating account');
                    }
                },
                error: function() {
                    alert('Error updating account');
                }
            });
        });
    });
";

// Include JavaScript code
echo "<script>$js</script>";
?>


**backend/حسابات.php**

<?php
// Get record ID from URL
$id = $_GET['id'];

// Fetch existing record details
$record = get_record($id);

// Update record details
if (isset($_POST['account_name']) && isset($_POST['account_number']) && isset($_POST['account_balance'])) {
    $account_name = $_POST['account_name'];
    $account_number = $_POST['account_number'];
    $account_balance = $_POST['account_balance'];

    // Update record in database
    update_record($id, $account_name, $account_number, $account_balance);

    // Return success message
    echo json_encode(['success' => true]);
} else {
    // Return existing record details
    echo json_encode($record);
}

// Helper functions
function get_record($id) {
    // Fetch record from database
    // Return record details as an array
}

function update_record($id, $account_name, $account_number, $account_balance) {
    // Update record in database
    // Return success message
}
?>