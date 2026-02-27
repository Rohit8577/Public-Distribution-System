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

$total_commodity = $con->query("SELECT * from inventory_history where shop_code = $id GROUP BY date");
if(isset($_POST['submit'])){
    $selected_date = $_POST['selected_date'];
    $total_add = 0;
    $total_remove = 0;

    $commodity = $con->query("SELECT * FROM inventory_history where shop_code = $id AND date = '$selected_date'");
    $result1 = $con->query("SELECT SUM(total_add) AS 'add', SUM(total_remove) AS 'remove' from inventory_history where shop_code =$id AND date = '$selected_date'");
    if($result1->num_rows){
        $add = $result1->fetch_assoc();
        $total_add = $add['add'];
        $total_remove  = $add['remove'];
    }
}


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Commodity Table</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
</head>
<body class = "inventory-history-body">
    <style>
        button {
            margin: 20px 0;
            padding: 10px 15px;
            font-size: 16px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>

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

<div class="history-container">
    <h2 style="text-align: center; color: #f3f303; letter-spacing: 2px;">Commodity History</h2>
    <table class="user-table">
        <thead>
            <tr>
                <td>Date</td>
                <td>View</td>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $total_commodity->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['date']; ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="selected_date" value="<?php echo $row['date']; ?>">
                        <div class="viewpass">
                        <button type="submit" name = "submit" onclick="openPopup()">View Stock</button>
                        </div>
                    </form>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    </div>

    <div id="statusPopup" class="popup">
    <div class="popup-content">
        <span class="close-btn" onclick="closePopup()">&times;</span>
        
        <h2>Selected Date :</h2>
        <h2><?php echo $selected_date; ?></h2>
            <table class="distribution-history-table" id = "inventoryHistory">
                <thead>
                    <tr>
                        <th>Commodity Name</th>
                        <th>Add Stocks</th>
                        <th>Remove Stocks</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if($commodity->num_rows){
                            while($row1 = $commodity->fetch_assoc()){
                                echo "<tr>";
                                echo "<td>" . $row1['commodity_name'] . "</td>";
                                echo "<td>" . $row1['total_add'] . "</td>";
                                echo "<td>" . $row1['total_remove'] . "</td>";
                                echo "<td>" . $row1['action'] . "</td>";
                                echo "</tr>";
                            }
                        }
                    ?>
                </tbody>
            </table>

            <h3>
                Total Add Stock : <?php echo $total_add;?>
                <br>
                Total Remove Stock : <?php echo $total_remove;?>
            </h3>
            <button onclick="downloadPDF()">Download PDF</button>
    </div>
</div>
    <script>
        function downloadPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            doc.autoTable({ html: '#inventoryHistory' });
            doc.save('Inventory_History.pdf');
        }

        document.addEventListener("DOMContentLoaded", function() {
  const hamburgerIcon = document.getElementById("hamburger-icon");
  const sidebar = document.getElementById("sidebar");
  const closeSidebar = document.getElementById("close-sidebar");

  hamburgerIcon.addEventListener("click", () => {
    console.log("Hamburger icon clicked!");
    sidebar.style.right = "0"; 
    mainContent.style.marginRight = "300px"; 
  });

  closeSidebar.addEventListener("click", () => {
    sidebar.style.right = "-300px"; 
    mainContent.style.marginRight = "0"; 
  });

  const selectedDate = "<?php echo $selected_date ? $selected_date : ''; ?>";
    if (selectedDate) {
        document.getElementById("statusPopup").style.display = "flex";
    }
});

function openPopup() {
    document.getElementById("statusPopup").style.display = "flex";
}

function closePopup() {
    document.getElementById("statusPopup").style.display = "none";
}
    </script>
</body>
</html>
