  <div id="header">
    <h1>HopeHands</h1>
    <p><em>Bringing Hope, One Hand at a Time</em></p>
  </div>

  <div id="nav">
    <strong>Navigate:</strong>
    <a href="index.php">Home</a> |
    <a href="about.php">About Us</a> |
    <a href="campaigns.php">Our Campaigns</a> |
    <a href="gallery.php">Gallery</a> |
    <a href="events.php">Events</a> |
    <a href="donate.php">Donate Now</a> |
    <a href="contact.php">Contact Us</a>
    <?php
    if ( isset( $_SESSION["logged"] ) && $_SESSION["logged"] == "T" ) {
        ?>
        | <a href="add_campaign.php" class="admin-link">Add Campaign</a>
        | <a href="view_campaigns.php" class="admin-link">Manage Campaigns</a>
        | <a href="add_event.php" class="admin-link">Add Event</a>
        | <a href="view_events.php" class="admin-link">Manage Events</a>
        | <a href="view_donations.php" class="admin-link">Donations</a>
        | <a href="view_messages.php" class="admin-link">Messages</a>
        | <a href="signout.php" class="admin-link">Sign Out</a>
        <?php
    } else {
        ?>
        | <a href="login.php">Admin Login</a>
        <?php
    }
    ?>
  </div>

  <hr>
<?php
if ( isset( $_SESSION['status_msg'] ) ) {
    ?>
    <div id="main">
      <p class="<?php echo $_SESSION['status_type']; ?>">
          <?php echo $_SESSION['status_msg']; ?>
      </p>
    </div>
    <?php
    unset( $_SESSION['status_msg'], $_SESSION['status_type'] );
}
?>
