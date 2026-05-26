<?php
session_start();
include 'config.php'; // Ensure this file has the correct database credentials

// Database connection
$servername = "localhost"; // Update as necessary
$username = "root"; // Update as necessary
$password = ""; // Update as necessary
$dbname = "ventspacedb"; // Ensure this matches your database

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Database connection established successfully.<br>";
}

// Test Query to Verify Database Access (optional, just for testing)
$result = $conn->query("SHOW TABLES");
if ($result) {
    echo "Tables in database:<br>";
    while ($row = $result->fetch_array()) {
        echo $row[0] . "<br>";
    }
} else {
    die("Failed to retrieve tables: " . $conn->error);
}

// Retrieve form data
$title = isset($_POST['title']) ? $_POST['title'] : null;
$entry_content = isset($_POST['entry_content']) ? $_POST['entry_content'] : null;
$user_id = $_SESSION['user_id'] ?? null; // Assuming session stores user ID

if (!$title || !$entry_content) {
    die("Error: Title and content cannot be empty.");
}

// Prepare SQL statement with error checking
$stmt = $conn->prepare("INSERT INTO journal_table (user_Id, entry_date, title, entry_content) VALUES (?, NOW(), ?, ?)");
if (!$stmt) {
    die("Preparation failed: " . $conn->error);
}

// Bind parameters and execute statement
$stmt->bind_param("iss", $user_id, $title, $entry_content);
if ($stmt->execute()) {
    echo "Entry saved successfully.";
} else {
    echo "Error executing query: " . $stmt->error;
}

// Close connections
$stmt->close();
$conn->close();
