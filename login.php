<?php
session_start();
include "config.php";

if(isset($_POST["login"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];
    
    $stmt = $conn->prepare("SELECT user_id, full_name, password, role FROM users WHERE email = ?");
    $stmt ->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($user = $result->fetch_assoc()) {

if(password_verify(
$password,
$user["password"]
)){


$_SESSION["user_id"]= $user["user_id"];

$_SESSION["fullname"]= $user["full_name"];

$_SESSION["role"]= $user["role"];

header(
"Location: index.php");
exit();

}
    }

echo "Password is Wrong, Try Again";
}

?>


<!DOCTYPE html>
<html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Solitty KasiConnect</title>

<style>
  body {
            font-family: Arial, sans-serif;
            background:linear-gradient(135deg, #FF9A00, #FF4E50, #F9D423);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background: white;
            padding: 30px;
            width: 350px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        h2 {
            margin-bottom: 10px;
        }

        p {
            color: #777;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #FF4E50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #FF9A00;
        }

        .links {
            margin-top: 15px;
            font-size: 14px;
        }

        .links a {
            text-decoration: none;
            color: #2E86C1;
        }
    
    .login-container{
        animation: fadeIn 5s ease-in-out; }
        @keyframes fadeIn{
            from{
                opacity: 0 ;
                transform: translate(25px);
            }
            to{
                opacity: 1;
                transform: translate(0);
            }
        }
        h2 {
            animation: glow 2s infinite alternate;
        }
        @keyframes glow{
            from{
                opacity: 0;
            }
            to{
                opacity: 1;
                text-shadow: 0 0 10px white, 0 0 20px #FF9A00;
            }
            
        }
        button{
            transition: 0.5s;
        }
        button:hover{
            transform: scale(1.05);

        }

</style>
</head>
<body>

    <div class="login-container">
        <h2>Solitty KasiConnect</h2>
        <p>Login to your account</p>

        <form method="POST">
            <input type="email" 
            name="email" 
            placeholder="Email Address" 
            required>

            <input type="password"  
            name="password"
             placeholder="Soso1234#"
              required>

            <button type="submit" 
            name="login">
            Login
        </button>
        </form>

        <div class="links">
            <p><a href="#">Forgot Password?</a></p>
            <p>Don't have an account? <a href="register.php">Register</a></p>
        </div>
    </div>

</body>
</html>