<?php
session_start();
include 'db.php';
$voterid = $_SESSION['voterid'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if the user is logged in
    if (!isset($_SESSION['voterid'])) {
        echo "You must be logged in to vote.";
        exit();
    }

    $voterid = $_SESSION['voterid']; // Get voter ID from session
    $party = mysqli_real_escape_string($con, $_POST['party']); // Sanitize party input

    // Check if the user has already voted
    $checkSql = "SELECT * FROM votes WHERE voter_id = '$voterid'";
    $checkResult = mysqli_query($con, $checkSql);

    if (mysqli_num_rows($checkResult) > 0) {
        // User has already voted
        echo "You have already voted!";
        exit();
    }

    $check = $con->query("SELECT Session from admin_details");
    if($check->num_rows)
    {
        $row = $check->fetch_assoc();
        $sess = $row['Session'];
    }
    if($sess === '1'){
        $updateSql = "UPDATE party SET vote = vote + 1 WHERE party = '$party'";
    $updateResult = mysqli_query($con, $updateSql);

    if ($updateResult) {
        // Record the user's vote in the votes table
        $insertSql = "INSERT INTO votes (voter_id, party) VALUES ('$voterid', '$party')";
        if (mysqli_query($con, $insertSql)) {
            echo "Vote successfully recorded! Thank you for voting.";
        } else {
            echo "Error recording vote: " . mysqli_error($con);
        }
    } else {
        echo "Error updating vote count: " . mysqli_error($con);
    }
    }elseif($sess === '0'){
        echo "Voting is closed";
    }

   
}

$user = $con->query("SELECT * from userdetails where voter_id = '$voterid'");
if($user->num_rows){
    $row1 = $user->fetch_assoc();
}
 ?>












<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting Options</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px auto;
            background-color: #fff;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 15px;
            text-align: center;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        td img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }
        .vote-button {
            padding: 8px 15px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .vote-button:hover {
            background-color: #218838;
        }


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

/* General Styles */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f9;
    color: #333;
}
    </style>
</head>
<body>


<nav class="ho">
    <div class="welcome-message">
      <b>Hello,</b> <span class="homepage-username"><b><?php echo $row1['name']; ?></b></span>
    </div>
    <h2><I>E - VOTING MANAGEMENT SYSTEM</I></h2>
    <div id="hamburger-icon">☰</div>
</nav>

<div id="sidebar">
    <button id="close-sidebar">&times;</button>
    <a href="voting.php"><b>Home</b></a>
    <a href="user_profile.php"><b>Profile</b></a>
    <a href="logout1.php"><b>Logout</b></a>
</div>

<h1 style="text-align: center;">Voting Options</h1>

<table>
    <thead>
        <tr>
            <th>Party Logo</th>
            <th>Party Name</th>
            <th>Vote</th>
        </tr>
    </thead>
    <tbody>
    <tr>
        <td><img src="img\bjp.logo.jpg" alt="BJP Logo"></td>
        <td>BJP</td>
        <td>
            <form method="POST" action="voting.php">
                <input type="hidden" name="party" value="BJP">
                <button class="vote-button" type="submit">Vote</button>
            </form>
        </td>
    </tr>
    <tr>
       <td><img src="img\congress.logo.jpg" alt="Congress Logo"></td>
        <td>Congress</td>
        <td>
            <form method="POST" action="voting.php">
                <input type="hidden" name="party" value="Congress">
                <button class="vote-button" type="submit">Vote</button>
            </form>
        </td>
       
    </tr>
    <tr>
        <td>
            <img src="img\aap.logo.jpg"  height="100 px" width="100px" alt="AAP Logo"></td>
        <td>AAP</td>
        <td>
            <form method="POST" action="voting.php">
                <input type="hidden" name="party" value="AAP">
                <button class="vote-button" type="submit">Vote</button>
            </form>
        </td>
    </tr>
    <tr>
        <td><img src="img\sp.logo.png"   height="100px" width="100px" alt="SP Logo"></td>
        <td>SP</td>
        <td>
            <form method="POST" action="voting.php">
                <input type="hidden" name="party" value="CPI(M)">
                <button class="vote-button" type="submit">Vote</button>
            </form>
        </td>
    </tr>
    <tr>
        <td><img src="img\bsp.logo.jpg" alt="bSP Logo"></td>
        <td>BSP</td>
        <td>
            <form method="POST" action="voting.php">
                <input type="hidden" name="party" value="SP">
                <button class="vote-button" type="submit">Vote</button>
            </form>
        </td>
    </tr>
</tbody>

</table>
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
