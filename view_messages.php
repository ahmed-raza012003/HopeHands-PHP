<?php
session_start();
ob_start();
ob_clean();
if ( isset( $_SESSION["logged"] ) ) {
    if ( $_SESSION["logged"] == "T" ) {

        $message_id = null;
        $full_name  = null;
        $email      = null;
        $phone      = null;
        $subject    = null;
        $query_type = null;
        $message    = null;
        $added_on   = null;
        $serial_no  = 1;

        require 'includes/config.php';
        $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
        if ( $conn->connect_error ) {
            trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
        }
        $sql  = "SELECT message_id, full_name, email, phone, subject, query_type, message, added_on FROM contact_message ORDER BY added_on DESC";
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
          <title>HopeHands - View Messages</title>
          <link rel="stylesheet" href="style.css">
        </head>
        <body>
        <?php require 'includes/header.php'; ?>

          <div id="main">

            <div class="section">
              <h2>Contact Messages</h2>

              <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                <tr>
                  <th>Sr.#</th>
                  <th>ID</th>
                  <th>Full Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Subject</th>
                  <th>Query Type</th>
                  <th>Message</th>
                  <th>Received On</th>
                  <th>Delete</th>
                </tr>
                </thead>
                <tbody>
                <?php
                if ( $stmt->num_rows > 0 ) {
                    $stmt->bind_result( $message_id, $full_name, $email, $phone, $subject, $query_type, $message, $added_on );
                    while ( $stmt->fetch() ) {
                        ?>
                        <tr>
                          <td><?php echo $serial_no; ?></td>
                          <td><?php echo $message_id; ?></td>
                          <td><?php echo $full_name; ?></td>
                          <td><?php echo $email; ?></td>
                          <td><?php echo $phone; ?></td>
                          <td><?php echo $subject; ?></td>
                          <td><?php echo $query_type; ?></td>
                          <td><?php echo $message; ?></td>
                          <td><?php echo $added_on; ?></td>
                          <td>
                            <form action="delete_message.php" method="post">
                              <input type="hidden" name="message_id" value="<?php echo $message_id; ?>">
                              <input type="submit" value="Delete">
                            </form>
                          </td>
                        </tr>
                        <?php
                        $serial_no++;
                    }
                } else {
                    echo "<tr><td colspan='10'>No messages found.</td></tr>";
                }
                ?>
                </tbody>
                <tfoot>
                <tr>
                  <th>Sr.#</th>
                  <th>ID</th>
                  <th>Full Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Subject</th>
                  <th>Query Type</th>
                  <th>Message</th>
                  <th>Received On</th>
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
