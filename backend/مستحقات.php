<?php
// Import database connection
require_once 'db.php';

// Initialize database connection
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
$pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);

// Function to check user role
function checkUserRole($role) {
    // Implement your user role checking logic here
    // For demonstration purposes, assume a logged-in user with admin role
    return true;
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

    // Check if user is logged in
    if (!checkUserRole('logged_in')) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // SQL query structure: Select all or by ID
    if ($id) {
        $stmt = $pdo->prepare('SELECT * FROM مستحقات WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch();
    } else {
        $stmt = $pdo->prepare('SELECT * FROM مستحقات');
        $stmt->execute();
        $data = $stmt->fetchAll();
    }

    // Output processing
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($data);
}

// Handle POST requests
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is logged in
    if (!checkUserRole('logged_in')) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Read input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $name = filter_var($input['name'] ?? null, FILTER_SANITIZE_STRING);
    $amount = filter_var($input['amount'] ?? null, FILTER_VALIDATE_FLOAT);

    // Check for required fields
    if (!$name || !$amount) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // SQL query structure: Insert
    $stmt = $pdo->prepare('INSERT INTO مستحقات (name, amount) VALUES (:name, :amount)');
    $stmt->execute([':name' => $name, ':amount' => $amount]);

    // Output processing
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Created successfully']);
}

// Handle PUT requests
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin
    if (!checkUserRole('admin')) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Read input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
    $name = filter_var($input['name'] ?? null, FILTER_SANITIZE_STRING);
    $amount = filter_var($input['amount'] ?? null, FILTER_VALIDATE_FLOAT);

    // Check for required fields
    if (!$id || !$name || !$amount) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // SQL query structure: Update
    $stmt = $pdo->prepare('UPDATE مستحقات SET name = :name, amount = :amount WHERE id = :id');
    $stmt->execute([':id' => $id, ':name' => $name, ':amount' => $amount]);

    // Output processing
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Updated successfully']);
}

// Handle DELETE requests
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin
    if (!checkUserRole('admin')) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Read input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);

    // Check for required fields
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // SQL query structure: Delete
    $stmt = $pdo->prepare('DELETE FROM مستحقات WHERE id = :id');
    $stmt->execute([':id' => $id]);

    // Output processing
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Deleted successfully']);
}

// Handle other requests
else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}