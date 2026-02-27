<?php
session_start();
include 'db.php';

if (isset($_POST['submit'])) {
    // Get form inputs
    $email = $_POST['admin-id'];
    $pass = $_POST['password'];

    // Query to check email and password
    $query = "SELECT * FROM admin_details WHERE email = '$email' AND password = '$pass'";
    $result = $con->query($query);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Set session variables
        $_SESSION['name'] = $row['name'];
        $_SESSION['email'] = $row['email'];

        // Redirect to home page
        header("Location: home.php");
        exit();
    } else {
        echo "<p style='color: red;'>Incorrect email or password. Please try again.</p>";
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
        /* Add your CSS styles here */
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 0;
            height: 100vh;
        }

        nav {
            background-color: yellowgreen;
            width: 100%;
            padding: 10px 0;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
        }

        .nav-container {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .nav-item {
            list-style: none;
            margin: 0 20px;
        }

        .nav-link {
            text-decoration: none;
            color: #fff;
            font-size: 22px;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: #ffcc00;
        }

        form {
            background-color: pink;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            width: 30%;
            margin-top: 100px;
            text-align: center;
        }

        h1 {
            color: #333;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        input {
            width: 85%;
            padding: 10px;
            margin: 10px 0;
            border: 2px solid #6b46c1;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            background-color: #0c00f9;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            background-color: #0000c7;
        }

        .new-register-btn {
            margin-top: 20px;
        }

        .new-register-btn a {
            color: white;
            background-color: #ff0000;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        .new-register-btn a:hover {
            background-color: #16a085;
        }
    </style>
</head>
<body>
    <nav>
        <ul class="nav-container">
            <li class="nav-item"><a href="home.html" class="nav-link">Home</a></li>
            <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
            <li class="nav-item"><a href="reg.php" class="nav-link">Sign Up</a></li>
            <li class="nav-item"><a href="about.html" class="nav-link">About</a></li>
        </ul>
    </nav>
    <form method="POST">
        <h1>Admin Login</h1>
        <div class="form-group">
            <label for="admin-id">Admin ID</label>
            <input type="email" id="admin-id" name="admin-id" placeholder="Enter your ID" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
        </div>
        <button type="submit" name="submit">Submit</button>
    </form>
</body>
</html>
