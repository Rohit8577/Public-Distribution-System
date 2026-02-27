<?php
include 'db.php';
session_start();
$card = $_SESSION['card'];
$id = $_SESSION['shop'];
$error = "";
$success = "";
$commodity = $con->query("SELECT commodity_name from inventory1 where shop_code = $id");
if(isset($_POST['submit'])){
    $commodity_name =$_POST['commodity_select'];
    $date = $_POST['date'];
    $today = date('Y-m-d');
    if($date> $today){
        $error =  "Invalid Date. Please select a date that is today or earlier.";
    }else{
        $check = $con->query("SELECT card_no,item_name,distribution_date from ration_distribution where card_no = $card AND item_name = '$commodity_name' AND distribution_date = '$date' AND status = 'Completed'");
    if($check->num_rows){
        $error = "You have already recieved item (".$commodity_name.") on date : " .$date. " ";
    }else{
        $insert = $con->query("INSERT INTO request (card_no1,date_time,purpose,item_name,status1,shop_code) VALUES('$card','$date','Ration','$commodity_name','pending','$id')");
        if($insert){
            $success = "Request Submitted";
        }
    }
    
    }
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Form with Select Box and Date</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            
        }

        .form-container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        select, input[type="date"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            cursor: pointer;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            width: 100%;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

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


    <div class="forget-pass-container">
    <?php if (!empty($success)): ?>
<div class="success-message2">
    <span class="tick-symbol">✔</span>
    <?php echo htmlspecialchars($success); ?>
    <span class="close-btn" onclick="closeMessage()">&times;</span>
</div>
<?php endif; ?>

<?php if (!empty($error)): ?>
<div class="error-msg2">
    <span class="tick-symbol">⚠</span>
    <?php echo htmlspecialchars($error); ?>
    <span class="close-btn" onclick="closeMessage()">&times;</span>
</div>
<?php endif; ?>
        <h2 >Request Ration</h2>
        <div class="forget-pass-line">
            <hr>
        </div>
        <form  method="post">
            <!-- Select Box -->
            <label for="options">Choose an option:</label>
            <select name="commodity_select"  required>
    <option value="">Select Commodity</option>
    <?php
    if ($commodity->num_rows) {
        while ($row = $commodity->fetch_assoc()) {
            echo "<option value='" . $row['commodity_name'] . "'>" . $row['commodity_name'] . "</option>";
        }
    } else {
        echo "<option value=''>No commodities available</option>";
    }
    ?>
</select>

            <!-- Date Input -->
            <label for="date">Select a date:</label>
            <input type="date" id="date" name="date" required>

            <button type="submit" name = "submit">Submit</button>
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
