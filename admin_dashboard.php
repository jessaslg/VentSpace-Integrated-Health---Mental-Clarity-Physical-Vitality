<?php

session_start();
include 'config.php';

// Fetch all users from the database
$sql = "SELECT u.user_id, u.username, 
        EXISTS(SELECT 1 FROM restrictions WHERE restrictions.user_id = u.user_id AND restriction_type = 'post') AS is_restricted
        FROM user_table u";
$result = $conn->query($sql);

// Handle restrict/unrestrict requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['user_id']) && isset($_POST['action'])) {
        $userId = $_POST['user_id'];
        $action = $_POST['action']; // 'restrict' or 'unrestrict'

        // Define the update query based on the action
        if ($action === 'restrict') {
            $updateSql = "UPDATE user_table SET is_restricted = 1 WHERE user_id = ?";
        } elseif ($action === 'unrestrict') {
            $updateSql = "UPDATE user_table SET is_restricted = 0 WHERE user_id = ?";
        } else {
            header("Location: /ventspace/admin_dashboard.php?status=invalid_action");
            exit;
        }

        // Prepare and execute the query
        $stmt = $conn->prepare($updateSql);
        $stmt->bind_param("i", $userId);

        if ($stmt->execute()) {
            header("Location: /ventspace/admin_dashboard.php?status=success");
        } else {
            header("Location: /ventspace/admin_dashboard.php?status=error");
        }
        $stmt->close();
    } else {
        header("Location: /ventspace/admin_dashboard.php?status=missing_data");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Shadows+Into+Light&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="icon" href="images/logo.png" alt="Ventspace Logo" class="circular-square" style="border-radius: 50%;">
    <title>Dashboard | Ventspace</title>

    <style>
        body {
            display: flex;
            height: 100vh;
            overflow-x: hidden;
            background-color: #E1D7D7;
        }
        .navbar {
            background-color: #354a21;
            height: 50px;
        }

        .nav-link:hover {
            color: #510400 !important; 
        }

        .nav-link {
            color: #E1D7D7 !important; 
            font-family: 'Merriweather';
            font-size: 15px;
        }

        .navbar-brand img {
            height: 40px; 
            margin-right: 10px; 
        }

        .navbar-brand {
            font-family: 'Quicksand';
            color: #E1D7D7;
        }

        .navbar-brand:hover {
            color: #510400 !important; 
        }

        /* Sidebar styles */
        .sidebar {
            width: 250px;
            background-color: #510400;
            padding: 25px;
            position: fixed;
            top: 50px; /* Below navbar */
            bottom: 0;
            left: 0;
            color: white;
            overflow-y: auto;
            font-family: 'Quicksand';
            transform: translateX(-100%); /* Hide sidebar initially */
            transition: transform 0.3s ease; /* Smooth transition */
        }

        /* Wrapper to allow hover effect */
        .sidebar-wrapper {
            position: relative;
            width: 200px;
            height: 100%;
        }

        .sidebar-wrapper:hover .sidebar {
            transform: translateX(0); /* Show sidebar on hover */
        }

        .sidebar .nav-link {
            color: white !important;
            font-family: 'Quicksand';
            font-size: 18px;
            margin: 20px 0;
        }

        .sidebar .nav-link:hover {
            color: black !important;
        }

        .sidebar .nav-item i {
            margin-right: 10px;
        }

        .content {
            margin-left: 70px;
            padding: 80px;
            width: 100%;
            margin-top: 50px;
           
        }

        /* Centered quote styles */
        .quote {
            font-family: 'Merriweather';
            font-size: 30px;
            color: #510400;
            margin-bottom: 20px;
            margin-top: 50px;
            margin-right: 400px;   
            font-weight: bold;  
        }

        .content, .h1 {
            margin-left: 130px;
            padding: 20px;
            width: 100%;
            font-family: Merriweather;
            color: #510400;
        }

        /* User list styles */
        .user-list {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: start;
        }

        .user-card {
            background-color: #f1f1f1;
            border: 1px solid #510400;
            border-radius: 5px;
            padding: 20px;
            width: 200px;
            text-align: center;
            position: relative;
            margin-top: 20px;
        }

        .user-card strong {
            display: block;
            font-size: 18px;
            color: #510400;
            font-family: 'Quicksand';
        }

        .dropdown {
            position: absolute;
            top: 10px;
            right: 10px;
        }

        .dropdown button {
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            min-width: 120px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            z-index: 1;
        }

        .dropdown-content a {
            display: block;
            color: #510400;
            padding: 10px;
            text-decoration: none;
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .badge {
            font-size: 14px;
            font-family: Quicksand;
            margin-top: 10px;
        }
                .badge-restricted {
            background-color: #510400;
            color: #ddd;
        }

        .badge-active {
            background-color: #354a21;
            color: #ddd;
        }
        .custom-restrict-btn {
            color: #510400;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            font-family: Quicksand;
        }

        .custom-restrict-btn:hover {
            opacity: 0.9;
        }

        .restrict-btn {
            background-color: #dc3545;
        }

        .unrestrict-btn {
            background-color: #28a745;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="images/logo.png" alt="Ventspace Logo" class="circular-square" style="border-radius: 50%;"> Ventspace
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="http://localhost/ventspace/homepage.php#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="http://localhost/ventspace/homepage.php#pages">Pages</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="http://localhost/ventspace/homepage.php#contact">Contact Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="http://localhost/ventspace/homepage.php#about">About Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

     <!-- Sidebar Wrapper -->
     <div class="sidebar-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <ul class="nav flex-column">
                <!-- here yung sa makikita nya ang mga post ni users -->
            <li class="nav-item">
            <a class="nav-link" href="admin_dashboard.php">
                        <i class="bi bi-kanban"></i> Home
                    </a>
                </li>
                <!-- listahan ng artciles tas pwede nya iupdate -->
                <li class="nav-item">
                    <a class="nav-link" href="admin_articles.php">
                        <i class="bi bi-journal-richtext"></i> Articles
                    </a>
                </li>
                <!-- palit ng password as admin -->
                <li class="nav-item">
                    <a class="nav-link" href="reviews.php">
                        <i class="bi bi-star"></i> Reviews
                    </a>
                </li>
                <!-- here yung sa restrict ng account -->
                <li class="nav-item">
                    <a class="nav-link" href="admin_community.php">
                        <i class="bi bi-person-hearts"></i> Community
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="activitylog.php">
                        <i class="bi bi-journal-bookmark-fill"></i> Activity Log
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="adminlogout.php">
                        <i class="bi bi-box-arrow-right"></i> Log Out
                    </a>
                </li>
            </ul>
        </div>
    </div>
 
    <div class="content">
        <h1>Community</h1>
        <?php if (isset($_GET['status'])): ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            <?php if ($_GET['status'] === 'success'): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: 'User status updated successfully!',
                    confirmButtonColor: '#28a745'
                });
            <?php elseif ($_GET['status'] === 'error'): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to update user status!',
                    confirmButtonColor: '#dc3545'
                });
            <?php endif; ?>
        });
    </script>
<?php endif; ?>


        <div class="user-list">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="user-card">
                    <strong><?php echo htmlspecialchars($row['username']); ?></strong>
                    <span 
                        class="badge <?php echo $row['is_restricted'] ? 'badge-restricted' : 'badge-active'; ?>">
                        <?php echo $row['is_restricted'] ? 'Restricted' : 'Active'; ?>
                    </span>
                    <div class="dropdown">
                        <button>...</button>
                        <div class="dropdown-content">
                        <form method="POST" action="restrict_user.php">
                        <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
                        <input type="hidden" name="restriction_type" value="post">
                        <?php if ($row['is_restricted']): ?>
                            <button type="submit" name="action" value="unrestrict" class="custom-restrict-btn unrestrict-btn">
                                Unrestrict
                            </button>
                        <?php else: ?>
                            <button type="submit" name="action" value="restrict" class="custom-restrict-btn restrict-btn">
                                Restrict
                            </button>
                        <?php endif; ?>
                    </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+AkT/rVu0p4z2lPjGSKp2nYezuf+4" crossorigin="anonymous"></script>
</body>
</html>
