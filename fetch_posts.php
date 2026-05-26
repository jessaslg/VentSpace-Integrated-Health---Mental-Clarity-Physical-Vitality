<?php
include 'config.php'; // Ensure the database connection file is correctly set up

header('Content-Type: application/json');

// Check if the connection was successful
if ($conn->connect_error) {
    echo json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]);
    exit();
}

// Prepare the SQL query to fetch posts along with the username
$sql = "SELECT p.content, p.created_at, u.username 
        FROM post_table AS p 
        JOIN user_table AS u ON p.user_id = u.user_id 
        ORDER BY p.created_at DESC";

$result = $conn->query($sql);

// Check if the query was successful
if ($result === false) {
    echo json_encode(['error' => 'Query failed: ' . $conn->error]);
    exit();
}

// Fetch posts into an array
$posts = [];
while ($row = $result->fetch_assoc()) {
    $posts[] = $row;
}

// Output the posts as JSON
echo json_encode($posts);
?>
