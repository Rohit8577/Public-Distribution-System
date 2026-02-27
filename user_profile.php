<?php
include 'db.php';
session_start();
$success="";
$card = $_SESSION['card'];
$data = $con->query("SELECT * FROM users_info where card_no = $card");
if($data->num_rows){
    $fetch = $data->fetch_assoc();
}
if(isset($_POST['submit'])){
    $pass = $_POST['password'];
    $updt = $con->query("UPDATE users_info SET password = $pass where card_no = '$card'");
    if($updt){
        $success = "Profile Updated";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Document</title>
</head>
<body class = "update-body">

<nav class="ho">
    <div class="welcome-message">
      <b>Hello,</b> <span class="homepage-username"><b><?php echo htmlspecialchars($_SESSION['username']); ?></b></span>
    </div>
    <h2><I>PUBLIC DISTRIBUTION SYSTEM</I></h2>
    <div id="hamburger-icon">☰</div>
</nav>

<div id="sidebar">
    <button id="close-sidebar">&times;</button>
    <a href="display.php"><b>Home</b></a>
    <a href="user_profile.php"><b>Profile</b></a>
    <a href="request_ration.php"><b>Request Ration</b></a>
    <a href="history.php"><b>Ration History</b></a>
    <a href="logout1.php"><b>Logout</b></a>
</div>
    
<div class="profile-container">
<?php if (!empty($success)): ?>
<div class="success-message2">
    <span class="tick-symbol">✔</span>
    <?php echo htmlspecialchars($success); ?>
    <span class="close-btn" onclick="closeMessage()">&times;</span>
</div>
<?php endif; ?>
    <div class="profile-heading">
    <h2 style="letter-spacing: 2px;">Profile</h2>
    </div>
    <div class="line">
        <hr>
    </div>
    <form method = "POST">
        <div class="form-group">
            <label for="shop-id">Shop ID</label>
            <input type="text" id="shop-id" name="shop-id" value="<?php echo $fetch['shop_code'];?>" readonly >
        </div>

        <div class="form-group">
            <label for="username">Name :</label>
            <input type="text" id="username" name="username"  value="<?php echo $fetch['name'];?>" autocomplete="off" readonly>
        </div>

        <div class="form-group">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="<?php echo $fetch['email'];?>" autocomplete="off" readonly >
        </div>

        <div class="form-group">
            <label for="password">Password :</label>
            <input type="number" id="password" name="password" value="<?php echo $fetch['password'];?>" >
        </div>

        <div class="form-group">
            <label for="mobile">Mobile :</label>
            <input type="text" id="mobile" name="mobile"   autocomplete="off"  value="<?php echo (string)$fetch['mobile'];?>" readonly>
        </div>

        <div class="form-group">
            <label for="address">Number of units :</label>
           <input type="text"  id="address" name="address" value = "<?php echo $fetch['no_of_units'];?>" readonly>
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
    function closeMessage() {
    const messageBox = document.querySelector('.success-message2');
    const errorBox = document.querySelector('.error-msg2');
    if (messageBox) {
        messageBox.style.display = 'none';
    }
    if (errorBox) {
        errorBox.style.display = 'none';
    }
}
</script>
</body>
</html>