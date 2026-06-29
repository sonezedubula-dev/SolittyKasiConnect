<?php
include "config.php";

if(isset($_POST["register"])){

    $name = $_POST["fullname"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];
    $role = $_POST["role"];

    if($password !== $confirm){
        die("Passwords do not match");
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT email FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        die("Email already exists");
    }

    $stmt = $conn->prepare("INSERT INTO users(full_name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $password, $role);

    if($stmt->execute()){
        header("Location: login.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Solitty KasiConnect</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #FF9A00, #FF4E50, #F9D423);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .register-container {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .register-container h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }

        .register-container p {
            text-align: center;
            color: #666;
            margin-bottom: 20px;
            font-size: 16px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }
        input,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }
        .role-group {
            margin-bottom: 15px;
        }

        .role-group label {
            font-weight: bold;
            display: inline;
            margin-left: 10px;
        }

        .role-option {
            display: inline-table;
            align-items: center;
            margin-bottom: 10px;
            
        }

        button {
            margin-top: 10px;
            width: 100%;
            background: #FF4E50;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #FF9A00;
        }
.login-link {
            text-align: center;
            margin-top: 15px;
            font-size: 15px;
        }

        .login-link a {
            color: #FF4E50;
            text-decoration: none;
            font-weight: bold;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .register-container{
            animation: fadeIn 5s ease-in-out;
        }
        @keyframes fadeIn{
            from{
                opacity: 0;
                transform: translate(25px);
            }
            to{
                opacity: 1;
                transform: translate(0);
            }
        }
        h1{
            animation: glow 2s infinite alternate;
        }
        @keyframes glow{
            from{
                opacity:0;
            }
            to{
                opacity: 0.8;
                text-shadow: 0 0 10px white, 0 0 20px #FF4E50
            }
        }
        button {
             transition: 0.5s;
            }
            button:hover{
                transform: scale(1.05);
            }

    </style>
</head>
<body>

    <div class="register-container">
        <h1>Solitty KasiConnect</h1>
        <p>Create your account to start buying or selling </p>

        <form method="POST">
            <label for="fullname">Full Name:</label>
            <input type="text" id="fullname" name="fullname" placeholder="Diddy" required>

            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" placeholder="soso@gmail.com" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter password" required>

            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm password" required>

            <div class="role-group">
                <label>Select Role:</label>
                <div class="role-option">
                    <input type="radio" id="buyer" name="role" value="Buyer" required>
                    <label for="buyer">Buyer</label>
                </div>
                <div class="role-option">
                    <input type="radio" id="seller" name="role" value="Seller" required>
                    <label for="seller">Seller</label>
                </div>
            </div>

            <button type="submit" name="register">Register</button>

            <div class="login-link">
                Already have an account? <a href="login.php">Login</a>
            </div>
        </form>
    </div>

</body>
</html>