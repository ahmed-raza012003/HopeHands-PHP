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

        if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {
            if ( isset( $_POST['event_id'] ) ) {
                $event_id = $_POST['event_id'];
            }
            require 'includes/config.php';
            $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
            if ( $conn->connect_error ) {
                trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
            }
            $sql  = "SELECT event_id, title, description, event_date, location, status, added_on FROM event WHERE event_id = ?";
            $stmt = $conn->prepare( $sql );
            if ( $stmt === false ) {
                trigger_error( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR );
            }
            $stmt->bind_param( 'i', $event_id );
            $stmt->execute();
            $stmt->store_result();
            if ( $stmt->num_rows > 0 ) {
                $stmt->bind_result( $event_id, $title, $description, $event_date, $location, $status, $added_on );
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
          <title>HopeHands - Edit Event</title>
          <link rel="stylesheet" href="style.css">
        </head>
        <body>
        <?php require 'includes/header.php'; ?>

          <div id="main">

            <div class="section">
              <h2>Edit Event</h2>

              <form action="edit_event_action.php" method="post">
                <fieldset>
                  <legend>Event Details</legend>
                  <p>
                    <label for="title">Event Title:</label><br>
                    <input type="text" id="title" name="title" size="50"
                           value="<?php echo htmlspecialchars( $title ?? '' ); ?>" required>
                  </p>
                  <p>
                    <label for="description">Description:</label><br>
                    <textarea id="description" name="description" rows="4" cols="50"><?php echo htmlspecialchars( $description ?? '' ); ?></textarea>
                  </p>
                  <p>
                    <label for="event_date">Event Date:</label><br>
                    <input type="date" id="event_date" name="event_date"
                           value="<?php echo htmlspecialchars( $event_date ?? '' ); ?>" required>
                  </p>
                  <p>
                    <label for="location">Location:</label><br>
                    <input type="text" id="location" name="location" size="50"
                           value="<?php echo htmlspecialchars( $location ?? '' ); ?>" required>
                  </p>
                  <p>
                    <label for="status">Status:</label><br>
                    <select id="status" name="status">
                      <option value="Upcoming" <?php if ( $status == 'Upcoming' ) echo 'selected'; ?>>Upcoming</option>
                      <option value="Completed" <?php if ( $status == 'Completed' ) echo 'selected'; ?>>Completed</option>
                      <option value="Cancelled" <?php if ( $status == 'Cancelled' ) echo 'selected'; ?>>Cancelled</option>
                    </select>
                  </p>
                  <input type="hidden" name="event_id" value="<?php echo $event_id; ?>">
                  <input type="hidden" name="added_on" value="<?php echo $added_on; ?>">
                  <p>
                    <input type="submit" value="Update Event">
                  </p>
                </fieldset>
              </form>
            </div>

            <hr>
            <div class="section">
              <p>
                <button onclick="history.go(-1);">Go Back</button>
                &nbsp;&nbsp;
                <a href="view_events.php">View All Events</a>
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
