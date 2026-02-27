<?php
session_start();
include 'db.php';

if(isset($_POST['submit'])) {
    $voterid = $_POST['voterid'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $sql = "SELECT * FROM userdetails WHERE voter_id = '$voterid' AND name = '$name' AND email = '$email'";
    $result = mysqli_query($con, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $_SESSION['voterid'] = $voterid;
        $_SESSION['email'] = $email;
        echo "Login Successful";
        header("Location: voting.php");
        exit();
    } else {
        echo "Invalid credentials! Please try again or register.";
    }
}

if(isset($_POST['check'])){
    $mail=$_POST['new-email'];
    $sql = $con->query("SELECT * from userdetails where email = '$mail'");
    if($sql->num_rows){
        $fetch = $sql->fetch_assoc();
        $voteid = $fetch['voter_id'];
        echo $voteid;
    }else{
        echo "Email not exist";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="login.css">
    <title>Login Page</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
        }

        nav {
            background-color: yellowgreen;
            margin: 0;
            padding: 10px 0;
            width: 100%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .nav-item {
            list-style: none;
            margin: 0 20px;
        }

        .nav-link {
            text-decoration: none;
            color: white;
            font-size: 18px;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: #ffcc00;
        }

        .login-container {
            width: 300px;
            margin: 100px auto; /* Adjust for fixed nav height */
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: lightgrey;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 8px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: blue;
        }

        .new-registration {
            text-align: center;
            margin-top: 15px;
        }

        .new-registration a {
            color: #007bff;
            text-decoration: none;
        }

        .new-registration a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav>
        <ul class="nav-container">
            <li class="nav-item"><a href="home.html" class="nav-link"><a href="home.html "> Home</a></a></li>
            <li class="nav-item"><a href="#login" class="nav-link">  <a href="login.php"> Login</a></a></li>
            <li class="nav-item"><a href="#signup" class="nav-link"> <a href="reg.php"> Sign Up</a></a></li>
            <li class="nav-item"><a href="#about" class="nav-link"> <a href="about.html"> About</a></a></li>
        </ul>
    </nav>

    <!-- Login Form -->
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login and View Voter ID</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            text-align: center;
        }

        .login-container {
            width: 300px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            background-color: #f9f9f9;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            padding: 10px 15px;
            margin-top: 10px;
            border: none;
            border-radius: 5px;
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        #formContainer {
            display: none; /* Initially hidden */
            width: 300px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ddd;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <!-- Login Form -->
    <div class="login-container">
        <h2>Login</h2>
        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="voterid">Voter ID</label>
                <input type="text" id="voterid" name="voterid" placeholder="Enter your Voter ID" required>
            </div>
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your Name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="login-email" name="email" placeholder="Enter your Email" required>
            </div>
            <button type="submit" name="submit">Login</button>
            <button type="button" onclick="toggleForm()">View VoterId</button>
        </form>
    </div>

    <!-- Hidden Form -->
    <div id="formContainer">
        <form id="emailForm" method="POST">
            <label for="new-email">Enter Your Email:</label>
            <input type="email" id="new-email" name="new-email" placeholder="example@email.com" required>
            <button type="submit" name = "check">Submit</button>
        </form>
    </div>


    <script>
        // Function to toggle form visibility
        function toggleForm() {
            var formContainer = document.getElementById('formContainer');
            if (formContainer.style.display === 'none' || formContainer.style.display === '') {
                formContainer.style.display = 'block'; // Show the form
            } else {
                formContainer.style.display = 'none'; // Hide the form
            }
        }
    </script>
</body>
</html>

