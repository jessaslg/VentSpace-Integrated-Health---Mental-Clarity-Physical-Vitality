<?php
include 'config.php';
$host = 'localhost'; 
$dbname = 'VentSpaceDB';
$username = 'root'; 
$password = '';
$search_query = '';

if (isset($_POST['search'])) {
    $search_query = $_POST['search'];
    $query = "SELECT * FROM articles WHERE title LIKE '%$search_query%' OR description LIKE '%$search_query%'";
} else {
    $query = "SELECT * FROM articles";
}

$result = $conn->query($query);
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
    <link rel="icon" href="assets/logo.png" alt="Ventspace Logo" class="circular-square" style="border-radius: 50%;">
    <title>Articles| Ventspace</title>

    <style>
        body {
            display: flex;
            flex-direction: column;
            height: 100vh;
            margin: 0;
            overflow: hidden;
            background-color: #E1D7D7;
        }

        /* Navbar */
        .navbar {
            background-color: #354a21;
            height: 50px;
        }

        .navbar-brand {
            font-family: 'Quicksand';
            color: #E1D7D7;
        }

        .navbar-brand:hover {
            color: #510400 !important;
        }

        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }

        .nav-link {
            color: #E1D7D7 !important;
            font-family: 'Merriweather';
            font-size: 15px;
        }

        .nav-link:hover {
            color: #510400 !important;
        }

        /* Sidebar */
        .sidebar-container {
            flex: 0 0 250px;
            position: relative;
            overflow-x: hidden;
        }

        .sidebar-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .sidebar {
            width: 250px;
            background-color: #510400;
            padding: 25px;
            padding-top: 50px;
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            color: white;
            overflow-y: auto;
            font-family: 'Quicksand';
            transform: translateX(-100%);
            transition: transform 0.3s ease;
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

        .sidebar .nav-item i {
            margin-right: 10px;
        }

        /* Content Container */
        .main-container {
            display: flex;
            flex: 1;
            overflow: hidden;
        }

        .content-container {
            flex: 1;
            padding: 20px;
            background-color: #f8f9fa;
            margin-top: 50px;
            overflow-x: hidden;
            overflow-y: auto;
            background-color: #E1D7D7;
        }

        .table-responsive {
            margin-top: 20px;
        }

        /* Buttons and Search Bar */
        .d-flex {
            display: flex;
        }

        .justify-content-between {
            justify-content: space-between;
        }

        .mb-3 {
            margin-bottom: 1rem;
        }

        .input-group {
            max-width: 400px;
        }

        .btn-primary {
            background-color: #354a21;
            border: none;
        }

        .btn-primary:hover {
            background-color: #510400;
        }

        .btn-secondary {
            background-color: #354a21;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #510400;
        }

        table th {
            background-color: #510400 !important;
            color: white !important;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="home_page.php">
                <img src="images/logo.png" alt="website logo" class="circular-square" style="border-radius: 50%;"> Ventspace
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="home_page.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Pages</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main container -->
    <div class="main-container">
        <!-- Sidebar Container -->
        <div class="sidebar-container">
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
        </div>

        <!-- Content Container -->
        <div class="content-container">
        <h2>Articles</h2>
                <!-- Search form -->
                <form method="POST" class="d-flex justify-content-between align-items-center mb-3">
            <input type="text" class="form-control" placeholder="Search..." name="search" value="<?php echo $search_query; ?>">
            <button class="btn btn-secondary" type="submit">Search</button>
        </form>
        <a href="add_articles.php" class="btn btn-primary mb-3">Add New</a>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $row['title']; ?></td>
                                <td><?php echo $row['description']; ?></td>
                                <td><img src="uploads/<?php echo $row['image']; ?>" width="100" alt="Article Image"></td>
                                <td>
                                    <a href="edit_article.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                </td>
                            </tr>
                    <?php }} else { ?>
                        <tr>
                            <td colspan="4" class="text-center">No article(s) available</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+AkT/rVu0p4z2lPjGSKp2nYezuf+4" crossorigin="anonymous"></script>
</body>

</html>