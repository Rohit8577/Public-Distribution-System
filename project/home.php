<?php
session_start();
include 'db.php';
$email = $_SESSION['email'];
// Ensure session variable is set
if (!isset($_SESSION['name'])) {
    header('Location: login.php');
    exit();
}

$name = htmlspecialchars($_SESSION['name']);
$pendingRequests = isset($pendingRequests) ? $pendingRequests : 0;

$sql = $con->query("SELECT * from admin_details where email = '$email'");
if($sql->num_rows){
    $row2 = $sql->fetch_assoc();
}



$user = $con->query("SELECT COUNT(name) as total_cus from userdetails ");
if($user->num_rows)
{
    $row1 = $user->fetch_assoc();
}

$candidate = $con->query("SELECT COUNT(party) as cand from party");
if($candidate->num_rows)
{
    $row = $candidate->fetch_assoc();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style1.css">
    <title>Admin Home - Public Distribution System</title>
</head>
<style>

    
</style>
<body class="admin-home-body">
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
    <a href="admin_profile.php"><b>Profile</b></a>
    <a href="voting_manage.php"><b>Manage Voting</b></a>
    <a href="new_candidate.php"><b>Add New Candidate</b></a>
    <a href="logout.php"><b>Logout</b></a>
</div>

<div id="main-content">
    <div class="home-table">
        <div class="table-heading">
            <h2 style="text-align: center;">IERT E-VOTING SYSTEM Details</h2>
        </div>
        <table class="bottom-border-table">
            <tr>
                <td>Owner Name :</td>
                <td><?php echo $name;  ?></td>
            </tr>
            <tr>
                <td>Total Candidates : </td>
                <td><?php echo $row['cand']; ?></td>
            </tr>
            <tr>
                <td>Total Voters : </td>
                <td><?php echo $row1['total_cus']; ?>

                </td>
            </tr>
            <tr>
                <td>Contact : </td>
                <td><?php echo $row2['mobile']; ?></td>
            </tr>
            </tr>
        </table>
    </div>
</div>



<script>
    
    document.addEventListener("DOMContentLoaded", function () {
    const hamburgerIcon = document.getElementById("hamburger-icon");
    const sidebar = document.getElementById("sidebar");
    const closeSidebar = document.getElementById("close-sidebar");

    hamburgerIcon.addEventListener("click", () => {
        sidebar.classList.add("open");
    });

    closeSidebar.addEventListener("click", () => {
        sidebar.classList.remove("open");
    });

    // Optional: Logout confirmation
    const logoutLink = document.querySelector('a[href="logout.php"]');
    if (logoutLink) {
        logoutLink.addEventListener("click", function (event) {
            if (!confirm("Are you sure you want to log out?")) {
                event.preventDefault();
            }
        });
    }
});

</script>
</body>
</html>