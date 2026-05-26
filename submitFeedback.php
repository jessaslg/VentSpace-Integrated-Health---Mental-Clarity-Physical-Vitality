<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit();
}

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents("php://input"), true);
$rating = isset($data['rating']) ? intval($data['rating']) : null;
$tags = isset($data['tags']) ? $conn->real_escape_string($data['tags']) : '';
$comment = isset($data['comment']) ? $conn->real_escape_string($data['comment']) : '';

if ($rating === null || $rating < 1 || $rating > 5) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid rating']);
    exit();
}

$sql = "INSERT INTO feedback (user_id, rating, tags, comment) VALUES ('$user_id', '$rating', '$tags', '$comment')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(['status' => 'success'])
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
}
?>