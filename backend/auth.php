<?php
// Start the session to handle user authentication
session_start();

// Import the database connection script
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their user data
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM users WHERE id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$user_id]);
    $user_data = $stmt->fetch();
    echo json_encode(['status' => 'logged_in', 'user' => $user_data]);
    exit;
}

// Handle the login action
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the username and password are set
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize the input fields to prevent SQL injection
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Prepare the SQL query to check the username and password
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$username]);

        // Check if the username exists in the database
        $user_data = $stmt->fetch();
        if ($user_data) {
            // Hash the provided password and compare it with the stored password
            if (password_verify($password, $user_data['password'])) {
                // If the password is correct, log the user in and return a JSON response
                $_SESSION['user_id'] = $user_data['id'];
                echo json_encode(['status' => 'logged_in']);
                exit;
            } else {
                // If the password is incorrect, return an error message
                echo json_encode(['status' => 'error', 'message' => 'Invalid password']);
                exit;
            }
        } else {
            // If the username does not exist, return an error message
            echo json_encode(['status' => 'error', 'message' => 'Invalid username']);
            exit;
        }
    } else {
        // If the username or password is missing, return an error message
        echo json_encode(['status' => 'error', 'message' => 'Missing username or password']);
        exit;
    }
}

// Handle the register action
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the username, email, and password are set
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
        // Sanitize the input fields to prevent SQL injection
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Check if the username and email are valid
        if (preg_match('/^[a-zA-Z0-9]+$/', $username) && preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email)) {
            // Prepare the SQL query to check if the username or email already exists
            $query = "SELECT * FROM users WHERE username = ? OR email = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$username, $email]);

            // Check if the username or email already exists
            $user_data = $stmt->fetch();
            if ($user_data) {
                // If the username or email already exists, return an error message
                echo json_encode(['status' => 'error', 'message' => 'Username or email already taken']);
                exit;
            } else {
                // Hash the password and prepare the SQL query to insert the new user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
                $stmt = $db->prepare($query);
                $stmt->execute([$username, $email, $hashed_password]);

                // If the user is created successfully, return a JSON response
                echo json_encode(['status' => 'registered']);
                exit;
            }
        } else {
            // If the username or email is invalid, return an error message
            echo json_encode(['status' => 'error', 'message' => 'Invalid username or email']);
            exit;
        }
    } else {
        // If the username, email, or password is missing, return an error message
        echo json_encode(['status' => 'error', 'message' => 'Missing username, email, or password']);
        exit;
    }
}

// Handle the logout action
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    echo json_encode(['status' => 'logged_out']);
    exit;
}


This script handles user authentication and registration using prepared statements to prevent SQL injection. It also checks for valid input fields and returns JSON responses for AJAX calls. The script uses the `password_hash()` and `password_verify()` functions to securely hash and verify passwords.