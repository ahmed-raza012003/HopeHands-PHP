<?php
session_start();
ob_start();
ob_clean();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>HopeHands - Admin Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'includes/header.php'; ?>

  <div id="main">

    <div class="section">
      <h2>Admin Login</h2>
      <p>Please enter your admin credentials to access the management panel.</p>

      <?php
      if ( isset( $_GET['status'] ) ) {
          if ( $_GET['status'] == "logout" ) {
              echo "<p class='success'><br><b>You have been successfully Logged Out.</b><br><br></p>";
          } else if ( $_GET['status'] == "error" ) {
              echo "<p class='error'><br>Either Username or Password is Incorrect. Please Try Again.<br><br></p>";
          } else if ( $_GET['status'] == "resubmitted" ) {
              echo "<p class='error'><br>Either Username or Password is Incorrect. Or You Have Resubmitted the Form.<br><br></p>";
          } else if ( $_GET['status'] == "unauthorized" ) {
              echo "<p class='error'><br>Sorry You Are not Authorized to view this page. Please Log in.<br><br></p>";
          }
      }
      ?>

      <form action="login_action.php" method="post">
        <fieldset>
          <legend>Login Info</legend>
          <p>
            <label for="username">Username:</label><br>
            <input type="text" id="username" name="username" size="40" required>
          </p>
          <p>
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" size="40" required>
          </p>
          <p>
            <input type="submit" value="Login">
          </p>
        </fieldset>
      </form>
    </div>

    <hr>

    <div class="section">
      <p><a href="index.php">Back to Home</a></p>
    </div>

  </div>

  <hr>
<?php require 'includes/footer.php'; ?>
</body>
</html>
