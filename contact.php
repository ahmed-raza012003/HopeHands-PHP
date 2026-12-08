<?php
session_start();
ob_start();
ob_clean();

$old_data = null;
$errors   = null;
if ( isset( $_SESSION['old_data'] ) && isset( $_SESSION['errors'] ) ) {
    $old_data = $_SESSION['old_data'];
    $errors   = $_SESSION['errors'];
    unset( $_SESSION['old_data'] );
    unset( $_SESSION['errors'] );
}
if ( empty( $_SESSION['form_token'] ) ) {
    $_SESSION['form_token'] = bin2hex( random_bytes( 32 ) );
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>HopeHands - Contact Us</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'includes/header.php'; ?>

  <div id="main">

    <div class="section">
      <h2>Contact Us</h2>
      <p>
        We would love to hear from you. Whether you have a question about our campaigns,
        want to volunteer, or need help with a donation &mdash; feel free to get in touch with us.
      </p>
    </div>

    <hr>

    <div class="section">
      <h2>Send Us a Message</h2>
      <p>Fill in the form below and we will get back to you as soon as possible.</p>

      <form action="contact_action.php" method="post">
        <input type="hidden" name="form_token"
               value="<?php echo htmlspecialchars( $_SESSION['form_token'] ); ?>">

        <fieldset>
          <legend>Your Details</legend>
          <p>
            <label for="full_name">Full Name:</label><br>
            <input type="text" id="full_name" name="full_name" size="40"
                   value="<?php echo htmlspecialchars( $old_data['full_name'] ?? '' ); ?>" required>
            <?php if ( isset( $errors['full_name'] ) ) { ?>
            <span class="error_form_msg"><?php echo $errors['full_name']; ?></span>
            <?php } ?>
          </p>
          <p>
            <label for="email">Email Address:</label><br>
            <input type="email" id="email" name="email" size="40"
                   value="<?php echo htmlspecialchars( $old_data['email'] ?? '' ); ?>" required>
            <?php if ( isset( $errors['email'] ) ) { ?>
            <span class="error_form_msg"><?php echo $errors['email']; ?></span>
            <?php } ?>
          </p>
          <p>
            <label for="phone">Phone Number (Optional, e.g. 0300-1234567):</label><br>
            <input type="tel" id="phone" name="phone" size="40"
                   value="<?php echo htmlspecialchars( $old_data['phone'] ?? '' ); ?>">
          </p>
        </fieldset>

        <fieldset>
          <legend>Your Message</legend>
          <p>
            <label for="subject">Subject:</label><br>
            <input type="text" id="subject" name="subject" size="50"
                   value="<?php echo htmlspecialchars( $old_data['subject'] ?? '' ); ?>" required>
            <?php if ( isset( $errors['subject'] ) ) { ?>
            <span class="error_form_msg"><?php echo $errors['subject']; ?></span>
            <?php } ?>
          </p>
          <p>
            <label for="query_type">Type of Query:</label><br>
            <select id="query_type" name="query_type">
              <option value="">-- Select Query Type --</option>
              <option value="General Inquiry"
                <?php if ( ( $old_data['query_type'] ?? '' ) == 'General Inquiry' ) echo 'selected'; ?>>
                General Inquiry
              </option>
              <option value="Donation Question"
                <?php if ( ( $old_data['query_type'] ?? '' ) == 'Donation Question' ) echo 'selected'; ?>>
                Donation Question
              </option>
              <option value="Volunteer"
                <?php if ( ( $old_data['query_type'] ?? '' ) == 'Volunteer' ) echo 'selected'; ?>>
                Volunteer
              </option>
              <option value="Campaign Info"
                <?php if ( ( $old_data['query_type'] ?? '' ) == 'Campaign Info' ) echo 'selected'; ?>>
                Campaign Info
              </option>
              <option value="Other"
                <?php if ( ( $old_data['query_type'] ?? '' ) == 'Other' ) echo 'selected'; ?>>
                Other
              </option>
            </select>
          </p>
          <p>
            <label for="message">Message:</label><br>
            <textarea id="message" name="message" rows="5" cols="50"><?php echo htmlspecialchars( $old_data['message'] ?? '' ); ?></textarea>
            <?php if ( isset( $errors['message'] ) ) { ?>
            <span class="error_form_msg"><?php echo $errors['message']; ?></span>
            <?php } ?>
          </p>
        </fieldset>

        <p>
          <input type="submit" value="Send Message">
          <input type="reset" value="Clear Form">
        </p>
      </form>
    </div>

    <hr>

    <div class="section">
      <h2>Our Contact Information</h2>
      <ul>
        <li><strong>Email:</strong> info@hopehands.org (Sample)</li>
        <li><strong>Phone:</strong> 0300-1234567 (Sample)</li>
        <li><strong>Address:</strong> HopeHands Office, Lahore, Pakistan (Sample)</li>
      </ul>
      <p>
        <a href="index.php">Back to Home</a>
      </p>
    </div>

  </div>

  <hr>
<?php require 'includes/footer.php'; ?>
</body>
</html>
