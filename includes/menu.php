<ul class="menu">
    <li><a href="index.php">Home</a></li>
    <li><a href="about.php">About Us</a></li>
    <li><a href="campaigns.php">Our Campaigns</a></li>
    <li><a href="gallery.php">Gallery</a></li>
    <li><a href="events.php">Events</a></li>
    <li><a href="donate.php">Donate Now</a></li>
    <li><a href="contact.php">Contact Us</a></li>
    <?php
    if ( isset( $_SESSION["logged"] ) ) {
        if ( $_SESSION["logged"] == "T" ) {
            ?>
            <li><a href="add_campaign.php">Add Campaign</a></li>
            <li><a href="view_campaigns.php">View Campaigns</a></li>
            <li><a href="add_event.php">Add Event</a></li>
            <li><a href="view_events.php">View Events</a></li>
            <li><a href="view_donations.php">Donations</a></li>
            <li><a href="view_messages.php">Messages</a></li>
            <li class="login_link"><a class="right_link" href="signout.php">Sign Out</a></li>
            <?php
        } else {
            ?>
            <li class="login_link"><a class="right_link" href="login.php">Admin Login</a></li>
            <?php
        }
    } else {
        ?>
        <li class="login_link"><a class="right_link" href="login.php">Admin Login</a></li>
        <?php
    }
    ?>
</ul>
