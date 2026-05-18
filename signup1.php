<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Page</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e0f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }

        h1 {
            margin-bottom: 20px;
            color: #00796b;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #004d40;
        }

        .form-group input[type="text"],
        .form-group input[type="tel"],
        .form-group input[type="password"],
        .form-group input[type="email"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #00796b;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }

        .form-group input[type="submit"] {
            background-color: #00796b;
            color: #ffffff;
            border: none;
            padding: 15px;
            text-transform: uppercase;
            font-size: 16px;
            cursor: pointer;
            border-radius: 4px;
            width: 100%;
            transition: background-color 0.3s;
        }

        .form-group input[type="submit"]:hover {
            background-color: #004d40;
        }

        .form-group input[type="submit"]:active {
            background-color: #003d33;
        }

        .form-group a {
            color: #00796b;
            text-decoration: none;
        }

        .form-group a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Sign Up</h1>
        <form  action="houseownersignup.php" method="POST">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" placeholder="Enter your  name" required>
               
            </div>
            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="tel" id="phonenumber" name="phonenumber" placeholder="Enter your phone number" required>
            </div>
                                    <div class="form-group">
                <label for="password_1">Create Password:</label>
                <input type="password" id="createpassword"  name="createpassword" placeholder="Create password" required>
                
            </div>
<div class="form-group">
                <label for="password_1">Confirm Password:</label>
                <input type="password" id="confirmpassword"  name="confirmpassword" placeholder="Confirm password" required>
                
            </div>
            <div class="form-group">
                <input type="submit" name="submit" value="submit">
            </div>
            <div class="form-group">
                <p>Already have an account? <a href="loginpage1.php">Login</a></p>
            </div>
        </form>
</body>
</html>
