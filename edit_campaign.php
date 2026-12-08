<?php
session_start();
ob_start();
ob_clean();
if ( isset( $_SESSION["logged"] ) ) {
    if ( $_SESSION["logged"] == "T" ) {

        $campaign_id   = null;
        $title         = null;
        $category      = null;
        $description   = null;
        $goal_amount   = null;
        $raised_amount = null;
        $status        = null;
        $added_on      = null;

        if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {
            if ( isset( $_POST['campaign_id'] ) ) {
                $campaign_id = $_POST['campaign_id'];
            }
            require 'includes/config.php';
            $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
            if ( $conn->connect_error ) {
                trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
            }
            $sql  = "SELECT campaign_id, title, category, description, goal_amount, raised_amount, status, added_on FROM campaign WHERE campaign_id = ?";
            $stmt = $conn->prepare( $sql );
            if ( $stmt === false ) {
                trigger_error( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR );
            }
            $stmt->bind_param( 'i', $campaign_id );
            $stmt->execute();
            $stmt->store_result();
            if ( $stmt->num_rows > 0 ) {
                $stmt->bind_result( $campaign_id, $title, $category, $description, $goal_amount, $raised_amount, $status, $added_on );
                while ( $stmt->fetch() ) {
                }
            }
            $conn->close();
        }
        ?>
        <!DOCTYPE html>
        <html>
        <head>
          <meta charset="UTF-8">
          <title>HopeHands - Edit Campaign</title>
          <link rel="stylesheet" href="style.css">
        </head>
        <body>
        <?php require 'includes/header.php'; ?>

          <div id="main">

            <div class="section">
              <h2>Edit Campaign</h2>

              <form action="edit_campaign_action.php" method="post">
                <fieldset>
                  <legend>Campaign Details</legend>
                  <p>
                    <label for="title">Campaign Title:</label><br>
                    <input type="text" id="title" name="title" size="50"
                           value="<?php echo htmlspecialchars( $title ?? '' ); ?>" required>
                  </p>
                  <p>
                    <label for="category">Category:</label><br>
                    <select id="category" name="category">
                      <option value="">-- Select Category --</option>
                      <option value="Medical Assistance"
                          <?php if ( $category == 'Medical Assistance' ) echo 'selected'; ?>>Medical Assistance</option>
                      <option value="Food for Families"
                          <?php if ( $category == 'Food for Families' ) echo 'selected'; ?>>Food for Families</option>
                    </select>
                  </p>
                  <p>
                    <label for="description">Description:</label><br>
                    <textarea id="description" name="description" rows="5" cols="50"><?php echo htmlspecialchars( $description ?? '' ); ?></textarea>
                  </p>
                  <p>
                    <label for="goal_amount">Fundraising Goal (PKR):</label><br>
                    <input type="number" id="goal_amount" name="goal_amount" min="1"
                           value="<?php echo htmlspecialchars( $goal_amount ?? '' ); ?>" required>
                  </p>
                  <p>
                    <label for="status">Status:</label><br>
                    <select id="status" name="status">
                      <option value="Active" <?php if ( $status == 'Active' ) echo 'selected'; ?>>Active</option>
                      <option value="Paused" <?php if ( $status == 'Paused' ) echo 'selected'; ?>>Paused</option>
                      <option value="Completed" <?php if ( $status == 'Completed' ) echo 'selected'; ?>>Completed</option>
                    </select>
                  </p>
                  <input type="hidden" name="campaign_id" value="<?php echo $campaign_id; ?>">
                  <input type="hidden" name="added_on" value="<?php echo $added_on; ?>">
                  <p>
                    <input type="submit" value="Update Campaign">
                  </p>
                </fieldset>
              </form>
            </div>

            <hr>
            <div class="section">
              <p>
                <button onclick="history.go(-1);">Go Back</button>
                &nbsp;&nbsp;
                <a href="view_campaigns.php">View All Campaigns</a>
              </p>
            </div>

          </div>

          <hr>
        <?php require 'includes/footer.php'; ?>
        </body>
        </html>
        <?php
    } else {
        header( "Location: login.php?status=unauthorized" );
    }
} else {
    header( "Location: login.php?status=unauthorized" );
}
?>
