<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Shadows+Into+Light&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="icon" href="images/logo.png" alt="Ventspace Logo" class="circular-square" style="border-radius: 50%;">
    <title>Profile | Ventspace</title>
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
        .sidebar-wrapper {
            position: relative;
            width: 250px;
            height: 100%;
        }

        .sidebar {
            width: 250px;
            background-color: #510400;
            padding: 25px;
            position: fixed;
            top: 50px;
            bottom: 0;
            left: -250px;
            color: white;
            overflow-y: auto;
            font-family: 'Quicksand';
            transition: left 0.3s ease;
            z-index: 10;
        }

        .sidebar-wrapper:hover .sidebar {
            left: 0; /* Show sidebar on hover */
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
            display: flex;
            width: 100%;
            padding: 80px;
            margin-left: 0; /* Adjusted to prevent content from shifting */
            transition: margin-left 0.3s ease;
        }

        /* Shift content when sidebar is visible */
        .sidebar-wrapper:hover ~ .content {
            margin-left: 250px;
        }

        h1 {
            font-family: 'Merriweather';
            font-size: 30px;
            color: #510400;
            font-weight: bold;
            margin-bottom: 20px;
            margin-left: 50px;
        }

        .btn {
            background-color: transparent;
            border-color: #510400;
            color: #510400;
            font-family: 'Quicksand';
            border-radius: 5px;
            padding: 10px;
            width: 60%;
            margin-top: 10px;
            margin-left: 110px;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #510400;
            color: #fff;
        }

        .form-group {
            margin-bottom: 15px;
        }

        #username,
        #contactNumber,
        #password {
            width: 400px;
            padding-left: 20px;
            border-color: #510400;
            font-family: Quicksand;
            margin-left: 55px;
        }

        /* Feedback form styling */
        .feedback-form {
            margin-left: 80px;
            font-family: 'Merriweather';
            max-width: 300px;
        }

        .feedback-form h3 {
            font-family: 'Merriweather';
            color: #510400;
            font-weight: bold;
        }

        .star-rating {
            display: inline-flex; /* Make it inline-flex to align with text */
            gap: 3px; /* Adjust spacing between stars */
            font-size: 1.5em; /* Increase size if needed */
            color: #fff; /* Default color for unselected stars */
        }

        .star-rating .star.active,
        .star-rating .star:hover ~ .star {
            color: #fff; /* Gold color for selected stars */
        }

        .star-rating .star:hover,
        .star-rating .star.active ~ .star {
            color: #510400; /* Change color of previous stars on hover */
        }
       
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="images/logo.png" alt="Ventspace Logo" class="circular-square" style="border-radius: 50%;"> Ventspace
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="homepage.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="homepage.php">Pages</a></li>
                    <li class="nav-item"><a class="nav-link" href="homepage.php">Contact Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="homepage.php">About Us</a></li>
                </ul>
            </div>
        </div>
    </nav>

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

    <div class="content">
        <div>
            <h1>Personal Information</h1>
            <form id="profileForm">
                <div class="form-group">
                    <label for="username" style="margin-left:55px;">Username</label>
                    <input type="text" class="form-control" id="username" value="CurrentUsername" disabled>
                </div>

                <div class="form-group">
                    <label for="contactNumber" style="margin-left: 55px;">Contact Number</label>
                    <input type="text" class="form-control" id="contactNumber" value="CurrentContactNumber" disabled>
                </div>

                <div class="form-group">
                    <label for="password" style="margin-left: 55px;">Password</label>
                    <input type="password" class="form-control" id="password" value="CurrentPassword" disabled>
                </div>

                <button type="button" class="btn edit-btn" onclick="editProfile()">Edit</button>
                <button type="button" class="btn" onclick="deleteProfile()">Delete Account</button>
            </form>
        </div>

        <div class="feedback-form">
            <h3>Leave a Review</h3>
            <form>
                <label>Rating:</label>
                <div class="star-rating" style="display: flex; flex-direction: row;">
                <span class="star" data-value="1">&#9733;</span>
                <span class="star" data-value="2">&#9733;</span>
                <span class="star" data-value="3">&#9733;</span>
                <span class="star" data-value="4">&#9733;</span>
                <span class="star" data-value="5">&#9733;</span>
            </div>


                <div class="form-group">
                    <label>Tags (select what applies):</label><br>
                    <input type="checkbox" name="tags" value="Safe"> Safe
                    <input type="checkbox" name="tags" value="Bearable"> Bearable
                    <input type="checkbox" name="tags" value="Knowledgeable"> Knowledgeable
                </div>

                <div class="form-group">
                    <label for="comment">Comment:</label>
                    <textarea class="form-control" id="comment" style="background-color: #fff; font-family: Quicksand" rows="3" placeholder="Share your experience..."></textarea>
                </div>

                <button type="button" class="btn" onclick="submitFeedback()">Submit Feedback</button>
            </form>
        </div>
    </div>

    <script>
    document.querySelectorAll('.star').forEach((star, index, stars) => {
        star.addEventListener('click', () => {
            console.log(`Star ${stars.length - index} clicked`); // Adjust for reversed stars

            // Reset all stars to default state
            stars.forEach(s => s.classList.remove('active'));

            // Apply the active class to the clicked star and all stars before it
            stars.forEach((s, i) => {
                if (i >= index) { // Adjust for reversed order
                    s.classList.add('active');
                }
            });
        });
    });
    </script>

    <script>
