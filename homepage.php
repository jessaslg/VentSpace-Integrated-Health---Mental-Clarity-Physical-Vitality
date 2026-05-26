<?php
// Include the configuration file
include 'config.php';

// Ensure connection is initialized
if (!$conn) {
    die("Database connection not initialized.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href= "images/logo.png" alt="Ventspace Logo" class="circular-square" style="border-radius: 50%;">
 
    <title>Ventspace | Homepage</title>

    <link href="https://fonts.googleapis.com/css2?family=Shadows+Into+Light&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather&display=swap" rel="stylesheet"> <!-- Add Merriweather -->
    <link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet"> <!-- Add Quicksand -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        html {
            scroll-behavior: smooth;
        }
        section {
            padding: 100px 0;
        }
        #home {
            background-color: #E1D7D7;
            height: 600px; 
            display: flex; 
            align-items: center; 
            padding: 40px 0;
        }
        #home-image {
            background-image: url(images/stigma.jpg);
            background-position: right center; 
            background-repeat: no-repeat;
            background-size: contain; 
            height: 100%;
            width: 500px; 
            flex-shrink: 0; 
            margin-left: 20px; 
            margin-right: 20px;
            margin-top: 40px;
        }
        #pages {
            background-color: #e9ecef;
            height: 580px;
        }
        #contact {
            background-color: #E1D7D7;
        }
        #about {
            background-color: #e9ecef;
        }
        #team {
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

        .navbar-brand{
            font-family: 'Quicksand';
            color: #E1D7D7;
        }

        .navbar-brand:hover{
            color: #510400 !important; 
        }
        .circular-square { 
            border-radius: 50%; }

        .container.home-text {
            font-family: 'Merriweather', 'Quicksand';
            text-align: justify; 
            margin-right: 20px; 
           
        }

        .container.home-text h1 {
            font-family:  'Merriweather';
            text-align: justify; 
            margin-left: 20px;
            margin-top: 60px;
            color: #510400;
        }

        .container.home-text p {
            font-family: 'Quicksand';
            padding-top: 10px;
            text-align: justify; 
            margin-left: 20px;
        }

        .container.about-text p {
            font-family: 'Quicksand';
        }


        .container.contact-text p {
            font-family: 'Quicksand';
        }

        .container.contact-text h1 {
            font-family: 'Merriweather';
           
        }

        .container.team-text p {
            font-family: 'Quicksand';
        }

        .container.team-text h1, h5 {
            font-family: 'Merriweather';
           
        }
        @media (min-width: 576px) {
            section {
                padding: 80px 0;
            }
        }

        @media (min-width: 768px) {
            section {
                padding: 70px 0;
            }
        }

        @media (min-width: 992px) {
            section {
                padding: 60px 0;
            }
        }

        @media (min-width: 1200px) {
            section {
                padding: 50px 0;
            }
        }

        @media (min-width: 1400px) {
            section {
                padding: 40px 0;
            }
        }

        .team-member {
            text-align: center;
            margin: 15px;
        }

        .team-member img {
         
            width: 200px;
            height: 200px;
        }
        
        .custom-signin-btn {
        color: #510400; 
        border-color: #510400; 
        margin-top: 10px; 
        padding: 10px 20px; 
        font-size: 16px; 
        font-family: 'Quicksand', sans-serif; 
        transition: background-color 0.3s, color 0.3s; 
        background-color: transparent; 
        margin-left: 20px;
    
}

    .custom-signin-btn:hover {
    background-color: #510400; 
    color: #fff; 
}


    .custom-btn {
    color: #510400; 
    background-color: #789B67; 
    border-color: #510400;
    font-family: 'Quicksand', sans-serif;
    transition: background-color 0.3s, color 0.3s; 
}

.custom-btn:hover {
    background-color:  #510400;
    color: #789B67; 
}


.card-body {
    height: 200px; 
    overflow-y: auto; /* Enable vertical scrolling when content exceeds the height */
}



.custom-icon {
background-color: #510400; 

}

footer {
    background-color: #354a21; /* Dark background color */
    color: #E1D7D7; /* Light text color */
    padding: 20px 0;
    text-align: center;
}

.footer-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.footer-content p {
    margin: 0;
    font-family: 'Quicksand', sans-serif;
}

.footer-links {
    list-style-type: none;
    padding: 0;
    margin: 20px 0;
}

.footer-links li {
    display: inline;
    margin: 0 15px;
}

.footer-links a {
    color: #E1D7D7; /* Link color */
    text-decoration: none;
    font-family: 'Quicksand', sans-serif;
}

.footer-links a:hover {
    color: #510400; /* Hover color */
}

.footer-socials a {
    color: #E1D7D7;
    font-size: 24px;
    margin: 0 10px;
    text-decoration: none;
}

.footer-socials a:hover {
    color: #510400; /* Hover color for social media icons */
    
}

.card-body {
    height: 200px; 
    overflow-y: auto; /* Enable vertical scrolling when content exceeds the height */
}


    </style>
