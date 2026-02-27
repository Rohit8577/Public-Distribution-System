<?php
include 'db.php';
session_start();
$email = $_SESSION['email'];

// Fetch the checkbox value from the database when the page loads
$result = $con->query("SELECT Session FROM admin_details WHERE email = '$email'");
$row = $result->fetch_assoc();
$checkboxValue = $row['Session']; // Retrieve value from database

// Toggle the value when form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $checkboxValue = $checkboxValue == 1 ? 0 : 1; // Toggle the value
    // Update the new value in the database
    $con->query("UPDATE admin_details SET Session = $checkboxValue WHERE email='$email'");
}

$pageTitle = $checkboxValue == 1 ? "Voting Start" : "Voting Stop";

$sql = $con->query("SELECT * from party");

$winner = $con->query("SELECT MAX(vote) as vote FROM party");
$row1 = $winner->fetch_assoc(); // Fetch the result as an associative array
$win = $row1['vote']; // Access the 'vote' column

$par = $con->query("SELECT party from party where vote = $win");
if($par->num_rows){
    $row2 = $par->fetch_assoc();
    $part = $row2['party'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <style>
        /* Container for the slider */
        .slider-container {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 30px;
        }

        /* Hidden checkbox input */
        .slider-container input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        /* Slider track */
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 30px;
        }

        /* Slider circle (handle) */
        .slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        /* When input is checked, change slider color */
        input:checked + .slider {
            background-color: #4CAF50;
        }

        /* Move the slider handle when checked */
        input:checked + .slider:before {
            transform: translateX(30px);
        }

        /* Text Display */
        .status-text {
            margin-top: 10px;
            font-size: 18px;
            font-weight: bold;
        }

        
        table {
            width: 50%;
            margin: 20px auto;
            border-collapse: collapse;
            text-align: center;
            font-family: Arial, sans-serif;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
    
    </style>
</head>
<body>
    <p class="status-text">Current Status: <strong><?php echo $checkboxValue == 1 ? "Voting Started" : "Voting Stopped"; ?></strong></p>

    <!-- Form -->
    <form method="POST" action="">
        <!-- Slider Toggle -->
        <label class="slider-container">
            <input type="checkbox" name="checkbox_toggle" onchange="this.form.submit()" <?php echo $checkboxValue ? 'checked' : ''; ?>>
            <span class="slider"></span>
        </label>
    </form>

    <h2 style="text-align: center;">Party Votes Table</h2>
    <table>
        <thead>
            <tr>
                <th>Party</th>
                <th>Total Votes</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                if($sql->num_rows)
                {
                   while( $fetch = $sql->fetch_assoc()){
                    echo "<tr>";
                    echo "<td>" .$fetch['party']. "</td>";
                    echo "<td>" .$fetch['vote']. "</td>";
                    echo "</tr>";
                   }
                }
            ?>
        </tbody>
    </table>

<?php
if($checkboxValue === 0){
    echo "Winner";
    echo $part;
    echo $win;
}

?>
</body>
</html>
