<?php
session_start();
include 'config.php'; // Ensure this file has the correct database credentials

$servername = "localhost"; // Update as necessary
$username = "root"; // Update as necessary
$password = ""; // Update as necessary
$dbname = "ventspacedb"; // Ensure this matches your database

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'] ?? null; // Assuming session stores user ID
// Query to fetch all entries for the user (optional filtering by user_id)
$sql = "SELECT entry_date, title, entry_content FROM journal_table";
if ($user_id) {
    $sql .= " WHERE user_Id = ?";
}

$stmt = $conn->prepare($sql);
if ($user_id) {
    $stmt->bind_param("i", $user_id);
}
$stmt->execute();
$result = $stmt->get_result();

// Fetch data and encode as JSON
$entries = [];
while ($row = $result->fetch_assoc()) {
    $entries[] = $row;
}

echo json_encode($entries);

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journal | VentSpace</title>
    <link href="https://fonts.googleapis.com/css2?family=Shadows+Into+Light&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="icon" href="images/logo.png" alt="Ventspace Logo" class="circular-square" style="border-radius: 50%;">
    <style>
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
        }


        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Merriweather";
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #fff;
        }

        /* Container */
        .container {
            width: 650px;
            height: 480px;
            background-color: #510400;
            border-radius: 15px;
            padding: 15px;
            color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
            margin-right: 280px;
        }

        /* Calendar Header */
        .calendar-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .calendar-header h3 {
            font-size: 1.5em;
            font-weight: bold;
            color: #fff;
            font-family: "Merriweather";
        }

        .calendar-header p {
            font-size: 1em;
            color: #E1D7D7;
            margin-top: 5px;
        }

        /* Calendar Date Picker */
        .calendar-date-picker {
            text-align: center;
            margin-bottom: 20px;
            font-family: 'Quicksand';
        }

        .calendar-date-picker input {
            padding: 5px;
            font-size: 1em;
            color: #510400;
            border-radius: 5px;
            border: 1px solid #fff;
        }

        /* Recent Entries */
        .entries-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 20px 0 10px;
            
        }

        .entries-header h3 {
            font-size: 1.1em;
            font-weight: bold;
            color: #fff;
        }

        .entries-header a {
            font-size: 0.9em;
            color: #fff;
            text-decoration: none;
        }

            #entries {
            max-height: 200px; /* Set the max height */
            overflow-y: auto; /* Enable vertical scrolling */
            padding-right: 10px;
        }

        .entry {
            background-color: #ffe9e2;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .entry p {
            font-size: 0.9em;
            color: #354a21;

        }

        .entry .date {
            font-size: 0.8em;
            color: #510400;
        }

        /* Footer Icons */
        .footer {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            margin-top: 20px;
            border-top: 1px solid #ddd;
        }

        .footer-icon {
            color: #354a21;
            font-size: 1.5em;
            cursor: pointer;
            margin-left: 300px;
        }

        /* Modal for adding entries */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            width: 80%;
            max-width: 300px;
            text-align: center;
        }

        .modal-content input,
        .modal-content textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        .modal-content button {
            padding: 10px 20px;
            background-color: #510400;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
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
                    <a class="nav-link" href="http://localhost/ventspace/post.php">
                        <i class="bi bi-house-heart-fill"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="http://localhost/ventspace/profile.php">
                        <i class="bi bi-person-circle"></i> Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="http://localhost/ventspace/journal.php">
                        <i class="bi bi-journal-text"></i> Journal
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="http://localhost/ventspace/community.php">
                        <i class="bi bi-person-hearts"></i> Community
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="">
                        <i class="bi bi-lungs-fill"></i> Physical
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="http://localhost/ventspace/settings.php">
                        <i class="bi bi-box-arrow-right"></i> Log Out
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="container">
        <!-- Calendar Header -->
        <div class="calendar-header">
            <h3>"Life is better when nobody knows <br>what you are doing."</h3>
            <p id="selected-date">Today: <span id="current-date"></span></p>
        </div>

        <!-- Calendar Date Picker -->
        <div class="calendar-date-picker">
            <input type="date" id="date-picker" onchange="selectDate(event)">
        </div>

        <!-- Recent Entries -->
        <div class="entries-header">
            <h3>Recent Entries</h3>
            <a href="#" onclick="viewAllEntries()">See All</a>
        </div>

        <div id="entries"></div>

        <!-- Footer Icons -->
        <div class="footer">
            <div class="footer-icon" onclick="showModal()"><i class="bi bi-patch-plus-fill"></i></div>
        </div>
    </div>

    <!-- Modal for Adding Entries -->
<div class="modal" id="modal">
    <div class="modal-content">
        <h3>Add Entry</h3>
        <form id="entryForm" onsubmit="addEntry(event)">
            <input type="text" id="entry-title" name="title" placeholder="Title" required>
            <textarea id="entry-content" name="entry_content" placeholder="Your entry..." required></textarea>
            <button type="submit">Save</button>
        </form>
        <div class="close">
            <span class="close-button" id="close-modal" onclick="closeModal()">
                <i class="bi bi-x"></i>
            </span>
        </div>
    </div>
</div>

<script>
    // Function to show the modal
    function showModal() {
        document.getElementById('modal').style.display = 'flex';
    }

    // Function to close the modal
    function closeModal() {
        document.getElementById('modal').style.display = 'none';
    }

    // Function to handle form submission
    function addEntry(event) {
        event.preventDefault(); // Prevent the form from reloading the page

        const title = document.getElementById('entry-title').value.trim();
        const content = document.getElementById('entry-content').value.trim();

        if (title === '' || content === '') {
            alert('Please fill in both title and content.');
            return;
        }

        // Send data to save_journal_entry.php using fetch API
        fetch('save_journal_entry.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `title=${encodeURIComponent(title)}&entry_content=${encodeURIComponent(content)}`
        })
        .then(response => response.text())
        .then(data => {
            console.log(data); // Log the server response for debugging

            // Display confirmation message if saved successfully
            if (data.includes("Entry saved successfully")) {
                // Add entry to the page immediately
                const entriesContainer = document.getElementById('entries');
                const entryDiv = document.createElement('div');
                entryDiv.className = 'entry';
                entryDiv.innerHTML = `
                    <p>${title}</p>
                    <p>${content}</p>
                    <p class="date">${new Date().toLocaleDateString()}</p>
                `;
                entriesContainer.appendChild(entryDiv);

                // Clear the input fields
                document.getElementById('entry-title').value = '';
                document.getElementById('entry-content').value = '';

                // Close the modal
                closeModal();
            } else {
                alert('Failed to save entry. Please try again.');
            }
        })
        .catch(error => console.error('Error:', error));
    }

    const MAX_DISPLAY_ENTRIES = 3;

