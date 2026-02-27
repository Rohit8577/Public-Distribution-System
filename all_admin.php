<?php
include 'db.php';
session_start();
$sql = $con->query("SELECT * FROM admins");

$showPopup = false; 
$submittedData = ""; 


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $submittedData = $_POST['selected_date']; 
    $showPopup = true; 

    $admin = $con->query("SELECT * from admins where shop_code = '$submittedData'");
    $total_card = $con->query("SELECT COUNT(card_no) as 'sum' from users_info where shop_code = '$submittedData' AND status = 'Approved'");
    if($total_card->num_rows){
        $row1 = $total_card->fetch_assoc();
        $total = $row1['sum'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Commodity History</title>
    <style>

        .popup.open {
            display: flex; /* Show popup when 'open' class is added */
        }

        .popup-contents{
        background: #fff;
        padding: 20px;
        position: relative;
        top: 50px;
        overflow-y: auto;
        max-height: 60vh;
        border-radius: 8px;
        text-align: center;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);
        animation: fadeIn 0.3s ease;
        }
    </style>
</head>
<body class = "all-admin-body">
<div class="goto-main-page">
          <a href="index.html">Go To Main Page</a>
        </div>
<div class="history-container2">
    <h2 style="text-align: center; color: #f3f303; letter-spacing: 2px;">Admin List</h2>
    <table class="user-table">
        <thead>
            <tr>
                <th>Owner Name</th>
                <th>View</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $sql->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['shop_code'] . " - " . $row['username']; ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="selected_date" value="<?php echo $row['shop_code']; ?>">
                        <div class="viewpass">
                            <button type="submit" name="submit"><b>View Stock</b></button>
                        </div>
                    </form>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<!-- Popup -->
<div id="statusPopup" class="popup <?php echo $showPopup ? 'open' : ''; ?>">
    <div class="popup-contents">
        <span class="close-btn" onclick="closePopup()">&times;</span>
        <h2>Shop Details</h2>
        <table class="distribution-history-table">
            <thead>
                <tr>
                    <th>Fields</th>
                    <th>Info</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if($admin->num_rows){
                    while($fetch = $admin->fetch_assoc()){
                        echo "<tr>";
                        echo "<td>" . "Shop Code :" . "</td>";
                        echo "<td>" . $fetch['shop_code'] . "</td>";
                        echo "</tr>";
                        echo "<tr>";
                        echo "<td>" . "Owner Name :" . "</td>";
                        echo "<td>" . $fetch['username'] . "</td>";
                        echo "</tr>";
                        echo "<tr>";
                        echo "<td>" . "Email :" . "</td>";
                        echo "<td>" . $fetch['email'] . "</td>";
                        echo "</tr>";
                        echo "<tr>";
                        echo "<td>" . "Contact No. :" . "</td>";
                        echo "<td>" . $fetch['mobile'] . "</td>";
                        echo "</tr>";
                        echo "<tr>";
                        echo "<td>" . "Total Cardholder" . "</td>";
                        echo "<td>" . $total . "</td>";
                        echo "</tr>";
                        echo "<tr>";
                        echo "<td>" . "Address :" . "</td>";
                        echo "<td>" . $fetch['address'] . "</td>";
                        echo "</tr>";

                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // JavaScript to close the popup
    function closePopup() {
        document.getElementById("statusPopup").style.display = "none";
    }
</script>
</body>
</html>
