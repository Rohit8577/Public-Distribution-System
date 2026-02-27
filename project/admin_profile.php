<?php
include 'db.php';
session_start();
$email = $_SESSION['email'];

$sql = $con->query("SELECT * from admin_details where email = '$email'");
if($sql->num_rows)
{
    $row = $sql->fetch_assoc();
}

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $pass = $_POST['password'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];

    $updt = $con->query("UPDATE admin_details set name = '$name' , password = '$pass' , mobile = '$mobile' , address = '$address'");
    if($updt){
        echo "Profile Updated Successfully";
    }
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Shop Registration Form</title>
</head>
<style>
    nav.ho {
    background-color: #1e1e1e;
    color: #ecf0f1;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 20px;
    position: fixed;
    width: 100%;
    top: 0;
    z-index: 1000;
    height: 60px;
}

.welcome-message {
    font-size: 18px;
}

.homepage-username {
    color: #1abc9c;
}

#hamburger-icon {
    font-size: 24px;
    cursor: pointer;
    right: 25px;
    display: inline-block;
    padding: 5px 10px;
    position: relative;
}

#sidebar {
    position: fixed;
    top: 60px;
    right: -300px;
    width: 250px;
    height: calc(100% - 60px);
    background-color: #1e1e1e;
    color: #ecf0f1;
    box-shadow: -2px 0 5px rgba(0, 0, 0, 0.1);
    transition: right 0.3s ease-in-out;
    overflow-y: auto;
    padding: 20px;
    z-index: 9999; 
}

#close-sidebar {
    background: none;
    border: none;
    color: #ecf0f1;
    font-size: 24px;
    font-weight: bold;
    cursor: pointer;
    position: absolute;
    top: 10px; 
    right: 10px;
}

#sidebar a {
    color: #ecf0f1;
    text-decoration: none;
    font-size: 18px;
    letter-spacing: 1px;
    display: block;
    margin: 20px 0;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

#sidebar a:hover {
    color: #1abc9c;
    transform: translateY(-5px);
}

#slidebar a:active
{
    background-color: #018e82;
    transform: translateY(1px); 
}

.badge {
    background-color: #e74c3c;
    color: #fff;
    border-radius: 12px;
    font-size: 12px;
    padding: 2px 8px;
    margin-left: 5px;
}

#main-content {
    margin-top: 150px;
    padding: 20px;
    background-color: #000000ba;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    max-width: 800px;
    margin-left: 25%;
    transition: margin-right 0.3s ease;
}

#sidebar.open {
    right: 0;
}

body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f9;
    color: #333;
}


input[type="text"], input[type="number"], input[type="password"], input[type="email"], select, input[type="tel"]{
    width: 100%;
    padding: 12px;
    margin: 5px 0;
    border: 2px solid #6b46c1; 
    border-radius: 8px;
    font-size: 16px;
    font-family: 'Arial', sans-serif;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5); 
    transition: all 0.3s ease-in-out;
}

input[type="text"]:focus, input[type="number"]:focus, input[type="password"]:focus, input[type="email"]:focus, input[type="tel"]:focus, select:focus {
    border-color: #ff9800;
    box-shadow: 0 0 10px 3px rgba(255, 152, 0, 0.4);
    transform: scale(1.05);
    outline: none;
    background-color: #f9f9ff;
}

input::placeholder {
    color: #999;
    font-style: italic;
    letter-spacing: 1px;
    transition: color 0.3s ease;
}

input:focus::placeholder {
    color: #ccc; 
}

.input-container {
    text-align: center; 
    margin: 10px 0;
}

select option{
    font-style: oblique;
    font-weight: bold;
}
 
select{
     font-style: oblique;
     font-weight: bold;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.profile{
    background-image: url(img/2_aasasq.jpg);
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;  
}

.update-body
{
    background-image: url(img/2_aasasq.jpg);
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

.profile-container {
    max-width: 600px;
    padding: 20px;
    background-color: #e382f1c1;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    margin-top: 100px;
    margin-left: 620px; 
}

.profile-container h2 {
    text-align: center;
    font-size: 2rem;
    color: rgb(252, 214, 27);
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 15px;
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

input[readonly],
textarea[readonly] {
    background-color: #f0f0f0;
}

textarea {
    resize: vertical;
    height: 120px;
}

.update-button button {
    background-color: #0c00f9; 
    color: white; 
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    display: inline-block;
    width: 100%;
}

.update-button button:hover {
    background-color: #0000c7; 
    box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
    transform: translateY(-2px); 
}

.update-button button:active {
    background-color: #05009a; 
    box-shadow: 0 3px 5px rgba(0, 0, 0, 0.1);
    transform: translateY(1px);
}

.update-button button:focus {
    outline: none;
    box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.2); 
}
</style>
<body class = "update-body">

<nav class="ho">
    <div class="welcome-message">
      <b>Hello,</b> <span class="homepage-username"><b><?php echo htmlspecialchars($_SESSION['name']); ?></b></span>
    </div>
    <h2><I>E - VOTING MANAGEMENT SYSTEM</I></h2>
    <div id="hamburger-icon">☰</div>
</nav>

<div id="sidebar">
    <button id="close-sidebar">&times;</button>
    <a href="home.php"><b>Home</b></a>
    <a href="profile.php"><b>Profile</b></a>
    <a href="update_profile.php"><b>Edit Profile</b></a>
    <a href="request.php"><b>Requests</b> 
      <?php if ($pendingRequests > 0) { ?>
        <span class="badge"><?php echo $pendingRequests; ?></span>
      <?php } ?>
    </a>
    <a href="inventory.php"><b>Manage Voters</b></a>
    <a href="voting_manage.php"><b>Manage Voting</b></a>
    <a href="request.php"><b>Request</b></a>
    <a href="new_candidate.php"><b>Add New Candidate</b></a>
    <a href="logout.php"><b>Logout</b></a>
</div>



<div class="profile-container">
    <div class="profile-heading">
    <h2>Profile</h2>
    </div>
    <div class="line">
        <hr>
    </div>
    <form method = "POST">

        <div class="form-group">
            <label for="username">Admin Name</label>
            <input type="text" id="username" name="name"  value="<?php echo $row['name'];?>" autocomplete="off" >
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo $row['email'];?>" autocomplete="off" readonly >
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="number" id="password" name="password" value="<?php echo $row['password'];?>" >
        </div>

        <div class="form-group">
            <label for="mobile">Mobile</label>
            <input type="text" id="mobile" name="mobile"   autocomplete="off"  value="<?php echo (string)$row['mobile'];?>" >
        </div>

        <div class="form-group">
            <label for="address">Address</label>
           <input type="text"  id="address" name="address" value = "<?php echo $row['address'];?>">
        </div>
        <div class="update-button">
        <button type="submit" name = "submit">Update</button>
        </div>
        
    </form>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
  const hamburgerIcon = document.getElementById("hamburger-icon");
  const sidebar = document.getElementById("sidebar");
  const closeSidebar = document.getElementById("close-sidebar");
  const mainContent = document.getElementById("main-content");

  hamburgerIcon.addEventListener("click", () => {
    console.log("Hamburger icon clicked!");
    sidebar.style.right = "0"; 
    mainContent.style.marginRight = "300px"; 
  });

  closeSidebar.addEventListener("click", () => {
    sidebar.style.right = "-300px"; 
    mainContent.style.marginRight = "0"; 
  });
});
</script>
</body>
</html>