</head>
<body>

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
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#pages">Pages</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home">
        <div class="container home-text">
            <h1>You deserve all the small things, big things, and everything in between</h1>
            <p><b style="color: #510400;">Break the Stigma!</b> Join VentSpace, where you can express yourself freely and connect with others who understand your journey. Share your thoughts, experiences, and feelings in a safe, supportive environment that encourages openness and healing. Together, we can create a community that lifts each other up and breaks down the barriers surrounding mental health."</p>
            <a href="http://localhost/ventspace/login.php" class="btn custom-signin-btn" style="width: 25%;">Get Started</a>

            </div>
            
        <div id="home-image"></div> 
    </section>    

    <section id="pages" style="margin-top: 30px; margin-bottom: 50px; background-color: white;">
    <div class="row">
        <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <?php
                $sql = "SELECT COUNT(*) as count FROM articles";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();
                $totalArticles = $row['count'];
                $totalPages = ceil($totalArticles / 3); // Assume 3 cards per slide

                for ($i = 0; $i < $totalPages; $i++) {
                    echo '<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="' . $i . '" class="' . ($i === 0 ? 'active' : '') . '" aria-current="true" aria-label="Slide ' . ($i + 1) . '" style="background-color: #510400;"></button>';
                }
                ?>
            </div>
            <div class="carousel-inner">
                <?php
                $sql = "SELECT * FROM articles";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    $slideIndex = 0;
                    $cardIndex = 0;

                    while ($row = $result->fetch_assoc()) {
                        if ($cardIndex % 3 === 0) {
                            echo '<div class="carousel-item ' . ($slideIndex === 0 ? 'active' : '') . '"><div class="row justify-content-center">';
                        }

                        // Card content
                        echo '<div class="card"style="width: 18rem; margin: 15px; padding-top: 10px; background-color: #789B67; color: white border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">';
                        echo '<img src="uploads/' . htmlspecialchars($row['image']) . '" class="card-img-top" alt="Article Image" style="height: 260px; width: 100%; object-fit: cover; border-radius: 10px 10px 0 0;">';
                        echo '<div class="card-body" style="padding: 15px; font-family: \'Quicksand\', sans-serif;">';
                        echo '<h5 class="card-title" style="font-family: \'Merriweather\', serif; color: #510400;">' . htmlspecialchars($row['title']) . '</h5>';
                        echo '<p class="card-text" style="font-size: 0.9rem; color: white; line-height: 1.5;">' . htmlspecialchars($row['description']) . '</p>';
                        echo '<a href="' . htmlspecialchars($row['link']) . '" class="btn custom-btn" style="font-family: \'Quicksand\', sans-serif;">Find Out More</a>';
                        echo '</div></div>';

                        $cardIndex++;

                        if ($cardIndex % 3 === 0 || $cardIndex === $totalArticles) {
                            echo '</div></div>';
                            $slideIndex++;
                        }
                    }
                } else {
                    echo '<p>No articles found.</p>';
                }
                ?>
            </div>

            <div style="margin-top: 30px;">
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon custom-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                    <span class="carousel-control-next-icon custom-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </div>
</section>

      
    <section id="about">
        <div class="container about-text">
            <h1 style="color: #510400;">About Us</h1>
            <p>VentSpace is a welcoming community for anyone facing mental health challenges. We believe that everyone deserves a safe space to share their thoughts and feelings without judgment.
                Our mission is to break the stigma around mental health by encouraging openness and support. We provide resources, personal journals, and a chance to connect with others who understand your experiences.
                Join us in creating a caring environment where we can all find strength and healing together.
            </p>
        </div>
    </section>
    
    <section id="team">
        <div class="container team-text">
            <h1 style="color: #510400;">Developers</h1>
            <div class="row">
                <div class="col team-member text-center"> <!-- Adjusted class -->
                    <img src="images/jessa.png" alt="Jessa" />
                    <h5 style="color: #510400;">Jessa</h5>
                    <p>Team Leader, Back-End & Front-end Developer </p>
                </div>
                <div class="col team-member text-center"> <!-- Adjusted class -->
                    <img src="images/jude.png" alt="Jude" />
                    <h5 style="color: #510400;">Jude Daniel</h5>
                    <p>Analyst and Documentation</p>
                </div>
                <div class="col team-member text-center"> 
                    <img src="images/janelle.png" alt="Janelle" />
                    <h5 style="color: #510400;">Janelle</h5>
                    <p>Back-end Developer</p>
                </div>
            </div>
        </div>
    </section>    

    <footer>
        <div class="footer-content">
            <p>&copy; 2024 VentSpace. All Rights Reserved.</p>
            <ul class="footer-links">
                <li><a href="http://localhost/ventspace/privacy%20policy.php">Privacy Policy</a></li>
                <li><a href="http://localhost/ventspace/termsandcondition.php">Terms of Service</a></li>
                <li><a href="http://localhost/ventspace/homepage.php#contact">Contact Us</a></li>
            </ul>
            <div class="footer-socials">
                <a href="
                https://www.facebook.com/profile.php?id=61566954850512&mibextid=ZbWKwL" class="btn" target="_blank"><i class="bi bi-facebook"></i></a>
                <a href="https://x.com/VentSpace19?t=qz2Y9NDrkChYaTyiVLK1Og&s=09" class="btn" target="_blank"><i class="bi bi-twitter"></i></a>
                <a href="" class="btn" target="_blank"><i class="bi bi-instagram"></i></a>
            </div>
            
    </footer>    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>