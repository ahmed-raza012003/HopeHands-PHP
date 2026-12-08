<?php
session_start();
ob_start();
ob_clean();
if ( isset( $_SESSION["logged"] ) ) {
    if ( $_SESSION["logged"] == "T" ) {
        $campaign_id   = null;
        $title         = null;
        $category      = null;
        $goal_amount   = null;
        $raised_amount = null;
        $status        = null;
        $added_on      = null;
        $serial_no     = 1;

        require 'includes/config.php';
        $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
        if ( $conn->connect_error ) {
            trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
        }
        $sql  = "SELECT campaign_id, title, category, goal_amount, raised_amount, status, added_on FROM campaign";
        $stmt = $conn->prepare( $sql );
        if ( $stmt === false ) {
            trigger_error( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR );
        }
        $stmt->execute();
        $stmt->store_result();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
          <meta charset="UTF-8">
          <title>HopeHands - Manage Campaigns</title>
          <link rel="stylesheet" href="style.css">
        </head>
        <body>
        <?php require 'includes/header.php'; ?>

          <div id="main">

            <div class="section">
              <h2>Manage Campaigns</h2>
              <p><a href="add_campaign.php">+ Add New Campaign</a></p>

              <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                <tr>
                  <th>Sr.#</th>
                  <th>ID</th>
                  <th>Title</th>
                  <th>Category</th>
                  <th>Goal (PKR)</th>
                  <th>Raised (PKR)</th>
                  <th>Status</th>
                  <th>Added On</th>
                  <th>Edit</th>
                  <th>Delete</th>
                </tr>
                </thead>
                <tbody>
                <?php
                if ( $stmt->num_rows > 0 ) {
                    $stmt->bind_result( $campaign_id, $title, $category, $goal_amount, $raised_amount, $status, $added_on );
                    while ( $stmt->fetch() ) {
                        ?>
                        <tr>
                          <td><?php echo $serial_no; ?></td>
                          <td><?php echo $campaign_id; ?></td>
                          <td><?php echo $title; ?></td>
                          <td><?php echo $category; ?></td>
                          <td><?php echo number_format( $goal_amount ); ?></td>
                          <td><?php echo number_format( $raised_amount ); ?></td>
                          <td><?php echo $status; ?></td>
                          <td><?php echo $added_on; ?></td>
                          <td>
                            <form action="edit_campaign.php" method="post">
                              <input type="hidden" name="campaign_id" value="<?php echo $campaign_id; ?>">
                              <input type="submit" value="Edit">
                            </form>
                          </td>
                          <td>
                            <form action="delete_campaign.php" method="post">
                              <input type="hidden" name="campaign_id" value="<?php echo $campaign_id; ?>">
                              <input type="submit" value="Delete">
                            </form>
                          </td>
                        </tr>
                        <?php
                        $serial_no++;
                    }
                } else {
                    echo "<tr><td colspan='10'>No campaigns found.</td></tr>";
                }
                ?>
                </tbody>
                <tfoot>
                <tr>
                  <th>Sr.#</th>
                  <th>ID</th>
                  <th>Title</th>
                  <th>Category</th>
                  <th>Goal (PKR)</th>
                  <th>Raised (PKR)</th>
                  <th>Status</th>
                  <th>Added On</th>
                  <th>Edit</th>
                  <th>Delete</th>
                </tr>
                </tfoot>
              </table>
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
