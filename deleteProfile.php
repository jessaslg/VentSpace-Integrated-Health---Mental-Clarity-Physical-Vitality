<?php
session_start();

// Display errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) { // Change 'user_Id' to 'user_id'
    echo json_encode(['status' => 'error', 'message' => 'User not logged in. Session data: ' . json_encode($_SESSION)]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_SESSION['user_id']; // Change 'user_Id' to 'user_id'
    $inputData = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($inputData['password'])) {
        echo json_encode(['status' => 'error', 'message' => 'Password not provided']);
        exit();
    }

    $inputPassword = $inputData['password'];

    // Database connection parameters
    $servername = "localhost";
    $username = "root"; // Your database username
    $password = ""; // Your database password
    $database = "VentSpaceDB"; // Your database name

    // Create database connection
    $connection = new mysqli($servername, $username, $password, $database);

    // Check connection
    if ($connection->connect_error) {
        die("Connection failed: " . $connection->connect_error);
    }

    // Prepare a statement to get the hashed password
    $stmt = $connection->prepare("SELECT password FROM user_Table WHERE user_Id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($hashedPassword);
    $stmt->fetch();
    $stmt->close();

    // Debugging output
    error_log("Input Password: " . $inputPassword);
    error_log("User ID: " . $id);
    error_log("Hashed Password from Database: " . $hashedPassword);

    // Verify the password
    if ($hashedPassword && password_verify($inputPassword, $hashedPassword)) {
        // Prepare the delete statement
        $deleteStmt = $connection->prepare("DELETE FROM user_Table WHERE user_Id = ?");
        $deleteStmt->bind_param('i', $id);
        if ($deleteStmt->execute()) {
            session_destroy(); // Destroy the session
            echo json_encode(['status' => 'success', 'message' => 'Account deleted successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete account']);
        }
        $deleteStmt->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Incorrect password']);
    }

    $connection->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
