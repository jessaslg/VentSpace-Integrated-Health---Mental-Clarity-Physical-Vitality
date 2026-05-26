
<?php
include 'config.php';
$host = 'localhost'; 
$dbname = 'VentSpaceDB';
$username = 'root'; 
$password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $link = $_POST['link'];
    $image = $_FILES['image']['name'];

    // Handle image upload (if necessary)
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target_file);

    // Insert into database
    $sql = "INSERT INTO articles (title, description, image, link) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $title, $description, $image, $link);

    if ($stmt->execute()) {
        echo "Article added successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }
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
    <title>Add Articles| Ventspace</title>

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

        .title{
            width: 75px;
            font-family: Merriweather;
            color: #510400;
            margin-left: 200px;
        }
        .form-label {
        font-size: 16px; /* Adjust size as needed */
        color: #354a21; /* Dark green color */
        margin-bottom: 3px; /* Add space below the label */
        font-family: Quicksand;
        margin-left: 200px;
        margin-top: 5px;
    }

    /* Optional: Styling for input and textarea for better consistency */
    .form-control {
        border: 1px solid #510400; /* Match the design theme */
        border-radius: 5px;
        padding: 1px;
        width: 700px;
        margin-left: 200px;
    }

    .form-control:focus {
        border-color: #354a21; /* Highlight on focus */
        box-shadow: 0 0 5px #354a21;
    }

    .btn-custom {
        background-color: #510400; /* Custom background color */
        color: #ffffff; /* Text color */
        border: none; /* Remove border */
        border-radius: 5px; /* Slightly rounded corners */
        padding: 10px 20px; /* Add padding */
        font-family: Quicksand;
        font-size: 14px; /* Adjust text size */
        transition: background-color 0.3s ease; /* Smooth hover effect */
        margin-left: 200px;
    }

    .btn-custom:hover {
        background-color: #354a21; /* Darker background on hover */
        color: #e1d7d7; /* Change text color on hover */
    }
    h2{
        font-family: Merriweather;
        color: #510400;
        margin-left: 200px;
        margin-top: 50px;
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
                    <a class="nav-link" href="">
                        <i class="bi bi-box-arrow-right"></i> Log Out
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="container mt-5">
        <h2>Add New Article</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" class="form-control" id="image" name="image" required>
            </div>
            <div class="mb-3">
            <label for="link" class="form-label">Link</label>
            <input type="url" class="form-control" id="link" name="link" placeholder="Enter a URL" required>
        </div>
        <button type="submit" class="btn btn-custom">Save</button>
        <a href="admin_articles.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
    
</body>
</html>