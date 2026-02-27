<?php
include 'db.php';
session_start();
$error_message = "";
if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $shop_id = $_POST['shop-id'];

    $sql=$con->query("SELECT email,password,shop_code from admins where email = '$email' AND password = '$password' AND shop_code = '$shop_id'");
    if($sql->num_rows){
      $name = $con->query("SELECT username from admins where email= '$email'");
      if($name->num_rows){
        $row = $name->fetch_assoc();
        $_SESSION['username'] = $row['username'];
      }
      $_SESSION['shop'] = $shop_id;
      header ("Location: home.php");
    }else{
      $error_message = "Invalid Email or Password";
    }
}
?>




<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Login</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <div class="admin-body">
    <body>
        <div class="goto-main-page">
          <a href="index.html">Go To Main Page</a>
        </div>
      <div class="admin-login-container">
      <?php
if (!empty($error_message)) {
    echo '<div class="error-message" id="errorBox">';
    echo '<span> ⚠ ' . htmlspecialchars($error_message) . '</span>';
    echo '<button class="add-user-close-btn" onclick="closeError()">✖</button>';
    echo '</div>';
}
?>
        <div class="admin-login-heading">
        <h1>Admin Login</h1>
        </div>
        <div class="admin-line">
          <hr />
        </div>
        <form class="admin-login-form" method="POST">
          <div class="form-group">
            <label for="admin-email"><b>Email</b></label>
            <input
              type="email"
              id="admin-email"
              name="email"
              autocomplete="off"
              placeholder="Enter Admin Email"
              required
            />
          </div>
          <div class="form-group">
            <label for="admin-password"><b>Password</b></label>
            <input
              type="password"
              id="admin-password"
              name="password"
              placeholder="Enter Password"
              required
            />
          </div>
          <div class="form-group">
            <label for="shop-id"><b>Shop-Id</b></label>
            <input
              type="number"
              id="shop-id"
              name="shop-id"
              placeholder="Enter shop-id"
              required
            />
          </div>
          <button type="submit" class="login-btn" name="submit"><b>Login</b></button>
        </form>

        <div class="new-registration-button">
          <a href="register1.php" 
            ><b>New Registration</b></a>
          
        </div>
      </div>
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
      </script>
    </body>
  </div>
</html>
