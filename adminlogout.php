<?php
include 'config.php';
session_start();

if (isset($_SESSION['user_id'])) {
    // Log the "Log Out" action
    $user_id = $_SESSION['user_id'];
    $action = 'Log Out';

    $sql = "INSERT INTO activity_log (user_id, action) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $user_id, $action);
    $stmt->execute();

    // Destroy session and redirect to login page
    session_destroy();
    header('Location: homepage.php'); // Redirect to homepage or login page
    exit();
} else {
    header('Location: homepage.php'); // Redirect if session doesn't exist
    exit();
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
    <title>Settings | Ventspace</title>

    <style>
        body {
            display: flex;
            height: 100vh;
            overflow-x: hidden;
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
            margin-left: 250px; /* Match sidebar width */
            padding: 80px;
            width: 100%;
            text-align: center;
           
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

        /* Log Out Button styles */
        .logout-btn {
            background-color: transparent;
            border-color: #510400;
            color: #510400;
            font-family: 'Quicksand';
            width: 50%;
            border-radius: 5px;
            padding: 10px;
            margin-top: 40px;
            margin-right: 400px;  
             
        }

        .logout-btn:hover {
            background-color: #510400; 
            color: #fff; 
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

    <!-- Log Out Button -->
    <button class="logout-btn" onclick="navigateToDashboard()">Nah, Just kidding</button>
    <button class="logout-btn" onclick="logOut()">Yes, log me out</button>
</div>

<script>
    function navigateToDashboard() {
        // Redirect to the dashboard
        window.location.href = "http://localhost/ventspace/dashboard.php"; // Change to your actual dashboard URL
    }

    function logOut() {
        // Redirect to logout.php
        window.location.href = "http://localhost/ventspace/logout.php"; // Change to your logout.php URL
    }
</script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+AkT/rVu0p4z2lPjGSKp2nYezuf+4" crossorigin="anonymous"></script>
</body>
</html>
