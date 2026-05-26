<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href= "images/logo.png" alt="Ventspace Logo" class="circular-square" style="border-radius: 50%;">

    <title>Privacy Policy | Ventspace</title>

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
            border-radius: 50%; 
        }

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
      
    <section id="privacy" style="background-color: #E1D7D7;">
        <div class="container privacy-text">
            <h1 style="color: #510400; font-family: 'Merriweather'; margin-left: 20px; padding-top: 40px;">Privacy Policy</h1>
            <p style="font-family: 'Quicksand'; margin-left: 20px; text-align: justify; padding-top: 1px;">
                At VentSpace, we are committed to protecting your privacy. This Privacy Policy explains how we collect, use, and protect your information when you use our platform.
            </p>
            <p style="font-family: 'Quicksand'; margin-left: 20px; text-align: justify;">
                <strong>1. Information Collection</strong><br>
                We collect personal information that you provide to us when creating an account, such as your name, email, and contact details. This information is used to enhance your experience and provide you with our services.
            </p>
            <p style="font-family: 'Quicksand'; margin-left: 20px; text-align: justify;">
                <strong>2. Information Usage</strong><br>
                We use your personal information to manage your account, communicate with you, and improve the platform. Your information is confidential and will not be shared with third parties without your consent, except when required by law.
            </p>
            <p style="font-family: 'Quicksand'; margin-left: 20px; text-align: justify;">
                <strong>3. Security</strong><br>
                We take the security of your information seriously and implement various measures to protect your data from unauthorized access or disclosure.
            </p>
            <p style="font-family: 'Quicksand'; margin-left: 20px; text-align: justify;">
                <strong>4. Changes to This Policy</strong><br>
                We may update this Privacy Policy from time to time. We encourage you to review it periodically to stay informed about how we are protecting your information.
            </p>
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <p>&copy; 2024 VentSpace. All rights reserved.</p>
            <ul class="footer-links">
                <li><a href="http://localhost/ventspace/privacy%20policy.php">Privacy Policy</a></li>
                <li><a href="http://localhost/ventspace/termsandcondition.php">Terms and Conditions</a></li>
            </ul>
            <div class="footer-socials">
                <a href="
                https://www.facebook.com/profile.php?id=61566954850512&mibextid=ZbWKwL" class="bi bi-facebook"></a>
                <a href="https://x.com/VentSpace19?t=qz2Y9NDrkChYaTyiVLK1Og&s=09" class="bi bi-twitter"></a>
                <a href="" class="bi bi-instagram"></a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-7dX2HUJv0t59KeG6gvv3JZBX4Y+4rHfPbXnhKHIVrN5AwOskhoSjp4XfOKzKrPzM" crossorigin="anonymous"></script>
</body>
</html>
