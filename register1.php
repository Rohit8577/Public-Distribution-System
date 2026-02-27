<?php
include 'db.php';
$error_message = "";
$success ="";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']); // Directly using plain-text password
    $email = trim($_POST['email']);
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];

    $check = $con->query("SELECT email from admins where email = '$email'");
    if($check->num_rows){
      $error_message = "Email Already Exist";
    }else{
      $code = $con->query("SELECT MAX(shop_code) as 'max' from admins");
      if($code->num_rows){
        $row = $code->fetch_assoc();
        $shop_code = $row['max']+1;
      }
      $insert = $con->query("INSERT INTO admins (shop_code, email,password,username,mobile,address) VALUES ('$shop_code','$email','$password','$username','$mobile','$address')");
      if($insert){
        $success = "Register Successfully";
      }
    }
}

$con->close();
?>



<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>New Registration</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
    <body class="register-body">
      
        <div class="goto-main-page">
          <a href="index.html">Go To Main Page</a>
        </div>
      
        


      <div class="register-container">

      <?php if (!empty($success)): ?>
<div class="success-message2">
    <span class="tick-symbol">✔</span>
    <?php echo htmlspecialchars($success); ?>
    <span class="close-btn" onclick="closeMessage()">&times;</span>
</div>
<?php endif; ?>
        <?php
        if (!empty($error_message)) {
          echo '<div class="error-message" id="errorBox">';
          echo '<span> ⚠ ' . htmlspecialchars($error_message) . '</span>';
          echo '<button class="add-user-close-btn" onclick="closeError()">✖</button>';
          echo '</div>';
      }
      ?>

        <h1>New Admin Registration</h1>
        <div class="register-line">
          <hr />
        </div>
        <form action="register1.php" method="POST">
          <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" autocomplete="off" name="username" required />
          </div>
          <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" autocomplete="off" name="email" required />
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required />
          </div>
          <div class="form-group">
  <label for="mobile">Mobile</label>
  <input type="tel" id="mobile" name="mobile" required />
</div>

<div class="form-group">
  <label for="address">Address</label>
  <input type="text" id="address" name="address" required />
</div>
          
          <button type="submit" class="new-register-btn">Register</button>
        </form>
      <script>
        function closeError() {
    const errorBox = document.getElementById('errorBox');
    if (errorBox) {
        errorBox.style.opacity = '0'; // Fade-out effect
        setTimeout(() => {
            errorBox.style.display = 'none'; // Hide the error box after fade-out
        }, 300); // Match the duration of the fade-out effect
    }
}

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
  </div>
</html>
