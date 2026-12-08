<?php
session_start();
ob_start();
ob_clean();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>HopeHands - Home</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'includes/header.php'; ?>

  <div id="main">

    <div class="section">
      <h2>Welcome to HopeHands</h2>
      <p>
        HopeHands is a charitable initiative dedicated to helping those who cannot help themselves.
        We collect donations from generous people like you and use them to support poor patients
        who cannot afford medical treatment, and needy families who struggle to put food on the table.
      </p>
      <p>
        Every donation &mdash; big or small &mdash; makes a real difference in someone's life.
        Together, we can spread hope and bring relief to the most vulnerable members of our community.
      </p>
    </div>

    <hr>

    <div class="section">
      <h2>Our Mission</h2>
      <p>
        Our mission is simple: <strong>No one should suffer because they cannot afford help.</strong>
        HopeHands connects kind-hearted donors with people in genuine need, ensuring that funds
        reach those who need them most &mdash; sick patients and hungry families.
      </p>
    </div>

    <hr>

    <div class="section">
      <h2>Our Two Main Causes</h2>

      <h3>1. Medical Assistance for Poor Patients</h3>
      <p>
        <img src="images/medical-aid.jpg" alt="Medical assistance for poor patients" width="350" height="240">
      </p>
      <p>
        Many patients in our community cannot afford basic medical care, medicines, or hospital fees.
        HopeHands raises funds to cover doctor visits, medicines, surgeries, and other medical expenses
        for patients who have no other means of support.
      </p>

      <h3>2. Food for Families in Need</h3>
      <p>
        <img src="images/food-distribution.jpg" alt="Food packages for needy families" width="350" height="240">
      </p>
      <p>
        Hunger is a harsh reality for many families. HopeHands collects donations to provide food
        packages, groceries, and essential supplies to families who are struggling to survive.
        No child should go to bed hungry.
      </p>
    </div>

    <hr>

    <div class="section">
      <h2>Featured Campaigns</h2>
      <?php
      require 'includes/config.php';
      $campaign_id   = null;
      $title         = null;
      $category      = null;
      $goal_amount   = null;
      $raised_amount = null;
      $status        = null;

      $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
      if ( $conn->connect_error ) {
          trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
      }
      $sql  = "SELECT campaign_id, title, category, goal_amount, raised_amount, status FROM campaign WHERE status = 'Active' LIMIT 5";
      $stmt = $conn->prepare( $sql );
      if ( $stmt === false ) {
          trigger_error( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR );
      }
      $stmt->execute();
      $stmt->store_result();
      if ( $stmt->num_rows > 0 ) {
          $stmt->bind_result( $campaign_id, $title, $category, $goal_amount, $raised_amount, $status );
          ?>
          <table border="1" cellpadding="8" cellspacing="0">
            <tr>
              <th>Campaign Title</th>
              <th>Category</th>
              <th>Goal (PKR)</th>
              <th>Raised (PKR)</th>
              <th>Status</th>
              <th>Donate</th>
            </tr>
            <?php
            while ( $stmt->fetch() ) {
                ?>
                <tr>
                  <td><?php echo $title; ?></td>
                  <td><?php echo $category; ?></td>
                  <td><?php echo number_format( $goal_amount ); ?></td>
                  <td><?php echo number_format( $raised_amount ); ?></td>
                  <td><?php echo $status; ?></td>
                  <td>
                    <form action="donate.php" method="get">
                      <input type="hidden" name="campaign_id" value="<?php echo $campaign_id; ?>">
                      <input type="submit" value="Donate Now">
                    </form>
                  </td>
                </tr>
                <?php
            }
            ?>
          </table>
          <?php
      } else {
          echo "<p>No active campaigns at the moment. Please check back soon.</p>";
      }
      $conn->close();
      ?>
    </div>

    <hr>

    <div class="section">
      <h2>Make a Difference Today</h2>
      <p>
        Your generosity can change lives. Whether it is helping a patient receive life-saving treatment
        or ensuring a family has food for the week &mdash; your donation matters.
      </p>
      <p>
        <a href="donate.php"><strong>Click here to Donate Now &rarr;</strong></a>
        &nbsp;&nbsp;
        <a href="campaigns.php"><strong>View All Campaigns &rarr;</strong></a>
      </p>
    </div>

  </div>

  <hr>
<?php require 'includes/footer.php'; ?>
</body>
</html>
