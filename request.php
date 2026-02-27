<?php
include 'db.php';
session_start();
$id = $_SESSION['shop'];
$error="";

$fetch = $con->query("SELECT * from users_info where shop_code = $id AND status = 'Pending'");
$pendingRequests = 0;
$pendingRequests1 = 0;
$result = $con->query("SELECT COUNT(*) as count FROM users_info WHERE status = 'pending' AND shop_code = $id");

if ($result && $row = $result->fetch_assoc()) {
    $pendingRequests = $row['count'];
}

$result = $con->query("SELECT * FROM users_info WHERE status='pending' AND shop_code = $id");
$result1 = $con->query("SELECT * FROM request WHERE status1='pending' AND shop_code = $id ORDER BY DATE(date_time) DESC");

if(isset($_POST['submit']))
{
  if($_POST['new-password'])
  {
    $action = $_POST['submit'];
    $cardNo = $_POST['card-no'];
    $newpass = $_POST['new-password'];

    if($action === "Agree")
  {
    $result2 = $con->query("UPDATE users_info set password = '$newpass' where card_no = '$cardNo'");
    $result3 = $con->query("UPDATE request set status1 = 'approved' where card_no1 = '$cardNo'");
    $success = "Password Changed";
  }
} 
}

if (isset($_GET['approve'])) {
  $card = $_GET['approve'];
  $insert = $con->query("UPDATE users_info set status = 'Approved' where email = '$card'");
  $success = "Customer Approved";
} elseif (isset($_GET['reject'])) {
  $card = $_GET['reject'];
  $delete = $con->query("UPDATE users_info set status = 'Rejected' where email = '$card'");
  $success = "Customer Rejected";

}

