<?php
// Database credentials
$host = 'localhost'; 
$dbname = 'VentSpaceDB';
$username = 'root'; 
$password = ''; 

try {
    // Create a new PDO instance
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve form data
        $name = $_POST['name'];
        $contact_number = $_POST['phone'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm-password'];

        // Ensure passwords match
        if ($password !== $confirm_password) {
            echo "<script>alert('Passwords do not match.');</script>";
        } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]{8,}$/', $password)) {
            echo "<script>alert('Password must be at least 8 characters long, including at least one uppercase letter, one lowercase letter, and one number.');</script>";
        } else {
            // Check if the contact number already exists
            $stmt = $conn->prepare("SELECT COUNT(*) FROM user_Table WHERE contact_number = ?");
            $stmt->execute([$contact_number]);
            $count = $stmt->fetchColumn();

            if ($count > 0) {
                echo "<script>alert('This contact number is already registered. Please use a different one.');</script>";
            } else {
                // Hash the password before storing it
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Generate a random username from fruits/vegetables
                $fruits_and_vegetables = ['Apple', 'Banana', 'Carrot', 'Grape', 'Honeydew', 'Lettuce', 'Strawberry', 'Raspberry', 'Cucumber'];
                $random_item = $fruits_and_vegetables[array_rand($fruits_and_vegetables)];
                $random_number = rand(1000, 9999);
                $username = $random_item . $random_number;

                $email = $username . '@ventspace.com';

                $stmt = $conn->prepare("INSERT INTO user_Table (username, contact_number, password, email) VALUES (?, ?, ?, ?)");
                $stmt->execute([$username, $contact_number, $hashed_password, $email]);

                // Show a confirmation alert with the generated username
                echo "<script>alert('Registration successful! Your username is: $username and your email is: $email'); window.location.href='http://localhost/ventspace/login.php';</script>";
            }
        }
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href= "images/logo.png" alt="Ventspace Logo" class="circular-square" style="border-radius: 50%;">
    <title>Sign up | Ventspace</title>

    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400&family=Quicksand:wght@400&family=Nerko+One&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            background-color:  #789B67;
            background-repeat: no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 1100px;
            height: 500px; 
            background: rgba(255, 255, 255, 0.04);
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 2);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }

        .left-container {
            height: 430px;
            width: 530px;
            background: rgba(242, 236, 236, 0.25);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(14.1px);
            -webkit-backdrop-filter: blur(14.1px);
            padding: 20px; 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            align-items: center; 
            text-align: center; 
            background-image: url(assets/LOGIN.png);
            background-size: cover;
        }

        h1 {
            font-family: "Merriweather";
            color: #510400;
            font-weight: bold;
        }

        .contain {
            height: 430px;
            width: 530px;
            background: rgba(242, 236, 236, 0.25);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(14.1px);
            -webkit-backdrop-filter: blur(14.1px);
            padding: 20px; 
            display: flex; 
            flex-direction: column; 
            justify-content: flex-start;
            align-items: flex-start;
            text-align: left; 
            position: relative;
        }

        form {
            width: 100%;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .form-group {
            width: 100%;
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            color: #510400;
            text-align: left;
            margin-bottom: 1px; 
            margin-left: 26px;
        }

        .form-group input {
            width: 90%;
            padding-left: 10px;
            margin-left: 22px;
        }

        .form-group:last-child {
            margin-top: auto; 
            display: flex;
            justify-content: center;
            width: 100%;
            margin-left: 115px;
        }

        .btn-submit {
            border-color: #510400; 
            color: #510400;
            font-family: 'Quicksand'; 
            width: 50%;
            background-color: transparent;
         
        }

        .btn-submit:hover {
            background-color: #510400; 
            color: #fff; 
        }

        .show-password {
            position: absolute;
            right: 60px;
            top: 70%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #510400;
        }

        .form-group.position-relative {
            position: relative;
        }

    </style>
</head>
<body>
    
<div class="container">
    <div class="left-container" style="padding-left: 30px; padding-bottom: 250px; ">
        <h1>"Don't be ashamed of your story. It will inspire others"</h1>
    </div>
    <div class="contain"> 
        <form action="" method="POST">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="tel" id="phone" name="phone" class="form-control" pattern="09[0-9]{9}" maxlength="11" title="Please enter a valid phone number (e.g., 09913359846)" required>
            </div>
           <div class="form-group position-relative">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" class="form-control" required 
                       pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]{8,}$"
                       title="Password must be at least 8 characters long, including at least one uppercase letter, one lowercase letter, and one number.">
                       <i class="bi bi-eye show-password" id="password-icon" onclick="togglePassword()"></i>
            </div>
            <div class="form-group">
                <label for="confirm-password">Confirm Password:</label>
                <input type="password" id="confirm-password" name="confirm-password" class="form-control" required>
            </div>
            <div class="signup-text" style="padding-left: 25px; margin-bottom: 5px;" >
                <p>Already have an account? <a href="login.php" style="color: #510400; text-decoration: underline;">Sign in</a></p>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-submit">Sign Up</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('phone').addEventListener('input', function (e) {
        let phoneInput = e.target;
        phoneInput.value = phoneInput.value.replace(/[^0-9]/g, ''); // Remove non-numeric characters
        if (phoneInput.value.length > 11) {
            phoneInput.value = phoneInput.value.slice(0, 11); // Limit to 11 digits
        }
    });

    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggle-password');
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        toggleIcon.classList.toggle('bi-eye');
        toggleIcon.classList.toggle('bi-eye-slash');
    }

    function sendOTP($contact_number, $otp) {
    $apiKey = "YOUR_INFOBIP_API_KEY";
    $baseUrl = "https://api.infobip.com";
    $sender = "Ventspace"; // Your sender ID (alphanumeric)

    $url = $baseUrl . "/sms/2/text/advanced";
    $data = [
        "messages" => [
            [
                "from" => $sender,
                "destinations" => [
                    ["to" => $contact_number]
                ],
                "text" => "Your Ventspace OTP code is: $otp. It will expire in 5 minutes."
            ]
        ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: App $apiKey",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    $response = curl_exec($ch);
    curl_close($ch);

    return $response;
}
</script>
</body>
</html>
