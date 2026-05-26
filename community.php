<?php
session_start();
include 'config.php'; // Database connection

// Fetch current logged-in user ID (assuming you store it in the session)
$currentUserId = $_SESSION['user_id'] ?? null;
// Function to log user actions
function logActivity($conn, $user_id, $action) {
    $sql = "INSERT INTO activity_log (user_id, action, time) VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $user_id, $action);
    $stmt->execute();
}

if (!$currentUserId) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

// Handle delete and edit requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (isset($input['action'])) {
        if ($input['action'] === 'delete' && is_numeric($input['post_id'])) {
            $post_id = $input['post_id'];

            // Verify post belongs to the current user
            $sql = "DELETE FROM post_table WHERE post_id = ? AND user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $post_id, $currentUserId);

            if ($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Post deleted successfully.']);
                logActivity($conn, $user_id, "Deleted a Post");
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to delete post.']);
            }
        } elseif ($input['action'] === 'edit' && is_numeric($input['post_id']) && isset($input['content'])) {
            $post_id = $input['post_id'];
            $content = $input['content'];

            // Verify post belongs to the current user
            $sql = "UPDATE post_table SET content = ? WHERE post_id = ? AND user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sii", $content, $post_id, $currentUserId);

            if ($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Post updated successfully.']);
                logActivity($conn, $user_id, "Edited a Post");
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to update post.']);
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
    while ($row = $result->fetch_assoc()) {
        // Add a flag to indicate if the post belongs to the logged-in user
        $row['is_user_post'] = ($row['user_id'] == $currentUserId);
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
    background-color: #fff;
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
                <img src="images/logo.png" alt="Ventspace Logo" class="circular-square" style="border-radius: 50%;"> Ventspace
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="homepage.php#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="homepage.php#pages">Pages</a></li>
                    <li class="nav-item"><a class="nav-link" href="homepage.php#contact">Contact Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="homepage.php#about">About Us</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar Wrapper -->
    <div class="sidebar-wrapper">
        <div class="sidebar">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link" href="post.php"><i class="bi bi-house-heart-fill"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="profile.php"><i class="bi bi-person-circle"></i> Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="journal.php"><i class="bi bi-journal-text"></i> Journal</a></li>
                <li class="nav-item"><a class="nav-link" href="community.php"><i class="bi bi-person-hearts"></i> Community</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-lungs-fill"></i> Physical</a></li>
                <li class="nav-item"><a class="nav-link" href="settings.php"><i class="bi bi-box-arrow-right"></i> Log Out</a></li>
            </ul>
        </div>
    </div>

    <div class="content" style="margin-top: 80px; padding: 20px;">
    <h1>Community Posts</h1>
    <div id="postsContainer">
        <?php foreach ($posts as $post): ?>
        <div class="post-card" id="post-<?php echo $post['post_id']; ?>">
            <div>
                <!-- Display the username and post content -->
                <strong class="post-username"><?php echo htmlspecialchars($post['username']); ?></strong>
                <span class="post-date">• <?php echo date('F j, Y, g:i a', strtotime($post['created_at'])); ?></span>
                <p class="post-content" id="content-<?php echo $post['post_id']; ?>"><?php echo htmlspecialchars($post['content']); ?></p>
            </div>

            <!-- Display dropdown only for the user's posts -->
            <?php if ($post['is_user_post']): ?>
            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">...</button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" onclick="editPost(<?php echo $post['post_id']; ?>)">Edit</a></li>
                    <li><a class="dropdown-item" href="#" onclick="deletePost(<?php echo $post['post_id']; ?>)">Delete</a></li>
                </ul>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
            function editPost(postId) {
                const contentElement = document.getElementById(`content-${postId}`);
                const currentContent = contentElement.textContent;

                // SweetAlert2 input modal for editing the post
                Swal.fire({
                    title: 'Edit Post',
                    input: 'textarea',
                    inputValue: currentContent,
                    showCancelButton: true,
                    confirmButtonText: 'Save changes',
                    confirmButtonColor: '#354a21',
                    cancelButtonText: 'Cancel',
                    cancelButtonColor: '#510400',
                    inputValidator: (value) => {
                        if (!value) {
                            return 'Content cannot be empty!';
                        }
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const newContent = result.value;
                        fetch('community.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ action: 'edit', post_id: postId, content: newContent })
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    Swal.fire('Success', 'Post updated successfully!', 'success');
                                    contentElement.textContent = newContent;
                                } else {
                                    Swal.fire('Error', 'Error updating post: ' + data.message, 'error');
                                }
                            })
                            .catch(error => Swal.fire('Error', 'Error: ' + error, 'error'));
                    }
                });
            }

            function deletePost(postId) {
                // SweetAlert2 confirmation modal for deleting the post
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You won\'t be able to revert this!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    confirmButtonColor: '#354a21',
                    cancelButtonColor: '#510400',
                    cancelButtonText: 'Cancel'
                   
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch('community.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ action: 'delete', post_id: postId })
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    Swal.fire('Deleted!', 'Your post has been deleted.', 'success');
                                    document.getElementById(`post-${postId}`).remove();
                                } else {
                                    Swal.fire('Error', 'Error deleting post: ' + data.message, 'error');
                                }
                            })
                            .catch(error => Swal.fire('Error', 'Error: ' + error, 'error'));
                    }
                });
            }
    window.editPost = editPost;
    window.deletePost = deletePost;
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
