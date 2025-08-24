<?php
session_start();

// Define your admin username and password
$admin_username = "admin";
$admin_password = "password";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if username and password are correct
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == $admin_username && $password == $admin_password) {
        // If username and password are correct, redirect to the next page (e.g., teacher.php)
        header("Location: teacher.php");
        exit;
    } else {
        // If username or password is incorrect, show error message
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            
            background-image: url(https://wallpaperaccess.com/full/9324301.jpg);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: white;
        }
        .login-container {
            
            background-image: url(https://wallpaperaccess.com/full/9324301.jpg);
            padding: 65px;
            border-radius: 25px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            color: white;
        }
        h2{
            background-image: url(https://wallpaperaccess.com/full/9324301.jpg);
            color: white;
            width: 100%;
            padding: 10px;
            margin-bottom: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        
        label {
            font-weight: bold;
            background-image: url(https://wallpaperaccess.com/full/9324301.jpg);
        }
        input[type="text"],
        input[type="password"],
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            background-image: url(https://wallpaperaccess.com/full/9324301.jpg);
            color: white;
        }
        input[type="submit"] {
            
            background-image: url(https://wallpaperaccess.com/full/9324301.jpg);
            color: white;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            color: white;
            background-image: url(https://wallpaperaccess.com/full/9324301.jpg);
        }
        .error {
            color:black;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        <?php if (isset($error)) { ?>
            <p class="error"><?php echo $error; ?></p>
        <?php } ?>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <label for="username">Username:</label><br>
            <input type="text" id="username" name="username" required><br><br>
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" required><br><br>
            <input type="submit" value="Login">
        </form>
    </div>
</body>
</html>
