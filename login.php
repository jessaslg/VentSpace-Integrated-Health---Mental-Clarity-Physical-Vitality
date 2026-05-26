<?php
include 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginInput = $_POST['username'];
    $password = $_POST['password'];

    // Query to get the user based on username, email, or contact_number
    $query = "SELECT user_Id, password FROM user_Table WHERE username = ? OR email = ? OR contact_number = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sss', $loginInput, $loginInput, $loginInput);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {
            // Set session user_id
            $_SESSION['user_id'] = $user['user_Id'];

            // Log the "Log In" action
            $action = 'Log In';
            $sql = "INSERT INTO activity_log (user_id, action) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("is", $_SESSION['user_id'], $action);
            $stmt->execute();

            // Check if the user is the admin (user_Id = 1)
            if ($user['user_Id'] == 1) {
                header('Location: admin_dashboard.php');
                exit();
            } else {
                // Redirect regular users to the post page
                header('Location: post.php');
                exit();
            }
        } else {
            // Incorrect password
            $_SESSION['error_message'] = 'Incorrect password. Please try again.';
        }
    } else {
        // User not found
        $_SESSION['error_message'] = 'User not found.';
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="images/logo.png" alt="Ventspace Logo" class="circular-square" style="border-radius: 50%;">
    <title>Welcome | Log in</title>

    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400&family=Quicksand:wght@400&family=Nerko+One&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            background-image: url(assets/LOGIN.png);
            background-size: cover;
            background-repeat: no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Quicksand', sans-serif;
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
            background-image: url(images/nobg.png);
            background-size: 100px; 
            background-repeat: no-repeat;
            background-position: 180px 90px;
        }

        .contain {
            width: 900px;
            height: 350px;
            max-width: 900px;
            max-height: 350px; 
            background: rgba(242, 236, 236, 0.25);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(14.1px);
            -webkit-backdrop-filter: blur(14.1px);
            padding: 20px; 
            margin: 100px; 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            align-items: center; 
            text-align: center; 
        }

        .context h1 {
            flex-grow: 1;
            margin-top: 20px;
            padding: 20px;
            font-family: "Merriweather";
            font-weight: bold;
            color: #510400;
            margin-top: 120px;
        }

        .context p {
            font-family: 'Quicksand';
            font-weight: 300;
            padding: 20px;
            padding-top: 0.2px;
            margin-bottom: 20px;
            color: white;
        }

        label {
            font-family: "Quicksand";
            color: #510400;
            font-size: 18px;
            margin-bottom: 5px;
        }

        .username-label, .password-label {
            margin-right: 250px;
        }

        .form-group {
            width: 120%;
            margin-bottom: 5px;
            margin-left: 10px;
        }

        .form-control {
            border-radius: 5px;
            padding: 10px;
            font-family: 'Quicksand';
            height: 40px;
            width: 320px;
            position: relative;
        }

        .form-control:focus {
            border-color: #354a21;
            box-shadow: none;
        }

        .password-container {
            position: relative;
        }

        .show-password {
            position: absolute;
            left: 280px;
            top: 54px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #510400;
        }

        .btn-submit {
            background-color: transparent;
            border-color: #510400;
            color: #510400;
            font-family: 'Quicksand';
            width: 100%;
            border-radius: 5px;
            padding: 10px;
        }

        .btn-submit:hover {
            background-color: #510400; 
            color: #fff; 
        }

        .alert {
            color: #510400; /* Bootstrap danger color */
            padding: 10px;
            text-align: center;
            margin-top: 10px;
            width: 320px; /* Same width as the input */
        }
    </style>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('password-icon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.classList.remove('bi-eye');
                passwordIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                passwordIcon.classList.remove('bi-eye-slash');
                passwordIcon.classList.add('bi-eye');
            }
        }
    </script>
</head>
<body>
    
<div class="container">
    <div class="context">
        <h1>Even the moon passes through the phases to return full.</h1>
        <p>-healing takes time</p>
    </div>
    <div class="contain"> 
        <form method="POST" action=""> 
            <div class="form-group">
                <label for="username" class="username-label">Email / Phone:</label>
                <input type="text" id="username" name="username" class="form-control" required>
            </div>
            <div class="form-group password-container">
                <label for="password" class="password-label">Password:</label>
                <input type="password" id="password" name="password" class="form-control" required>
                <i class="bi bi-eye show-password" id="password-icon" onclick="togglePassword()"></i>
            </div>

            
            <!-- Error message display area -->
            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert">
                    <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                </div>
            <?php endif; ?>
            <div class="signup-text" style="margin-top: 10px;">
                <p>Don't have an account? <a href="signup.php" style="color: #510400; text-decoration: underline;">Sign up</a></p>
            </div>
            <button type="submit" class="btn btn-submit">Sign In</button>
        </form>
    </div>
</div>

</body>
</html>
