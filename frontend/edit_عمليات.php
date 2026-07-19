**edit_عمليات.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details
$existingRecord = json_decode(file_get_contents('../backend/عمليات.php?id=' . $id), true);

// Check if record exists
if (empty($existingRecord)) {
    echo 'Record not found';
    exit;
}

// Set page title
$pageTitle = 'Edit ' . $existingRecord['title'];

// Include header
include 'header.php';

?>

<!-- Main content -->
<main class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-3xl font-bold leading-tight text-slate-900 mb-4"><?= $pageTitle ?></h1>

    <!-- Form -->
    <form id="edit-form" class="bg-white rounded-lg shadow-md p-4">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="title" class="block text-sm font-medium text-slate-900">Title</label>
                <input type="text" id="title" name="title" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="<?= $existingRecord['title'] ?>">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-slate-900">Description</label>
                <textarea id="description" name="description" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" rows="4"><?= $existingRecord['description'] ?></textarea>
            </div>
            <div>
                <label for="status" class="block text-sm font-medium text-slate-900">Status</label>
                <select id="status" name="status" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="active" <?= $existingRecord['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $existingRecord['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
        </div>

        <!-- Submit button -->
        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md">Update</button>
    </form>
</main>

<!-- Include footer -->
<?php include 'footer.php'; ?>

<!-- JavaScript -->
<script>
    // Fetch existing record details via GET
    fetch('../backend/عمليات.php?id=<?= $id ?>')
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('title').value = data.title;
            document.getElementById('description').value = data.description;
            document.getElementById('status').value = data.status;
        })
        .catch(error => console.error(error));

    // Handle form submission
    document.getElementById('edit-form').addEventListener('submit', event => {
        event.preventDefault();

        // Create AJAX PUT request
        fetch('../backend/عمليات.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: <?= $id ?>,
                title: document.getElementById('title').value,
                description: document.getElementById('description').value,
                status: document.getElementById('status').value
            })
        })
        .then(response => response.json())
        .then(data => {
            // Redirect to list page on success
            window.location.href = 'list_عمليات.php';
        })
        .catch(error => console.error(error));
    });
</script>


**backend/عمليات.php**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    echo json_encode(array());
    exit;
}

// Get ID
$id = $_GET['id'];

// Fetch existing record details
$existingRecord = json_decode(file_get_contents('data/عمليات.json'), true);

// Check if record exists
if (!isset($existingRecord[$id])) {
    echo json_encode(array());
    exit;
}

// Update record
$existingRecord[$id] = array(
    'id' => $id,
    'title' => $_POST['title'],
    'description' => $_POST['description'],
    'status' => $_POST['status']
);

// Save updated record
file_put_contents('data/عمليات.json', json_encode($existingRecord));

// Return updated record
echo json_encode($existingRecord[$id]);