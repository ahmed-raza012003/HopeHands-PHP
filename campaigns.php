<?php
session_start();
ob_start();
ob_clean();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>HopeHands - Our Campaigns</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'includes/header.php'; ?>

  <div id="main">

    <div class="section">
      <h2>Our Campaigns</h2>
      <p>
        Below are our current and recent fundraising campaigns. Each campaign targets
        a specific need &mdash; from covering surgery costs for a poor patient to providing
        monthly food packages for struggling families.
      </p>
    </div>

    <hr>

    <?php
    require 'includes/config.php';
    $campaign_id   = null;
    $title         = null;
    $category      = null;
    $description   = null;
    $goal_amount   = null;
    $raised_amount = null;
    $status        = null;
    $added_on      = null;

    $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
    if ( $conn->connect_error ) {
        trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
    }
    $sql  = "SELECT campaign_id, title, category, description, goal_amount, raised_amount, status, added_on FROM campaign";
    $stmt = $conn->prepare( $sql );
    if ( $stmt === false ) {
        trigger_error( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR );
    }
    $stmt->execute();
    $stmt->store_result();

    if ( $stmt->num_rows > 0 ) {
        $stmt->bind_result( $campaign_id, $title, $category, $description, $goal_amount, $raised_amount, $status, $added_on );
        while ( $stmt->fetch() ) {
            ?>
            <div class="section">
              <h3><?php echo $title; ?></h3>
              <p><?php echo $description; ?></p>
              <ul>
                <li><strong>Category:</strong> <?php echo $category; ?></li>
                <li><strong>Fundraising Goal:</strong> PKR <?php echo number_format( $goal_amount ); ?></li>
                <li><strong>Amount Raised So Far:</strong> PKR <?php echo number_format( $raised_amount ); ?></li>
                <li><strong>Campaign Status:</strong> <?php echo $status; ?></li>
              </ul>
              <form action="donate.php" method="get">
                <input type="hidden" name="campaign_id" value="<?php echo $campaign_id; ?>">
                <input type="submit" value="Donate to this Campaign &rarr;">
              </form>
            </div>
            <hr>
            <?php
        }
    } else {
        echo "<div class='section'><p>No campaigns found in the database.</p></div><hr>";
    }
    $conn->close();
    ?>

    <div class="section">
      <p>
        <a href="index.php">Back to Home</a> &nbsp;&nbsp;
        <a href="donate.php">Go to Donation Page &rarr;</a>
      </p>
    </div>

  </div>

  <hr>
<?php require 'includes/footer.php'; ?>
</body>
</html>
