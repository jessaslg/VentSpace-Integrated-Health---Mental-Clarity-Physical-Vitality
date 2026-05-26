<?php
// Enable error reporting to help debug issues
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start the session
session_start();
include 'config.php'; // Database connection file

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    die("User is not logged in"); // Stop execution if the user is not logged in
}

$user_id = $_SESSION['user_id'];

// Function to log user actions
function logActivity($conn, $user_id, $action) {
    $sql = "INSERT INTO activity_log (user_id, action, time) VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $user_id, $action);
    $stmt->execute();
}

// Handle the form submission to save the post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['content'])) {
    $content = $conn->real_escape_string($_POST['content']);

    // Insert the post into the database
    $sql = "INSERT INTO post_table (user_id, content, created_at) VALUES ('$user_id', '$content', NOW())";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "Your post has been successfully posted.";
        logActivity($conn, $user_id, "Write a Post");
        session_write_close(); // Save the session data
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

// Handle delete request
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $post_id = $_GET['delete'];
    $delete_sql = "DELETE FROM post_table WHERE post_id = '$post_id' AND user_id = '$user_id'";
    if ($conn->query($delete_sql) === TRUE) {
        $_SESSION['message'] = "Your post has been successfully deleted.";
        logActivity($conn, $user_id, "Deleted a post");
        session_write_close(); // Save the session data
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

// Handle edit request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_content']) && isset($_POST['post_id'])) {
    $post_id = $_POST['post_id'];
    $edit_content = $conn->real_escape_string($_POST['edit_content']);
    $edit_sql = "UPDATE post_table SET content = '$edit_content' WHERE post_id = '$post_id' AND user_id = '$user_id'";
    if ($conn->query($edit_sql) === TRUE) {
        $_SESSION['message'] = "Your post has been successfully edited.";
        logActivity($conn, $user_id, "Edited a Post");
        session_write_close(); // Save the session data
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch the 2 most recent posts along with usernames for display
$sql = "SELECT p.post_id, p.content, p.created_at, u.username, p.user_id 
        FROM post_table AS p
        JOIN user_table AS u ON p.user_id = u.user_id
        WHERE p.user_id = '$user_id'
        ORDER BY p.created_at DESC
        LIMIT 2";
$result = $conn->query($sql);

// Fetch all posts into an array
$posts = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $posts[] = $row;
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="icon" href="images/logo.png" alt="Ventspace Logo" class="circular-square" style="border-radius: 50%;">
    <title>Dashboard | Ventspace</title>

    <style>
        body {
            background-color: #E1D7D7;
            display: flex;
            overflow-x: hidden;
            font-family: "Merriweather";
            margin: 0;
            padding-top: 50px;
        }
        .navbar {
            background-color: #354a21;
            height: 50px;
            width: 100%;
            position: fixed;
            top: 0;
            z-index: 1000;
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
            left: -250px; /* Hide sidebar initially */
            color: white;
            overflow-y: auto;
            font-family: 'Quicksand';
            transition: left 0.3s ease; /* Smooth transition */
            z-index: 999; /* Ensures sidebar overlaps content */
        }
        /* Sidebar hover zone to reveal sidebar */
        .sidebar-hover-zone {
            position: fixed;
            top: 50px;
            bottom: 0;
            left: 0;
            width: 20px;
            z-index: 998; /* Ensures it is below sidebar but on top of other content */
        }
        .sidebar.show {
            left: 0; /* Slide in sidebar */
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

        /* Main Content and Right Sidebar */
        .main-content-wrapper {
            display: flex;
            flex: 1;
            padding: 20px;
            margin-left: 250px;
        }
        .post-section {
            flex: 2;
            margin-right: 20px;
            max-width: 600px;
        }
        /* Post section styling */
        .post-form-container {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            padding: 15px;
            margin-top: 40px;
            margin-bottom: 20px;
            width: 100%;
            font-family: "Merriweather";
            color: #510400;
        }
        .post-section .btn-primary {
            background-color: transparent;
            color: #510400; 
            font-family: 'Quicksand', sans-serif; 
            border-color: #510400; 
        }
        .post-section .btn-primary:hover {
            background-color: #510400; 
            color: #fff; 
        }
        .post-card {
            margin-top: 10px;
            padding: 10px;
            background-color: #f7f7f7;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .post-options{
            margin-right:50px
            
        }

        /* Related Articles Section */
        .related-articles {
            flex: 1;
            max-width: 400px;
            margin-top: 25px;
        }
        .related-articles h2 {
            font-size: 1.2em;
            margin-bottom: 5px;
            color: #510400;
            font-family: "Merriweather";
        }
        .related-article {
            display: flex;
            margin-bottom: 7px;
            padding: 10px;
            background-color: #f7f7f7;
            border-radius: 10px;
            align-items: center;
            margin-right: 25px;
            margin-top: 1opx;
        }
        .related-article img {
            width: 60px;
            height: 80px;
            border-radius: 5px;
            object-fit: cover;
            margin-right: 10px;
        }
        .related-article-content {
            flex: 1;
        }
        .related-article-title {
            font-size: 0.8em;
            font-weight: bold;
            color: #354a21;
        }
        .related-article-meta {
            font-size: 0.7em;
            color: #777;
        }

        .post-info {
            font-family: 'Quicksand', sans-serif;
            font-size: 0.9em; 
            color: #555; 
        }
        .post-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: 'Merriweather', serif;
            font-size: 1em;
        }

        .post-username {
            font-family: 'Merriweather', serif;
            font-size: 1.1em;
            color: #510400;
            font-weight: bold;
        }

        .post-date {
            font-family: 'Quicksand', sans-serif;
            font-size: 0.9em;
            color: #666;
        }

    </style>
</head>
<body>

   <!-- Navbar -->
   <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="images/logo.png" alt="Ventspace Logo" style="border-radius: 50%;"> Ventspace
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Pages</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Contact Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">About Us</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar Hover Zone -->
    <div class="sidebar-hover-zone"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="http://localhost/ventspace/post.php"><i class="bi bi-house-heart-fill"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="http://localhost/ventspace/profile.php"><i class="bi bi-person-circle"></i> Profile</a></li>
            <li class="nav-item"><a class="nav-link" href="http://localhost/ventspace/journal.php"><i class="bi bi-journal-text"></i> Journal</a></li>
            <li class="nav-item"><a class="nav-link" href="http://localhost/ventspace/community.php"><i class="bi bi-person-hearts"></i> Community</a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-lungs-fill"></i> Physical</a></li>
            <li class="nav-item"><a class="nav-link" href="http://localhost/ventspace/settings.php"><i class="bi bi-box-arrow-right"></i> Log Out</a></li>
        </ul>
    </div>

    

    <!-- Main Content Wrapper -->
    <div class="main-content-wrapper">
        <!-- Post Section -->
        <div class="post-section">
            <div class="post-form-container">
                <h3>What's on your mind?</h3>
                <form id="postForm" method="POST" action="">
                    <textarea id="postContent" name="content" class="form-control" rows="3" placeholder="Share your thoughts..." required></textarea>
                    <button class="btn btn-primary mt-2" type="submit">Write It Out</button>
                </form>
            </div>
            <div id="postsContainer">
                <?php foreach ($posts as $post): ?>
                    <div class="post-card">
    <div class="post-header">
        <div class="post-info">
            <strong class="post-username"><?php echo htmlspecialchars($post['username']); ?></strong> 
            <span class="post-date">• <?php echo date('F j, Y, g:i a', strtotime($post['created_at'])); ?></span>
        </div>
        <div class="post-options">
            <i class="bi bi-three-dots" data-bs-toggle="dropdown" aria-expanded="false"></i>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $post['post_id']; ?>">Edit</a></li>
                <li><a class="dropdown-item" href="?delete=<?php echo $post['post_id']; ?>" onclick="return confirm('Are you sure you want to delete this post?');">Delete</a></li>
            </ul>
        </div>
    </div>
    <p><?php echo htmlspecialchars($post['content']); ?></p>
</div>
                        <?php if ($post['user_id'] == $user_id): ?>
                            <div class="post-options">
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $post['post_id']; ?>">Edit</a></li>
                                    <li><a class="dropdown-item" href="?delete=<?php echo $post['post_id']; ?>" onclick="return confirm('Are you sure you want to delete this post?');">Delete</a></li>
                                </ul>
                            </div>
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $post['post_id']; ?>" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editModalLabel">Edit Post</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form method="POST" action="">
                                            <div class="modal-body">
                                                <textarea name="edit_content" class="form-control" rows="3"><?php echo htmlspecialchars($post['content']); ?></textarea>
                                                <input type="hidden" name="post_id" value="<?php echo $post['post_id']; ?>">
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Save changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Related Articles Section -->
    <div class="related-articles">
            <h2>Related Articles</h2>
            <div class="related-article">
                <img src="https://via.placeholder.com/60" alt="Article Image">
                <div class="related-article-content">
                    <p class="related-article-title">50 Years After The Moon Landing: How Close Is Space Travel, Really?</p>
                    <p class="related-article-meta">by admin | 3,597 Views</p>
                </div>
            </div>
            <div class="related-article">
                <img src="https://via.placeholder.com/60" alt="Article Image">
                <div class="related-article-content">
                    <p class="related-article-title">Tesla’s Cooking Up A New Way To Wire Its Cars, Report Says</p>
                    <p class="related-article-meta">by admin | 1,208 Views</p>
                </div>
            </div>
            <div class="related-article">
                <img src="https://via.placeholder.com/60" alt="Article Image">
                <div class="related-article-content">
                    <p class="related-article-title">Trip To Iqaluit In Nunavut A Canadian Arctic City</p>
                    <p class="related-article-meta">by admin | 3,202 Views</p>
                </div>
            </div>
            <div class="related-article">
                <img src="https://via.placeholder.com/60" alt="Article Image">
                <div class="related-article-content">
                    <p class="related-article-title">Tesla’s Cooking Up A New Way To Wire Its Cars, Report Says</p>
                    <p class="related-article-meta">by admin | 1,208 Views</p>
                </div>
            </div>
        </div>
    </div>
    

    <?php if (isset($_SESSION['message'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '<?php echo $_SESSION['message']; ?>',
                confirmButtonColor: '#28a745'
            });
        });
    </script>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: '<?php echo $_SESSION['error']; ?>',
                confirmButtonColor: '#dc3545'
            });
        });
    </script>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>



    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarHoverZone = document.querySelector('.sidebar-hover-zone');

        sidebarHoverZone.addEventListener('mouseenter', () => {
            sidebar.classList.add('show');
        });

        sidebar.addEventListener('mouseleave', () => {
            sidebar.classList.remove('show');
        });
    </script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>