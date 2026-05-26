<?php

session_start();
include 'config.php'; // Database connection file

// Fetch all feedback from the database
$sql = "SELECT f.feedback_id, f.user_id, u.username, f.comment, f.rating, f.tags, f.created_at
        FROM feedback AS f
        JOIN user_table AS u ON f.user_id = u.user_id
        ORDER BY f.created_at DESC";


$result = $conn->query($sql);

$reviews = [];
if ($result && $result->num_rows > 0) {
    $reviews = $result->fetch_all(MYSQLI_ASSOC);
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="icon" href="images/logo.png" alt="Ventspace Logo" class="circular-square" style="border-radius: 50%;">
    <title>Reviews | Ventspace</title>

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
            top: 50px;
            bottom: 0;
            left: 0;
            color: white;
            overflow-y: auto;
            font-family: 'Quicksand';
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        .sidebar-wrapper {
            position: relative;
            width: 200px;
            height: 100%;
        }

        .sidebar-wrapper:hover .sidebar {
            transform: translateX(0);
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

        .content {
            margin-left: 80px;
            padding: 80px;
            width: 100%;
            color: #510400;
            font-family: Merriweather;
        }

        .review-card {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 10px;
            background-color: #fff;
            color: #510400;
            font-family: Merriweather;
        }
        .review-username {
            font-family: 'Merriweather';
            color: #510400;
            font-weight: bold;
        }

        .review-date {
            font-family: 'Quicksand';
            color: #000;
            font-size: 0.9em;
        }

        .review-content {
            font-family: 'Quicksand';
            color: #000;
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
        <div class="sidebar">
            <ul class="nav flex-column">
                <li class="nav-item">
                <a class="nav-link" href="admin_dashboard.php">
                        <i class="bi bi-kanban"></i> Home
                    </a>
                </li>
                <!-- listahan ng artciles tas pwede nya iupdate -->
                <li class="nav-item">
                    <a class="nav-link" href="admin_cards.php">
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
        <h1>User Reviews</h1>
        <div id="reviewsContainer">
    <?php foreach ($reviews as $review): ?>
        <div class="review-card">
            <strong class="review-username"><?php echo htmlspecialchars($review['username']); ?></strong>
            <span class="review-date">• <?php echo date('F j, Y, g:i a', strtotime($review['created_at'])); ?></span>

            <!-- Display Star Rating -->
            <div class="review-rating">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <?php if ($i <= $review['rating']): ?>
                        <i class="bi bi-star-fill text-warning"></i> <!-- Filled star -->
                    <?php else: ?>
                        <i class="bi bi-star text-warning"></i> <!-- Empty star -->
                    <?php endif; ?>
                <?php endfor; ?>
            </div>

            <!-- Display Comment -->
            <p class="review-content"><?php echo htmlspecialchars($review['comment']); ?></p>
        </div>
    <?php endforeach; ?>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