function viewAllEntries() {
    fetch('get_journal_entries.php')
        .then(response => response.json())
        .then(entries => {
            const entriesContainer = document.getElementById('entries');
            entriesContainer.innerHTML = ''; // Clear existing entries

            // Show only the first few entries initially
            const displayedEntries = entries.slice(0, MAX_DISPLAY_ENTRIES);
            displayedEntries.forEach(entry => {
                const entryDiv = document.createElement('div');
                entryDiv.className = 'entry';
                entryDiv.innerHTML = `
                    <p class="date">${entry.entry_date}</p>
                    <p>${entry.title}</p>
                    <p>${entry.entry_content}</p>
                `;
                entriesContainer.appendChild(entryDiv);
            });

            // Show a "Load More" button if there are more entries
            if (entries.length > MAX_DISPLAY_ENTRIES) {
                const loadMoreButton = document.createElement('button');
                loadMoreButton.textContent = 'Load More';
                loadMoreButton.className = 'load-more-button';
                loadMoreButton.onclick = () => loadMoreEntries(entries, entriesContainer, loadMoreButton);
                entriesContainer.appendChild(loadMoreButton);
            }
        })
        .catch(error => console.error('Error fetching entries:', error));
}

function loadMoreEntries(entries, entriesContainer, loadMoreButton) {
    // Append the remaining entries
    const remainingEntries = entries.slice(MAX_DISPLAY_ENTRIES);
    remainingEntries.forEach(entry => {
        const entryDiv = document.createElement('div');
        entryDiv.className = 'entry';
        entryDiv.innerHTML = `
            <p class="date">${entry.entry_date}</p>
            <p>${entry.title}</p>
            <p>${entry.entry_content}</p>
        `;
        entriesContainer.appendChild(entryDiv);
    });

    // Remove the "Load More" button after loading all entries
    loadMoreButton.remove();
}
</script>

</body>
</html>