if(isset($_POST['ration'])){
  $card = $_POST['card'];
  $commodity = $_POST['commodity'];
  $date1 = $_POST['date'];
  $fetch_unit = $con->query("SELECT no_of_units from users_info where card_no = $card");
    $fetch_un = $fetch_unit->fetch_assoc();
    $unit = $fetch_un['no_of_units'];
    (float)$quantity = (float)$unit * 2.5;
  $check = $con->query("SELECT * from ration_distribution where card_no = '$card' AND item_name = '$commodity' AND status = 'Not Recieved' AND distribution_date = '$date1'");
  if($check->num_rows){
    $updt = $con->query("UPDATE ration_distribution SET quantity = $quantity , status = 'Completed' where card_no = $card AND distribution_date = '$date1'");
    if($updt){
      $update_request = $con->query("UPDATE request SET status1 = 'Approved' where card_no1 = '$card' AND date_time = '$date1' AND purpose = 'Ration'");
      $success = "Ration Distribution Updated";
    }
  }else{
    $qunt = $con->query("SELECT stock from inventory1 where shop_code = $id AND commodity_name = '$commodity'");
        if($qunt->num_rows){
            $exe = $qunt->fetch_assoc();
            $oldquantity = (float)$exe['stock'];
            if($quantity > $oldquantity){
                $error = "Error:Available stock is " . $oldquantity.  "KG , Distribution Quantity is " . $quantity . "KG";
            }else{
                $insert1 = $con->query("INSERT INTO ration_distribution (admin_id,card_no,item_name,quantity,distribution_date,status)
                            Values ('$id','$card','$commodity','$quantity','$date1','Completed')");
                  
    if($insert1){
      $update_request = $con->query("UPDATE request SET status1 = 'Approved' where card_no1 = '$card' AND date_time = '$date1' AND purpose = 'Ration'");
      $success = "Ration Distribution Updated";
    }
    (float)$newquantity = (float)$oldquantity - (float)$quantity;
            $history = $con->query("INSERT INTO inventory_history (shop_code,commodity_name,total_remove,action,date) VALUES ('$id','$commodity','$quantity','Distribute',NOW())");
            $updt_inventory = $con->query("UPDATE inventory1 SET stock = $newquantity  where shop_code = '$id' AND commodity_name = '$commodity'");
            }
    
  }
}}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Admin Dashboard</title>
    <style>
      .popup-close1{
        font-size: 20px;
    cursor: pointer;
    color: red;
      }

      input[type="date"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
        box-sizing: border-box;
    }

    

    </style>
</head>
<body class="admin-request-body">
<nav class="ho">
    <div class="welcome-message">
      <b>Hello,</b> <span class="homepage-username"><b><?php echo htmlspecialchars($_SESSION['username']); ?></b></span>
    </div>
    <h2><I>PUBLIC DISTRIBUTION SYSTEM</I></h2>
    <div id="hamburger-icon">☰</div>
    <?php if ($pendingRequests > 0 || $pendingRequests1 > 0) { ?>
        <span class="dot"></span>
      <?php } ?>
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
    <a href="inventory.php"><b>Manage Inventory</b></a>
    <a href="inventory_history.php"><b>Inventory History</b></a>
    <a href="user_manage.php"><b>Customers</b></a>
    <a href="distribute.php"><b>Distibute Ration</b></a>
    <a href="distribution_history.php"><b>Distribution History</b></a>
    <a href="add_user.php"><b>Add New Customer</b></a>
    <a href="logout.php"><b>Logout</b></a>
</div>

    <?php if (!empty($success) ): ?>
    <div class="request-success-message">
        <?php echo htmlspecialchars($success); ?>
        <span class="close-btn" onclick="closeMessage()">&times;</span>
    </div>
<?php endif; ?>

        <div class="admin-request-table" id = "request-table">
        <?php if (!empty($error)): ?>
<div class="error-msg2">
    <span class="tick-symbol">⚠</span>
    <?php echo htmlspecialchars($error); ?>
    <span class="close-btn" onclick="closeMessage()">&times;</span>
</div>
<?php endif; ?>
        <table id ="newcard">
              <label class="toggle-switch">
                  <input type="checkbox" id="actionToggle">
                  <span class="slider"></span>
              </label>
              <span id="toggleLabel"></span>
            <h2>Pending Request</h2>
    <tr>
        <th>Name</th>
        <th>Mobile No:</th>
        <th>Unit</th>
        <th>Email</th>
        <th>Action</th>
    </tr>
    <?php while ($row = $fetch->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['mobile']; ?></td>
        <td><?php echo $row['no_of_units']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td class="admin-request-action-container">
            <a class="approve" href="request.php?approve=<?php echo $row['email']; ?>">Approve</a> |
            <a class="reject" href="request.php?reject=<?php echo $row['email']; ?>">Reject</a>
        </td>
    </tr>
    <?php } ?>
</table>

<table id ="change-req">
<thead>
    <tr>
      <th>Card Number</th>
      <th>Purpose</th>
      <th>Date</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php while($req = $result1->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $req['card_no1']; ?></td>
            <td><?php echo $req['purpose']; ?></td>
            <td><?php echo $req['date_time']; ?></td>

            <?php if ($req['purpose'] === 'Change Password') { ?>
                <td class="viewpass">
                    <button class="view-btn" 
                            data-card="<?php $req['card_no1']; ?>" 
                            onclick="openPopup(this)">
                        View
                    </button>
                </td>
            <?php } elseif ($req['purpose'] === 'Ration') { ?>
                <td class="viewpass">
                  <?php
                  $cd = $req['card_no1'];
                  $date = $req['date_time'];
                        $data= $con->query("SELECT * from request where card_no1 = $cd AND purpose = 'Ration' AND date_time = '$date' AND status1 = 'pending'");
                        $data1  = $data->fetch_assoc();
                        ?>
                
                    <button class="view-btn" data-card="<?php $req['card_no1']; ?>"
                            onclick="handleRationRequest(this)">
                        view
                    </button>
                    
                </td>
            <?php } ?>
        </tr>
    <?php } ?>
</tbody>
</table>

<div id="popup" class="popup">
    <div class="popup-content">
        <span class="popup-close">&times;</span>
            <div class="popup-heading">
                <h2>Change Password</h2>
            </div>
            <form action="request.php" method = "POST" id = "myform">
                <label for="new-password">New Password:</label>
                <input type="password" id="new-password" name ="new-password" placeholder="Enter new password">
                <input type="hidden" id="card-no" name="card-no">
                <br>
                <div class="popup-buttons">
                    <button class="agree-btn" type="submit" name="submit" value="Agree">Update</button>
                </div>
            </form>
    </div>
</div>

        <div id="popup1" class="popup">
    <div class="popup-content">
    <span class="popup-close1">&times;</span>
    <form method="POST">
    <label for="card">Card Number</label>
    <input type="text" id="card" name="card" value = <?php echo $data1['card_no1']; ?> readonly>

    <label for="commodity">Commodity Name</label>
    <input type="text" id="commodity" name="commodity" value = <?php echo $data1['item_name']; ?> readonly>

    <label for="date">Date</label>
    <input type="date" id="date" name="date" value = <?php echo $data1['date_time']; ?> readonly>
    

    <div class="popup-buttons">
    <button class="agree-btn" type="submit" name="ration" value="Agree">Agree</button>
    
</div>
</form>

    </div>
        </div>

        <script>
// Function to close success message
function closeMessage() {
    const messageBox = document.querySelector('.request-success-message');
    const errorBox = document.querySelector('.error-msg2');
    if (messageBox) {
        messageBox.style.display = 'none';
    }
    if (errorBox) {
        errorBox.style.display = 'none';
    }
}

document.addEventListener("DOMContentLoaded", function() {
    const hamburgerIcon = document.getElementById("hamburger-icon");
    const sidebar = document.getElementById("sidebar");
    const closeSidebar = document.getElementById("close-sidebar");

    hamburgerIcon.addEventListener("click", () => {
        sidebar.style.right = "0";
    });

    closeSidebar.addEventListener("click", () => {
        sidebar.style.right = "-300px";
    });

    
});

// Toggle table visibility
const actionToggle = document.getElementById('actionToggle');
const newcard = document.getElementById('newcard');
const changereq = document.getElementById('change-req');

document.addEventListener('DOMContentLoaded', () => {
    newcard.style.display = 'table';
    changereq.style.display = 'none';
});

actionToggle.addEventListener('change', () => {
    if (actionToggle.checked) {
        newcard.style.display = 'none';
        changereq.style.display = 'table';
    } else {
        newcard.style.display = 'table';
        changereq.style.display = 'none';
    }
});

// Popup functions
function openPopup(button) {
    const cardNumber = button.getAttribute('data-card');
    document.getElementById("card-no").value = cardNumber;
    document.getElementById('popup').style.display = 'flex';
}

function handleRationRequest(button) {
    const cardNumber = button.getAttribute('data-card');
    document.getElementById("card-no").value = cardNumber;
    document.getElementById('popup1').style.display = 'flex';
}

// Close Popup 1 (Change Password Popup)
const closeButton1 = document.querySelector('.popup-close');
const popup = document.getElementById('popup');

closeButton1.addEventListener('click', () => {
    popup.style.display = 'none';
});

// Close Popup 2 (Ration Request Popup)
const closeButton2 = document.querySelector('.popup-close1');
const popup1 = document.getElementById('popup1');

closeButton2.addEventListener('click', () => {
    popup1.style.display = 'none';
});

// Optional: Close popup when clicking outside the popup content
window.addEventListener('click', (event) => {
    if (event.target === popup) {
        popup.style.display = 'none';
    } else if (event.target === popup1) {
        popup1.style.display = 'none';
    }
});
</script>

</body>
</html>

<?php $con->close(); ?>
