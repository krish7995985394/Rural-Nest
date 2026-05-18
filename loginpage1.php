<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        body {
            
           
            
            font-family: Arial, sans-serif;
            display: flex;.background {
            position:fixed;
            height: 100%;
            width: 100%;
             background:url("ruralnest4.jpg");
            background-size: cover;
            background-position: center;
filter: blur(3px);
            
            
        }

            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            
            backdrop-filter: blur(0px);
            border-radius: 10px;
            box-shadow: -2px 0px 20px 11px rgba(10, 10, 10, 10);
            width: 400px;
            padding: 20px;
            text-align: center;
        }
        .login-container h1 {
            margin-bottom: 20px;
            color: white;
        }
        .login-container input {
            width:100% ;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .login-container button {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background: #ff7e5f;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        .login-container button:hover {
            background: #feb47b;
        }
        .login-container .links {
            margin-top: 10px;
            font-size: 14px;
        }
        .login-container .links a {
            color: #ff7e5f;
            text-decoration: none;
            margin: 0 5px;
        }
        .login-container .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="background"></div>
    <div class="login-container">
        <h1>Houseowners Login</h1>
        <form action="logincheck1.php" method="post" >
            <input type="tel" name="phonenumber" placeholder="Enter Phone Number" required>
            <input type="password" name="password" placeholder="Password" required>
             <button type="submit">Log In</button>
            <div class="links">
                <a href="forgotpasswordpage2.php">Forgot your password?</a>
                <a href="signup1.php">Sign Up</a>
            </div>
        </form>
    </div>
</body>
</html>