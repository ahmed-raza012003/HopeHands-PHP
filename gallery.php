<?php
session_start();
ob_start();
ob_clean();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>HopeHands - Photo Gallery</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'includes/header.php'; ?>

  <div id="main">

    <div class="section">
      <h2>Photo Gallery</h2>
      <p>
        This gallery shows photos from HopeHands activities such as medical assistance,
        food distribution, hospital visits, and community events.
      </p>
    </div>

    <hr>

    <?php
    require 'includes/config.php';
    $gallery_id = null;
    $image_name = null;
    $caption    = null;
    $added_on   = null;

    $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
    if ( $conn->connect_error ) {
        trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
    }
    $sql  = "SELECT gallery_id, image_name, caption, added_on FROM gallery";
    $stmt = $conn->prepare( $sql );
    if ( $stmt === false ) {
        trigger_error( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR );
    }
    $stmt->execute();
    $stmt->store_result();

    if ( $stmt->num_rows > 0 ) {
        $stmt->bind_result( $gallery_id, $image_name, $caption, $added_on );
        while ( $stmt->fetch() ) {
            ?>
            <div class="section">
              <h3><?php echo htmlspecialchars( $caption ); ?></h3>
              <p>
                <img src="images/<?php echo htmlspecialchars( $image_name ); ?>"
                     alt="<?php echo htmlspecialchars( $caption ); ?>"
                     width="400" height="280">
              </p>
              <p><?php echo htmlspecialchars( $caption ); ?></p>
            </div>
            <hr>
            <?php
        }
    } else {
        echo "<div class='section'><p>No gallery images found.</p></div><hr>";
    }
    $conn->close();
    ?>

    <div class="section">
      <p>
        <a href="index.php">Back to Home</a> &nbsp;&nbsp;
        <a href="events.php">View Upcoming Events &rarr;</a>
      </p>
    </div>

  </div>

  <hr>
<?php require 'includes/footer.php'; ?>
</body>
</html>
