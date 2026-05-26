<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit();
}

$userId = $_SESSION['user_id'];

// Get the JSON input data
$data = json_decode(file_get_contents("php://input"), true);

// Validate input
if (empty($data['contact_number']) || empty($data['password'])) {
    echo json_encode(['status' => 'error', 'message' => 'Contact number and password are required']);
    exit();
}

// Prepare the SQL update query
$query = "UPDATE user_Table SET contact_number = ?, password = ? WHERE user_Id = ?";
$stmt = $conn->prepare($query);
$passwordHash = password_hash($data['password'], PASSWORD_DEFAULT); // Hash the password for security
$stmt->bind_param('ssi', $data['contact_number'], $passwordHash, $userId);

// Execute the update query
if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Profile updated successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to update profile']);
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
