<?php
session_start();
include 'config.php'; // Ensure this file has the correct database credentials

$servername = "localhost"; // Update as necessary
$username = "root"; // Update as necessary
$password = ""; // Update as necessary
$dbname = "ventspacedb"; // Ensure this matches your database

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'] ?? null; // Assuming session stores user ID

// Query to fetch all entries for the user (optional filtering by user_id)
$sql = "SELECT entry_date, title, entry_content FROM journal_table";
if ($user_id) {
    $sql .= " WHERE user_Id = ?";
}

$stmt = $conn->prepare($sql);
if ($user_id) {
    $stmt->bind_param("i", $user_id);
}
$stmt->execute();
$result = $stmt->get_result();

// Fetch data and encode as JSON
$entries = [];
while ($row = $result->fetch_assoc()) {
    $entries[] = $row;
}

echo json_encode($entries);

$stmt->close();
$conn->close();
?>