window.onload = function() {
    fetch('getProfile.php')
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: data.error,
                });
                return;
            }

            if (data.username && data.contact_number) {
                document.getElementById('username').value = data.username;
                document.getElementById('contactNumber').value = data.contact_number;
                document.getElementById('password').value = ''; // Keep password blank for security
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'User data is missing or incomplete.',
                });
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: `An error occurred: ${error.message}`,
            });
            console.error('Error fetching profile:', error);
        });
};

function deleteProfile() {
    const password = prompt("Please enter your password to confirm deletion:");

    if (password) {
        const deleteData = { password: password };

        fetch('deleteProfile.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(deleteData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: 'Account deleted successfully!',
                }).then(() => {
                    window.location.href = 'logout.php'; // Redirect after deletion
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to delete account: ' + data.message,
                });
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'An unexpected error occurred.',
            });
            console.error('Error:', error);
        });
    } else {
        console.log("Password prompt was canceled.");
    }
}

function editProfile() {
    var contactNumberField = document.getElementById('contactNumber');
    var passwordField = document.getElementById('password');
    var editButton = document.querySelector('.edit-btn');

    if (editButton.innerText === 'Edit') {
        contactNumberField.disabled = false;
        passwordField.disabled = false;
        editButton.innerText = 'Save';
    } else {
        contactNumberField.disabled = true;
        passwordField.disabled = true;
        editButton.innerText = 'Edit';

        const updatedData = {
            contact_number: contactNumberField.value,
            password: passwordField.value
        };

        fetch('updateProfile.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(updatedData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: 'Profile updated successfully!',
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to update profile: ' + data.message,
                });
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'An unexpected error occurred.',
            });
            console.error('Error:', error);
        });
    }
}

function submitFeedback() {
    const selectedStar = document.querySelector('.star-rating .star.active');
    const rating = selectedStar ? selectedStar.getAttribute('data-value') : null;

    const tags = Array.from(document.querySelectorAll('input[name="tags"]:checked'))
        .map(tag => tag.value)
        .join(',');

    const comment = document.getElementById('comment').value;

    if (!rating) {
        Swal.fire({
            icon: 'warning',
            title: 'Warning!',
            text: 'Please select a rating.',
        });
        return;
    }

    fetch('submitFeedback.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ rating: parseInt(rating), tags: tags, comment: comment })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Feedback submitted successfully!',
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Error submitting feedback: ' + data.message,
            });
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'An unexpected error occurred.',
        });
        console.error('Error:', error);
    });
}

    </script>
</body>
</html>
