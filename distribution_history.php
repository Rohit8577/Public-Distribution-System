<?php
include 'db.php';
session_start();
$id = $_SESSION['shop'];

$sql = "SELECT COUNT(*) as count FROM users_info WHERE status = 'pending' AND shop_code = $id";
$result = $con->query($sql);
$pendingRequests = 0;

if ($result && $row = $result->fetch_assoc()) {
  $pendingRequests = $row['count'];
}


$date = $con->query("SELECT * from ration_distribution where admin_id = $id GROUP BY distribution_date");
$dates = []; // Store the dates
while ($row = $date->fetch_assoc()) {
    $dates[] = $row;}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $selected_date = $_POST['selected_date'];
  $value = $_POST['value'];

  $recived = $con->query("SELECT rd.card_no,rd.item_name,rd.quantity,ui.name from ration_distribution rd INNER JOIN users_info ui ON rd.card_no = ui.card_no where rd.admin_id = $id AND rd.distribution_date = '$selected_date' AND rd.status = 'Completed' ORDER BY rd.card_no ASC");
  $not_recived = $con->query("SELECT * from ration_distribution where admin_id = $id AND distribution_date = '$selected_date' AND status = 'Not Recieved' ORDER BY card_no  ASC");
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
<body class = "admin-distribution-history-body">
<nav class="ho">
    <div class="welcome-message">
      <b>Hello,</b> <span class="homepage-username"><b><?php echo htmlspecialchars($_SESSION['username']); ?></b></span>
    </div>
    <h2><I>PUBLIC DISTRIBUTION SYSTEM</I></h2>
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


<div class="distribution-history-container">
<label class="toggle-switch" id = "new-card">
                  <input type="checkbox" id="actionToggle">
                  <span class="slider"></span>
              </label>
              <span id="toggleLabel1">Ration Recieved</span>
        <h2>Distribution History</h2>
        <div class="admin-dis-history-line">
          <hr>
        </div>
       
        <table class="user-table" id="recieve">
    <thead>
        <tr>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($dates as $row2) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row2['distribution_date']); ?></td>
                <td>
                    <form method="POST" action="">
                        <input type="hidden" name="selected_date" value="<?php echo htmlspecialchars($row2['distribution_date']); ?>">
                        <input type="hidden" name="value" value ="recieve">
                        <div class="viewpass">
                            <button type="submit" onclick="openPopup()">View Stock</button>
                        </div>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<!-- Second Table -->
<table class="distribution-history-table" id="not-recieve" style="display: none;">
    <thead>
        <tr>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($dates as $row4) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row4['distribution_date']); ?></td>
                <td>
                    <form method="POST" action="">
                        <input type="hidden" name="selected_date" value="<?php echo htmlspecialchars($row4['distribution_date']); ?>">
                        <input type="hidden" name="value" value ="notrecieve">
                        <div class="viewpass">
                            <button type="submit" onclick="openPopup1()">View Stock</button>
                        </div>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>
    </div>

          

    
    

    <div id="statusPopup" class="popup" style="display: <?php echo isset($recived) && $recived->num_rows > 0 ? 'flex' : 'none'; ?>;">
    <div class="popup-content">
        <span class="close-btn" onclick="closePopup()">&times;</span>
        <h2>Selected Date :</h2>
        <h2><?php echo htmlspecialchars($selected_date ?? ''); ?></h2>
        <table class="distribution-history-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Card No.</th>
                    <th>Item Name</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($recived && $recived->num_rows > 0) {
                    while ($row1 = $recived->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row1['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row1['card_no']) . "</td>";
                        echo "<td>" . htmlspecialchars($row1['item_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row1['quantity']) . "</td>";
                        echo "</tr>";
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<div id="statusPopup2" class="popup" style="display: <?php echo isset($not_recived) && $not_recived->num_rows > 0 ? 'flex' : 'none'; ?>;">
    <div class="popup-content">
        <span class="close-btn" onclick="closePopup2()">&times;</span>
        <h2>Selected Date :</h2>
        <h2><?php echo htmlspecialchars($selected_date ?? ''); ?></h2>
        <table class="distribution-history-table">
            <thead>
                <tr>
                    <th>Card No.</th>
                    <th>Item Name</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($not_recived && $not_recived->num_rows > 0) {
                    while ($row3 = $not_recived->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row3['card_no']) . "</td>";
                        echo "<td>" . htmlspecialchars($row3['item_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row3['quantity']) . "</td>";
                        echo "</tr>";
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>


<script>

document.addEventListener("DOMContentLoaded", function() {
    const hamburgerIcon = document.getElementById("hamburger-icon");
    const sidebar = document.getElementById("sidebar");
    const closeSidebar = document.getElementById("close-sidebar");
    const mainContent = document.querySelector('.distribution-history-container'); // Added

    // Open sidebar
    hamburgerIcon.addEventListener("click", () => {
        sidebar.style.right = "0";
        
    });

    // Close sidebar
    closeSidebar.addEventListener("click", () => {
        sidebar.style.right = "-300px";
        
    });

    const selectedDate = "<?php echo $selected_date ? $selected_date : ''; ?>";
    const value = "<?php echo $value ? $value : ''; ?>"
    if(value == "recieve"){
        if (selectedDate) {
        document.getElementById("statusPopup").style.display = "flex";
        document.getElementById("statusPopup2").style.display = "none";
    }
    }else if(value == "notrecieve"){
        if (selectedDate) {
        document.getElementById("statusPopup").style.display = "none";
        document.getElementById("statusPopup2").style.display = "flex";
    }
    }
});

function openPopup() {
    document.getElementById("statusPopup").style.display = "flex";
    document.getElementById("statusPopup2").style.display = "none"; // Hide other popup
}

function openPopup1() {
    document.getElementById("statusPopup2").style.display = "flex";
    document.getElementById("statusPopup").style.display = "none"; // Hide other popup
}

function closePopup() {
    document.getElementById("statusPopup").style.display = "none";
}

function closePopup2() {
    document.getElementById("statusPopup2").style.display = "none";
}



const actionToggle = document.getElementById('actionToggle');
const recieveTable = document.getElementById('recieve');
const notRecieveTable = document.getElementById('not-recieve');
const toggleLabel = document.getElementById('toggleLabel1');

// Initialize toggle
document.addEventListener('DOMContentLoaded', () => {
    actionToggle.checked = false; 
    toggleLabel.textContent = 'Ration Recived';
    recieveTable.style.display = 'table';
    notRecieveTable.style.display = 'none';
});

// Toggle behavior
actionToggle.addEventListener('change', () => {
    if (actionToggle.checked) {
        recieveTable.style.display = 'none';
        notRecieveTable.style.display = 'table';
        toggleLabel.textContent = 'Not Recived';
    } else {
        recieveTable.style.display = 'table';
        notRecieveTable.style.display = 'none';
        toggleLabel.textContent = 'Ration Recived';
    }
});

</script>
</body>
</html>