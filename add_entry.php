<?php
// Include your database connection file
include('config.php'); // Replace with your actual connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['entry_title'];
    $content = $_POST['entry_content'];
    $userId = $_SESSION['user_id']; // Assuming you store the logged-in user's ID in session

    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO journal_table (user_Id, title, entry_content, entry_date) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iss", $userId, $title, $content);

    if ($stmt->execute()) {
        echo "Entry added successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
