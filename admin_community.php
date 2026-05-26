<?php
session_start();
include 'config.php'; // Database connection

// Handle delete and edit requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    if (isset($input['action'])) {
        if ($input['action'] === 'delete' && is_numeric($input['post_id'])) {
            $post_id = $input['post_id'];

            $sql = "DELETE FROM post_table WHERE post_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $post_id);

            if ($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Post deleted successfully.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to delete the post.']);
            }
        } elseif ($input['action'] === 'edit' && is_numeric($input['post_id']) && isset($input['content'])) {
            $post_id = $input['post_id'];
            $content = $input['content'];

            $sql = "UPDATE post_table SET content = ? WHERE post_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $content, $post_id);

            if ($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Post updated successfully.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to update the post.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid action or parameters.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No action specified.']);
    }
    exit();
}

// Fetch all posts
$sql = "SELECT 
            p.post_id, 
            p.user_id, 
            u.username, 
            p.content, 
            p.created_at 
        FROM 
            post_table AS p
        LEFT JOIN 
            user_table AS u 
        ON 
            p.user_id = u.user_id 
        ORDER BY 
            p.created_at DESC";

$result = $conn->query($sql);

$posts = [];
if ($result && $result->num_rows > 0) {
    $posts = $result->fetch_all(MYSQLI_ASSOC);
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
    <title>Community | Ventspace</title>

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

        .sidebar .nav-item i {
            margin-right: 10px;
        }

        .content {
            margin-left: 80px;
            padding: 80px;
            width: 100%;
            font-family: Merriweather;
            color: #510400;
        }
        .dropdown-menu {
            min-width: 100px;
        }

        .post-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #ddd;
        }

        .dropdown {
            display: inline-block;
            /* Removed float */
        }
        .post-username {
            font-family: 'Merriweather';
            color: #510400;
            font-weight: bold;
        }

        .post-date {
            font-family: 'Quicksand';
            color: #000;
            font-size: 0.9em;
        }

        .post-content {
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
                <img src="images/logo.png" alt="Ventspace Logo" class="circular-square"   style="border-radius: 50%;" > Ventspace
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
    
    </nav> <!-- Sidebar Wrapper -->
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
                    <a class="nav-link" href="adminlogout.php">
                        <i class="bi bi-box-arrow-right"></i> Log Out
                    </a>
                </li>
            </ul>
        </div>
    </div>


    <!-- Main Content -->
    <div class="content" style="margin-top: 60px; padding: 20px;">
        <h1>Community Posts</h1>
        <div id="postsContainer">
            <?php foreach ($posts as $post): ?>
            <div class="post-card" id="post-<?php echo $post['post_id']; ?>">
                <div>
                    <strong class="post-username"><?php echo htmlspecialchars($post['username']); ?></strong>
                    <span class="post-date">• <?php echo date('F j, Y, g:i a', strtotime($post['created_at'])); ?></span>
                    <p class="post-content" id="content-<?php echo $post['post_id']; ?>"><?php echo htmlspecialchars($post['content']); ?></p>
                </div>
                <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">...</button>
                <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#" onclick="editPost(<?php echo $post['post_id']; ?>)">Edit</a></li>
                <li><a class="dropdown-item" href="#" onclick="deletePost(<?php echo $post['post_id']; ?>)">Delete</a></li>
                </ul>
            </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", () => {
        // Edit post functionality
        window.editPost = function (postId) {
            const contentElement = document.getElementById(`content-${postId}`);
            const currentContent = contentElement.textContent;

            Swal.fire({
                title: 'Edit Post',
                input: 'textarea',
                inputValue: currentContent,
                showCancelButton: true,
                confirmButtonText: 'Save Changes',
                confirmButtonColor: '#354a21',
                cancelButtonText: 'Cancel',
                cancelButtonColor: '#510400',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Content cannot be empty!';
                    }
                },
            }).then((result) => {
                if (result.isConfirmed) {
                    const newContent = result.value;

                    fetch('community.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ action: 'edit', post_id: postId, content: newContent }),
                    })
                        .then((response) => response.json())
                        .then((data) => {
                            if (data.status === 'success') {
                                Swal.fire('Success', 'Post updated successfully!', 'success');
                                contentElement.textContent = newContent;
                            } else {
                                Swal.fire('Error', 'Failed to update post: ' + data.message, 'error');
                            }
                        })
                        .catch((error) => Swal.fire('Error', 'An error occurred: ' + error, 'error'));
                }
            });
        };

        // Delete post functionality
        window.deletePost = function (postId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                confirmButtonColor: '#354a21',
                cancelButtonColor: '#510400',
                cancelButtonText: 'Cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('community.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ action: 'delete', post_id: postId }),
                    })
                        .then((response) => response.json())
                        .then((data) => {
                            if (data.status === 'success') {
                                Swal.fire('Deleted!', 'The post has been deleted.', 'success');
                                document.getElementById(`post-${postId}`).remove();
                            } else {
                                Swal.fire('Error', data.message, 'error');
                            }
                        })
                        .catch((error) => {
                            console.error('Error:', error);
                            Swal.fire('Error', 'An unexpected error occurred.', 'error');
                        });
                }
            });
        };
    });
</script>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
