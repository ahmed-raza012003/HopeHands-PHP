<?php
session_start();
ob_start();
ob_clean();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>HopeHands - Events</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'includes/header.php'; ?>

  <div id="main">

    <div class="section">
      <h2>Our Events</h2>
      <p>
        HopeHands organizes charity events to support poor patients and needy families.
        Below are our upcoming and past events.
      </p>
    </div>

    <hr>

    <?php
    require 'includes/config.php';
    $event_id    = null;
    $title       = null;
    $description = null;
    $event_date  = null;
    $location    = null;
    $status      = null;

    $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
    if ( $conn->connect_error ) {
        trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
    }
    $sql  = "SELECT event_id, title, description, event_date, location, status FROM event ORDER BY event_date DESC";
    $stmt = $conn->prepare( $sql );
    if ( $stmt === false ) {
        trigger_error( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR );
    }
    $stmt->execute();
    $stmt->store_result();

    if ( $stmt->num_rows > 0 ) {
        $stmt->bind_result( $event_id, $title, $description, $event_date, $location, $status );
        while ( $stmt->fetch() ) {
            ?>
            <div class="section">
              <h3><?php echo $title; ?></h3>
              <p><?php echo $description; ?></p>
              <ul>
                <li><strong>Date:</strong> <?php echo $event_date; ?></li>
                <li><strong>Location:</strong> <?php echo $location; ?></li>
                <li><strong>Status:</strong> <?php echo $status; ?></li>
              </ul>
              <?php if ( $status == 'Upcoming' ) { ?>
              <p><a href="donate.php">Support this Event &rarr;</a></p>
              <?php } ?>
            </div>
            <hr>
            <?php
        }
    } else {
        echo "<div class='section'><p>No events found in the database.</p></div><hr>";
    }
    $conn->close();
    ?>

    <div class="section">
      <p>
        <a href="index.php">Back to Home</a> &nbsp;&nbsp;
        <a href="gallery.php">View Photo Gallery</a> &nbsp;&nbsp;
        <a href="donate.php">Donate Now &rarr;</a>
      </p>
    </div>

  </div>

  <hr>
<?php require 'includes/footer.php'; ?>
</body>
</html>
