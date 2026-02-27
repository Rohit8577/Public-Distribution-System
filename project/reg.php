<?php
include 'db.php';

if (isset($_POST['submit'])) {
    
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $dob = $_POST['dob'];
    $aadhar = $_POST['adhar'];
    $address = $_POST['address'];

    $dobObject = new DateTime($dob); // Convert to DateTime object
    $currentDate = new DateTime();   // Current date
    $age = $dobObject->diff($currentDate)->y; // Difference in years
  
    if($age>=18)
    {
      $sql = "INSERT INTO userdetails (name, mobile, email, DOB, aadhar, address) 
            VALUES ('$name', '$mobile', '$email', '$dob', '$aadhar', '$address')";

    $result = mysqli_query($con, $sql);

    if ($result) {
        echo $message = "Registration successfull";
    } else {
        echo "Error: " . mysqli_error($con);
    }
    }
    else{
      echo $message = "Invalid Age";
  }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
<nav>
        <ul class="nav-container">
            <li class="nav-item"><a href="#" class="home.html"> <a href="home.html"> Home</a></a></li>
            <li class="nav-item"><a href="#login" class="nav-link"> <a href="login.php"> Login</a></a></li>
            <li class="nav-item"><a href="#signup" class="nav-link"> <a href="reg.php"> Sign Up</a></a></li>
            <li class="nav.item"> <a href="#about" class="nav-link"> <a href="about.html"> About </a></a> </li>
        </ul>
    </nav>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Page</title>
</head>
<style>

input[type="text"],input[type="date"], input[type="number"], input[type="password"], input[type="email"], select, input[type="tel"]{
    width: 85%;
    padding: 12px;
    margin: 5px 0;
    border: 2px solid #6b46c1; 
    border-radius: 8px;
    font-size: 16px;
    font-family: 'Arial', sans-serif;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5); 
    transition: all 0.3s ease-in-out;
}

input[type="text"]:focus,input[type="date"]:focus, input[type="number"]:focus, input[type="password"]:focus, input[type="email"]:focus, input[type="tel"]:focus, select:focus {
    border-color: #ff9800;
    box-shadow: 0 0 10px 3px rgba(255, 152, 0, 0.4);
    transform: scale(1.05);
    outline: none;
    background-color: #f9f9ff;
}

input::placeholder {
    color: #999;
    font-style: italic;
    transition: color 0.3s ease;
}

input:focus::placeholder {
    color: #ccc; 
}

label {
            display: block;
    font-size: 1.1rem;
    color: #030303;
    letter-spacing: 1.5px;
    margin-bottom: -5px;
    font-weight: bold;
    text-align: center;
    padding-bottom: 5px;
        }

        .line{
        border: none;
    height: 5px;
    background-color: black;
    width: 100%;
    border-radius: 5px;
    margin-bottom: 10px;
    margin-top:-10px;
    }

button {
    background-color: #0c00f9; 
    color: white; 
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    font-size: 16px;
    margin-top: 20px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    display: inline-block;
    width: 100%;
}

 button:hover {
    background-color: #0000c7; 
    box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
    transform: translateY(-2px); 
}

 button:active {
    background-color: #05009a; 
    box-shadow: 0 3px 5px rgba(0, 0, 0, 0.1);
    transform: translateY(1px);
}

 button:focus {
    outline: none;
    box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.2); }

.reg-body {
  font-family: Arial, sans-serif;
  background-color: #f4f4f9;
  margin: 0;
  padding: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  background-image: url(img/16339598_v910-ning-14.jpg);
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
}

.container {
  background-color: #fff;
  border-radius: 8px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
  padding: 40px 30px;
  max-width: 400px;
  width: 100%;
  text-align: center;
  background-color: #e4c9f5bb;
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
</style>
<body>
 
</body>
<body class="reg-body">
  <div class="messagge">
  

</body>
      
    
      </div>
  </div>
  <div class="container">
    <h1>Registration Form</h1>
    

    <div class="line">
      <hr>
    </div>
    <form  method="POST">
    <br>
      <label for="name">Name</label>
      <input type="text" id="name" name="name" autocomplete="off" placeholder="Enter your Name" required>
    <br>
      <label for="mobile">Mobile</label>
      <input type="tel" id="mobile" name="mobile" placeholder="Enter your Mobile Number" pattern="[0-9]{10}" required>
    <br>
      <label for="email">Email</label>
      <input type="email" id="email" name="email" placeholder="Enter your Email" autocomplete="off"  required>
    <br>
      <label for="age">Age</label>
      <input type="date" id="age" name="dob" placeholder="Enter your DOB" min="1" required>
    <br>
      <label for="adhar">Aadhaar</label>
      <input type="text" id="adhar" name="adhar" placeholder="Enter your Aadhaar Number" autocomplete="off" pattern="[0-9]{12}" required>
    <br>
      <label for="address">Address</label>
      <input type="text" id="address" name="address" autocomplete="off" placeholder="Enter your Address" required>
    <br>
    
      <button type="submit" name="submit">Register</button>
      </a>
    </form>
  </div>
</body>
</html>
