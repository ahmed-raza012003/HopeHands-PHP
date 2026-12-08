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

require 'includes/config.php';
$campaign_id   = null;
$camp_title    = null;
$campaign_list = [];

$conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
if ( $conn->connect_error ) {
    trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
}
$sql  = "SELECT campaign_id, title FROM campaign WHERE status = 'Active'";
$stmt = $conn->prepare( $sql );
if ( $stmt === false ) {
    trigger_error( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR );
}
$stmt->execute();
$stmt->store_result();
$stmt->bind_result( $campaign_id, $camp_title );
while ( $stmt->fetch() ) {
    $campaign_list[] = ['id' => $campaign_id, 'title' => $camp_title];
}
$conn->close();

$selected_campaign_id = $_GET['campaign_id'] ?? ( $old_data['campaign_id'] ?? '' );
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>HopeHands - Donate Now</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'includes/header.php'; ?>

  <div id="main">

    <div class="section">
      <h2>Donate Now</h2>
      <p>
        Thank you for choosing to make a difference! Please fill in the form below to
        make your donation. Every rupee you give goes directly towards helping poor patients
        and needy families.
      </p>
      <p>
        <strong>Please Note:</strong>
        <em>This is a demonstration form created for a BS Computer Science semester assignment.
        It does not process real payments and no actual money will be collected.</em>
      </p>
    </div>

    <hr>

    <div class="section">
      <h2>Donation Form</h2>

      <form action="donate_action.php" method="post">
        <input type="hidden" name="form_token"
               value="<?php echo htmlspecialchars( $_SESSION['form_token'] ); ?>">

        <fieldset>
          <legend>Your Details</legend>
          <p>
            <label for="donor_name">Full Name:</label><br>
            <input type="text" id="donor_name" name="donor_name" size="40"
                   value="<?php echo htmlspecialchars( $old_data['donor_name'] ?? '' ); ?>" required>
            <?php if ( isset( $errors['donor_name'] ) ) { ?>
            <span class="error_form_msg"><?php echo $errors['donor_name']; ?></span>
            <?php } ?>
          </p>
          <p>
            <label for="donor_email">Email Address:</label><br>
            <input type="email" id="donor_email" name="donor_email" size="40"
                   value="<?php echo htmlspecialchars( $old_data['donor_email'] ?? '' ); ?>" required>
            <?php if ( isset( $errors['donor_email'] ) ) { ?>
            <span class="error_form_msg"><?php echo $errors['donor_email']; ?></span>
            <?php } ?>
          </p>
          <p>
            <label for="donor_phone">Phone Number (Optional, e.g. 0300-1234567):</label><br>
            <input type="tel" id="donor_phone" name="donor_phone" size="40"
                   value="<?php echo htmlspecialchars( $old_data['donor_phone'] ?? '' ); ?>">
          </p>
        </fieldset>

        <fieldset>
          <legend>Donation Category</legend>
          <p>
            <input type="radio" id="cat-medical" name="donation_category" value="Medical Assistance"
                   <?php if ( ( $old_data['donation_category'] ?? 'Medical Assistance' ) == 'Medical Assistance' ) echo 'checked'; ?>>
            <label for="cat-medical">Medical Assistance for Poor Patients</label><br>
            <input type="radio" id="cat-food" name="donation_category" value="Food for Families"
                   <?php if ( ( $old_data['donation_category'] ?? '' ) == 'Food for Families' ) echo 'checked'; ?>>
            <label for="cat-food">Food Packages for Needy Families</label><br>
            <input type="radio" id="cat-general" name="donation_category" value="General Fund"
                   <?php if ( ( $old_data['donation_category'] ?? '' ) == 'General Fund' ) echo 'checked'; ?>>
            <label for="cat-general">General Fund (wherever needed most)</label>
            <?php if ( isset( $errors['donation_category'] ) ) { ?>
            <br><span class="error_form_msg"><?php echo $errors['donation_category']; ?></span>
            <?php } ?>
          </p>
          <p>
            <label for="campaign_id">Select a Specific Campaign (Optional):</label><br>
            <select id="campaign_id" name="campaign_id">
              <option value="">-- No specific campaign (general donation) --</option>
              <?php
              foreach ( $campaign_list as $camp ) {
                  ?>
                  <option value="<?php echo $camp['id']; ?>"
                      <?php if ( $selected_campaign_id == $camp['id'] ) echo 'selected'; ?>>
                      <?php echo htmlspecialchars( $camp['title'] ); ?>
                  </option>
                  <?php
              }
              ?>
            </select>
          </p>
        </fieldset>

        <fieldset>
          <legend>Donation Amount (PKR)</legend>
          <p>
            <input type="radio" id="amt-500" name="donation_amount" value="500"
                   <?php if ( ( $old_data['donation_amount'] ?? '' ) == '500' ) echo 'checked'; ?>>
            <label for="amt-500">PKR 500</label><br>
            <input type="radio" id="amt-1000" name="donation_amount" value="1000"
                   <?php if ( ( $old_data['donation_amount'] ?? '' ) == '1000' ) echo 'checked'; ?>>
            <label for="amt-1000">PKR 1,000</label><br>
            <input type="radio" id="amt-2500" name="donation_amount" value="2500"
                   <?php if ( ( $old_data['donation_amount'] ?? '' ) == '2500' ) echo 'checked'; ?>>
            <label for="amt-2500">PKR 2,500</label><br>
            <input type="radio" id="amt-5000" name="donation_amount" value="5000"
                   <?php if ( ( $old_data['donation_amount'] ?? '' ) == '5000' ) echo 'checked'; ?>>
            <label for="amt-5000">PKR 5,000</label><br>
            <input type="radio" id="amt-10000" name="donation_amount" value="10000"
                   <?php if ( ( $old_data['donation_amount'] ?? '' ) == '10000' ) echo 'checked'; ?>>
            <label for="amt-10000">PKR 10,000</label><br>
            <input type="radio" id="amt-custom" name="donation_amount" value="custom"
                   <?php if ( ( $old_data['donation_amount'] ?? '' ) == 'custom' ) echo 'checked'; ?>>
            <label for="amt-custom">Other Amount (PKR):</label>
            <input type="number" id="custom-amount" name="custom_amount" min="1" step="1" size="15"
                   value="<?php echo htmlspecialchars( $old_data['custom_amount'] ?? '' ); ?>">
            <?php if ( isset( $errors['donation_amount'] ) ) { ?>
            <br><span class="error_form_msg"><?php echo $errors['donation_amount']; ?></span>
            <?php } ?>
          </p>
        </fieldset>

        <fieldset>
          <legend>Message</legend>
          <p>
            <label for="donor_message">Message or Special Instructions (Optional):</label><br>
            <textarea id="donor_message" name="donor_message" rows="4" cols="50" maxlength="500"><?php echo htmlspecialchars( $old_data['donor_message'] ?? '' ); ?></textarea>
          </p>
          <p>
            <input type="checkbox" id="anonymous" name="is_anonymous" value="1"
                   <?php if ( ( $old_data['is_anonymous'] ?? '' ) == '1' ) echo 'checked'; ?>>
            <label for="anonymous">I wish to donate anonymously (do not display my name)</label>
          </p>
        </fieldset>

        <p>
          <input type="submit" value="Submit Donation">
          <input type="reset" value="Clear Form">
        </p>
      </form>
    </div>

    <hr>

    <div class="section">
      <h2>Why Your Donation Matters</h2>
      <ul>
        <li>PKR 500 provides medicines for one patient for a week.</li>
        <li>PKR 1,000 covers a doctor consultation for a poor patient.</li>
        <li>PKR 2,500 provides a full monthly food ration for one family.</li>
        <li>PKR 5,000 covers lab tests and a month's medicines for a patient.</li>
        <li>PKR 10,000 helps fund a small surgery or hospital admission cost.</li>
      </ul>
      <p>View all our active campaigns on the <a href="campaigns.php">Our Campaigns</a> page.</p>
    </div>

    <hr>

    <div class="section">
      <p>
        <a href="index.php">Back to Home</a> &nbsp;&nbsp;
        <a href="campaigns.php">View All Campaigns</a>
      </p>
    </div>

  </div>

  <hr>
<?php require 'includes/footer.php'; ?>
</body>
</html>
