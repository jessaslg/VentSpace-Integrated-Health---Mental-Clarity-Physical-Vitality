<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['user_id'], $_POST['action'], $_POST['restriction_type'])) {
        $userId = $_POST['user_id'];
        $action = $_POST['action']; // 'restrict' or 'unrestrict'
        $restrictionType = $_POST['restriction_type'];

        if ($action === 'restrict') {
            // Insert a restriction
            $sql = "INSERT INTO restrictions (user_id, restriction_type) VALUES (?, ?)";
        } elseif ($action === 'unrestrict') {
            // Remove the restriction
            $sql = "DELETE FROM restrictions WHERE user_id = ? AND restriction_type = ?";
        } else {
            header("Location: admin_dashboard.php?status=invalid_action");
            exit;
        }

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $userId, $restrictionType);

        if ($stmt->execute()) {
            header("Location: admin_dashboard.php?status=success");
        } else {
            header("Location: admin_dashboard.php?status=error");
        }
        $stmt->close();
    } else {
        header("Location: admin_dashboard.php?status=missing_data");
    }
    exit;
}
?>
