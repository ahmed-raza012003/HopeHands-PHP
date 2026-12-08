<?php
session_start();
ob_start();
ob_clean();
if ( isset( $_SESSION["logged"] ) ) {
    if ( $_SESSION["logged"] == "T" ) {

        if ( empty( $_SESSION['form_token'] ) ) {
            $_SESSION['form_token'] = bin2hex( random_bytes( 32 ) );
        }

        $old_data = null;
        $errors   = null;
        if ( isset( $_SESSION['old_data'] ) && isset( $_SESSION['errors'] ) ) {
            $old_data = $_SESSION['old_data'];
            $errors   = $_SESSION['errors'];
            unset( $_SESSION['old_data'] );
            unset( $_SESSION['errors'] );
        }
        ?>
        <!DOCTYPE html>
        <html>
        <head>
          <meta charset="UTF-8">
          <title>HopeHands - Add Event</title>
          <link rel="stylesheet" href="style.css">
        </head>
        <body>
        <?php require 'includes/header.php'; ?>

          <div id="main">

            <div class="section">
              <h2>Add New Event</h2>

              <form action="add_event_action.php" method="post">
                <input type="hidden" name="form_token"
                       value="<?php echo htmlspecialchars( $_SESSION['form_token'] ); ?>">

                <fieldset>
                  <legend>Event Details</legend>
                  <p>
                    <label for="title">Event Title:</label><br>
                    <input type="text" id="title" name="title" size="50"
                           value="<?php echo htmlspecialchars( $old_data['title'] ?? '' ); ?>" required>
                    <?php if ( isset( $errors['title'] ) ) { ?>
                    <span class="error_form_msg"><?php echo $errors['title']; ?></span>
                    <?php } ?>
                  </p>
                  <p>
                    <label for="description">Description:</label><br>
                    <textarea id="description" name="description" rows="4" cols="50"><?php echo htmlspecialchars( $old_data['description'] ?? '' ); ?></textarea>
                    <?php if ( isset( $errors['description'] ) ) { ?>
                    <span class="error_form_msg"><?php echo $errors['description']; ?></span>
                    <?php } ?>
                  </p>
                  <p>
                    <label for="event_date">Event Date:</label><br>
                    <input type="date" id="event_date" name="event_date"
                           value="<?php echo htmlspecialchars( $old_data['event_date'] ?? '' ); ?>" required>
                    <?php if ( isset( $errors['event_date'] ) ) { ?>
                    <span class="error_form_msg"><?php echo $errors['event_date']; ?></span>
                    <?php } ?>
                  </p>
                  <p>
                    <label for="location">Location:</label><br>
                    <input type="text" id="location" name="location" size="50"
                           placeholder="e.g. Lahore, Punjab"
                           value="<?php echo htmlspecialchars( $old_data['location'] ?? '' ); ?>" required>
                    <?php if ( isset( $errors['location'] ) ) { ?>
                    <span class="error_form_msg"><?php echo $errors['location']; ?></span>
                    <?php } ?>
                  </p>
                  <p>
                    <label for="status">Status:</label><br>
                    <select id="status" name="status">
                      <option value="Upcoming"
                          <?php if ( ( $old_data['status'] ?? 'Upcoming' ) == 'Upcoming' ) echo 'selected'; ?>>Upcoming</option>
                      <option value="Completed"
                          <?php if ( ( $old_data['status'] ?? '' ) == 'Completed' ) echo 'selected'; ?>>Completed</option>
                      <option value="Cancelled"
                          <?php if ( ( $old_data['status'] ?? '' ) == 'Cancelled' ) echo 'selected'; ?>>Cancelled</option>
                    </select>
                  </p>
                  <p>
                    <input type="submit" value="Add Event">
                    <input type="reset" value="Clear Form">
                  </p>
                </fieldset>
              </form>
            </div>

            <hr>
            <div class="section">
              <p><a href="view_events.php">View All Events</a></p>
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
