<?php
session_start();
ob_start();
ob_clean();
if ( isset( $_SESSION["logged"] ) ) {
    if ( $_SESSION["logged"] == "T" ) {

        $donation_id       = null;
        $donor_name        = null;
        $donor_email       = null;
        $donor_phone       = null;
        $campaign_id       = null;
        $donation_category = null;
        $amount            = null;
        $message           = null;
        $is_anonymous      = null;
        $added_on          = null;
        $serial_no         = 1;

        require 'includes/config.php';
        $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
        if ( $conn->connect_error ) {
            trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
        }
        $sql  = "SELECT donation_id, donor_name, donor_email, donor_phone, campaign_id, donation_category, amount, message, is_anonymous, added_on FROM donation ORDER BY added_on DESC";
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
          <title>HopeHands - View Donations</title>
          <link rel="stylesheet" href="style.css">
        </head>
        <body>
        <?php require 'includes/header.php'; ?>

          <div id="main">

            <div class="section">
              <h2>All Donations</h2>

              <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                <tr>
                  <th>Sr.#</th>
                  <th>ID</th>
                  <th>Donor Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Campaign ID</th>
                  <th>Category</th>
                  <th>Amount (PKR)</th>
                  <th>Anonymous</th>
                  <th>Date</th>
                  <th>Delete</th>
                </tr>
                </thead>
                <tbody>
                <?php
                if ( $stmt->num_rows > 0 ) {
                    $stmt->bind_result( $donation_id, $donor_name, $donor_email, $donor_phone, $campaign_id, $donation_category, $amount, $message, $is_anonymous, $added_on );
                    while ( $stmt->fetch() ) {
                        ?>
                        <tr>
                          <td><?php echo $serial_no; ?></td>
                          <td><?php echo $donation_id; ?></td>
                          <td><?php echo $is_anonymous ? 'Anonymous' : $donor_name; ?></td>
                          <td><?php echo $donor_email; ?></td>
                          <td><?php echo $donor_phone; ?></td>
                          <td><?php echo $campaign_id ?? 'General'; ?></td>
                          <td><?php echo $donation_category; ?></td>
                          <td><?php echo number_format( $amount ); ?></td>
                          <td><?php echo $is_anonymous ? 'Yes' : 'No'; ?></td>
                          <td><?php echo $added_on; ?></td>
                          <td>
                            <form action="delete_donation.php" method="post">
                              <input type="hidden" name="donation_id" value="<?php echo $donation_id; ?>">
                              <input type="submit" value="Delete">
                            </form>
                          </td>
                        </tr>
                        <?php
                        $serial_no++;
                    }
                } else {
                    echo "<tr><td colspan='11'>No donations found.</td></tr>";
                }
                ?>
                </tbody>
                <tfoot>
                <tr>
                  <th>Sr.#</th>
                  <th>ID</th>
                  <th>Donor Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Campaign ID</th>
                  <th>Category</th>
                  <th>Amount (PKR)</th>
                  <th>Anonymous</th>
                  <th>Date</th>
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
