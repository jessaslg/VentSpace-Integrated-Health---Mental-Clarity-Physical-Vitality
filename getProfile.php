<?php
session_start(); // Start the session

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit();
}

$userId = $_SESSION['user_id']; // Get the user ID from the session

// Debugging: log the user ID
error_log("User ID: $userId"); // This will log to your PHP error log

// Database connection
$servername = "localhost";
$username = "root"; // Update with your DB username
$password = ""; // Update with your DB password
$dbname = "VentSpaceDB";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare and execute the SQL query
$sql = "SELECT username, contact_number FROM user_Table WHERE user_Id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

// Check if a user is found
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc(); // Fetch the user data as an associative array
    echo json_encode($user); // Return user data in JSON format
} else {
    echo json_encode(['status' => 'error', 'message' => 'No user found']);
}

$stmt->close();
$conn->close();
?>
