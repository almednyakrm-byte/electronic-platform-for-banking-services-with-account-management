<?php

// Import database connection settings
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized access'));
    exit;
}

// Get input data from JSON body or POST request
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Define database table name
$tableName = 'حسابات';

// Define PDO connection
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);

// Define user role constants
define('ROLE_ADMIN', 1);
define('ROLE_USER', 2);

// Define HTTP response status codes
define('HTTP_CREATED', 201);
define('HTTP_OK', 200);
define('HTTP_BAD_REQUEST', 400);
define('HTTP_NOT_FOUND', 404);
define('HTTP_UNAUTHORIZED', 401);
define('HTTP_FORBIDDEN', 403);

// Define HTTP headers
header('Content-Type: application/json');

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check if user is admin or user
    if ($_SESSION['user_role'] === ROLE_ADMIN || $_SESSION['user_role'] === ROLE_USER) {
        // Prepare SQL query to select all records
        $stmt = $pdo->prepare("SELECT * FROM $tableName");
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($data);
        http_response_code(HTTP_OK);
    } else {
        http_response_code(HTTP_FORBIDDEN);
        echo json_encode(array('error' => 'Forbidden access'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is logged in
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
        http_response_code(HTTP_UNAUTHORIZED);
        echo json_encode(array('error' => 'Unauthorized access'));
        exit;
    }

    // Validate input data
    if (!isset($input['name']) || !isset($input['email']) || !isset($input['password'])) {
        http_response_code(HTTP_BAD_REQUEST);
        echo json_encode(array('error' => 'Invalid request data'));
        exit;
    }

    // Sanitize input data
    $name = htmlspecialchars($input['name']);
    $email = htmlspecialchars($input['email']);
    $password = htmlspecialchars($input['password']);

    // Prepare SQL query to insert new record
    $stmt = $pdo->prepare("INSERT INTO $tableName (name, email, password) VALUES (:name, :email, :password)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);
    $stmt->execute();

    // Get ID of newly inserted record
    $id = $pdo->lastInsertId();

    // Return HTTP response with created record data
    $data = array('id' => $id, 'name' => $name, 'email' => $email);
    echo json_encode($data);
    http_response_code(HTTP_CREATED);
} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin
    if ($_SESSION['user_role'] !== ROLE_ADMIN) {
        http_response_code(HTTP_UNAUTHORIZED);
        echo json_encode(array('error' => 'Unauthorized access'));
        exit;
    }

    // Validate input data
    if (!isset($input['id']) || !isset($input['name']) || !isset($input['email']) || !isset($input['password'])) {
        http_response_code(HTTP_BAD_REQUEST);
        echo json_encode(array('error' => 'Invalid request data'));
        exit;
    }

    // Sanitize input data
    $id = htmlspecialchars($input['id']);
    $name = htmlspecialchars($input['name']);
    $email = htmlspecialchars($input['email']);
    $password = htmlspecialchars($input['password']);

    // Prepare SQL query to update existing record
    $stmt = $pdo->prepare("UPDATE $tableName SET name = :name, email = :email, password = :password WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);
    $stmt->execute();

    // Return HTTP response with updated record data
    $data = array('id' => $id, 'name' => $name, 'email' => $email);
    echo json_encode($data);
    http_response_code(HTTP_OK);
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin
    if ($_SESSION['user_role'] !== ROLE_ADMIN) {
        http_response_code(HTTP_UNAUTHORIZED);
        echo json_encode(array('error' => 'Unauthorized access'));
        exit;
    }

    // Validate input data
    if (!isset($input['id'])) {
        http_response_code(HTTP_BAD_REQUEST);
        echo json_encode(array('error' => 'Invalid request data'));
        exit;
    }

    // Sanitize input data
    $id = htmlspecialchars($input['id']);

    // Prepare SQL query to delete existing record
    $stmt = $pdo->prepare("DELETE FROM $tableName WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Return HTTP response with success message
    echo json_encode(array('message' => 'Record deleted successfully'));
    http_response_code(HTTP_OK);
}

// Close PDO connection
$pdo = null;

?>