<?php
include 'db.php';
session_start();
$id = $_SESSION['shop'];

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $party_name = $_POST['party'];
    $mobile = $_POST['mobile'];

    $sql  = $con->query("SELECT party_name from candidate where party_name = '$party_name'");
    if($sql->num_rows)
    {
        echo "Party Already Exist";
    }else{
        $insert = $con->query("INSERT INTO candidate (name,party_name,mobile,admin_id) VALUES ('$name', '$party_name', '$mobile','$id')");
        if($insert)
        {
            echo "Inserted Successfully";
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style1.css">
    <title>Form Example</title>
    
</head>
<body>
<nav class="ho">
    <div class="welcome-message">
      <b>Hello,</b> <span class="homepage-username"><b><?php echo htmlspecialchars($_SESSION['name']); ?></b></span>
    </div>
    <h2><I>E - VOTING MANAGEMENT SYSTEM</I></h2>
    <div id="hamburger-icon">☰</div>
    <?php if ($pendingRequests > 0) { ?>
        <span class="dot"></span>
      <?php } ?>
</nav>

<div id="sidebar">
    <button id="close-sidebar">&times;</button>
    <a href="home.php"><b>Home</b></a>
    <a href="profile.php"><b>Profile</b></a>
    <a href="update_profile.php"><b>Edit Profile</b></a>
    <a href="request.php"><b>Requests</b> 
    </a>
    <a href="inventory.php"><b>Manage Voters</b></a>
    <a href="user_manage.php"><b>Manage Voting</b></a>
    <a href="distribute.php"><b>Request</b></a>
    <a href="new_candidate.php"><b>Add New Candidate</b></a>
    <a href="logout.php"><b>Logout</b></a>
</div>

    <h2>Input Form</h2>
    <form method = "POST">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" placeholder="Enter your name" required>

        <label for="party">Party Name:</label>
        <input type="text" id="party" name="party" placeholder="Enter party name" required>

        <label for="mobile">Mobile:</label>
        <input type="tel" id="mobile" name="mobile" placeholder="Enter mobile number" pattern="[0-9]{10}" required>

        <button type="submit" name = "submit">Submit</button>
    </form>

</body>
</html>
