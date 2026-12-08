<?php
session_start();
ob_start();
ob_clean();
if ( isset( $_SESSION["logged"] ) ) {
    if ( $_SESSION["logged"] == "T" ) {

        $event_id    = null;
        $title       = null;
        $description = null;
        $event_date  = null;
        $location    = null;
        $status      = null;
        $added_on    = null;
        $serial_no   = 1;

        require 'includes/config.php';
        $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
        if ( $conn->connect_error ) {
            trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
        }
        $sql  = "SELECT event_id, title, description, event_date, location, status, added_on FROM event ORDER BY event_date DESC";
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
          <title>HopeHands - Manage Events</title>
          <link rel="stylesheet" href="style.css">
        </head>
        <body>
        <?php require 'includes/header.php'; ?>

          <div id="main">

            <div class="section">
              <h2>Manage Events</h2>
              <p><a href="add_event.php">+ Add New Event</a></p>

              <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                <tr>
                  <th>Sr.#</th>
                  <th>ID</th>
                  <th>Title</th>
                  <th>Event Date</th>
                  <th>Location</th>
                  <th>Status</th>
                  <th>Added On</th>
                  <th>Edit</th>
                  <th>Delete</th>
                </tr>
                </thead>
                <tbody>
                <?php
                if ( $stmt->num_rows > 0 ) {
                    $stmt->bind_result( $event_id, $title, $description, $event_date, $location, $status, $added_on );
                    while ( $stmt->fetch() ) {
                        ?>
                        <tr>
                          <td><?php echo $serial_no; ?></td>
                          <td><?php echo $event_id; ?></td>
                          <td><?php echo $title; ?></td>
                          <td><?php echo $event_date; ?></td>
                          <td><?php echo $location; ?></td>
                          <td><?php echo $status; ?></td>
                          <td><?php echo $added_on; ?></td>
                          <td>
                            <form action="edit_event.php" method="post">
                              <input type="hidden" name="event_id" value="<?php echo $event_id; ?>">
                              <input type="submit" value="Edit">
                            </form>
                          </td>
                          <td>
                            <form action="delete_event.php" method="post">
                              <input type="hidden" name="event_id" value="<?php echo $event_id; ?>">
                              <input type="submit" value="Delete">
                            </form>
                          </td>
                        </tr>
                        <?php
                        $serial_no++;
                    }
                } else {
                    echo "<tr><td colspan='9'>No events found.</td></tr>";
                }
                ?>
                </tbody>
                <tfoot>
                <tr>
                  <th>Sr.#</th>
                  <th>ID</th>
                  <th>Title</th>
                  <th>Event Date</th>
                  <th>Location</th>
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
