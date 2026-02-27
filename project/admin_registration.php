<?php
include 'db.php';

// Fetch all states
$sql = $con->query("SELECT * FROM state_table ORDER BY State_name");

// Initialize variables
$state_id = $district_options = "";
if (isset($_POST['state'])) {
    $state_id = (int)$_POST['state'];
    $state_query = $con->prepare("SELECT * FROM district_table WHERE State_key = ? ORDER BY District_name");
    $state_query->bind_param("i", $state_id);
    $state_query->execute();
    $district_options = $state_query->get_result();
}

if (isset($_POST['newreg'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $mobile = $_POST['mobile'];
    $district = $_POST['district'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Fetch state name
    $st = $con->prepare("SELECT State_name FROM state_table WHERE State_key = ?");
    $st->bind_param("i", $state_id);
    $st->execute();
    $result = $st->get_result();
    $state_name = $result->fetch_assoc()['State_name'] ?? "";

    // Check for duplicate email
    $check = $con->prepare("SELECT email FROM admin_details WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<p style='color: red;'>Admin with this email already exists!</p>";
    } else {
        $admin_id = $con->query("SELECT * FROM admin_details ORDER BY admin_id DESC LIMIT 1");
        if($admin_id->num_rows)
        {
          $fetch = $admin_id->fetch_assoc();
          $admin = (int)$fetch['admin_id'] +1 ;

        }
        $insert = $con->query("INSERT INTO admin_details (state, district, name, email,password, address, mobile,admin_id) VALUES ( '$state_name', '$district', '$name', '$email','$pass', '$address', '$mobile','$admin')");
        
        if ($insert) {
            echo "<p style='color: green;'>Admin registered successfully!</p>";
        } else {
            echo "<p style='color: red;'>Registration failed. Please try again.</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Registration Page</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Your CSS */
  </style>
</head>
<body>
  <div class="container">
    <h1>Admin Registration</h1>
    <form method="POST">
      <label for="state">State</label>
      <select id="state" name="state" required onchange="this.form.submit()">
        <option value="">Select State</option>
        <?php while ($row = $sql->fetch_assoc()): ?>
          <option value="<?= $row['State_key'] ?>" <?= $row['State_key'] == $state_id ? 'selected' : '' ?>>
            <?= htmlspecialchars($row['State_name']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </form>

    <?php if ($state_id && $district_options): ?>
    <form method="POST">
      <input type="hidden" name="state" value="<?= $state_id ?>">
      <label for="district">District</label>
      <select name="district" id="district" required>
        <option value="">Select District</option>
        <?php while ($row = $district_options->fetch_assoc()): ?>
          <option value="<?= htmlspecialchars($row['District_name']) ?>">
            <?= htmlspecialchars($row['District_name']) ?>
          </option>
        <?php endwhile; ?>
      </select>

      <label for="name">Admin Name</label>
      <input type="text" id="name" name="name" placeholder="Enter Admin Name" required>

      <label for="email">Email :</label>
      <input type="email" id = "email" name="email" placeholder="Enter your email" required>

      <label for="address">Address</label>
      <input id="address" name="address" placeholder="Enter Full Address" rows="3" required></input>

      <label for="mobile">Mobile Number</label>
      <input type="tel" id="mobile" name="mobile" placeholder="Enter Mobile Number" pattern="[0-9]{10}" required>
      
      <label for="password"> Password</label>
      <input type="number" id="password" name="password" placeholder="Enter your password" required>

      <button type="submit" name="newreg">Submit</button>
    </form>
    <?php endif; ?>
  </div>
</body>
</html>