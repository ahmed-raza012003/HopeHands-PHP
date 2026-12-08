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
          <title>HopeHands - Add Campaign</title>
          <link rel="stylesheet" href="style.css">
        </head>
        <body>
        <?php require 'includes/header.php'; ?>

          <div id="main">

            <div class="section">
              <h2>Add New Campaign</h2>

              <form action="add_campaign_action.php" method="post">
                <input type="hidden" name="form_token"
                       value="<?php echo htmlspecialchars( $_SESSION['form_token'] ); ?>">

                <fieldset>
                  <legend>Campaign Details</legend>
                  <p>
                    <label for="title">Campaign Title:</label><br>
                    <input type="text" id="title" name="title" size="50"
                           value="<?php echo htmlspecialchars( $old_data['title'] ?? '' ); ?>" required>
                    <?php if ( isset( $errors['title'] ) ) { ?>
                    <span class="error_form_msg"><?php echo $errors['title']; ?></span>
                    <?php } ?>
                  </p>
                  <p>
                    <label for="category">Category:</label><br>
                    <select id="category" name="category">
                      <option value="">-- Select Category --</option>
                      <option value="Medical Assistance"
                          <?php if ( ( $old_data['category'] ?? '' ) == 'Medical Assistance' ) echo 'selected'; ?>>
                          Medical Assistance
                      </option>
                      <option value="Food for Families"
                          <?php if ( ( $old_data['category'] ?? '' ) == 'Food for Families' ) echo 'selected'; ?>>
                          Food for Families
                      </option>
                    </select>
                    <?php if ( isset( $errors['category'] ) ) { ?>
                    <span class="error_form_msg"><?php echo $errors['category']; ?></span>
                    <?php } ?>
                  </p>
                  <p>
                    <label for="description">Description:</label><br>
                    <textarea id="description" name="description" rows="5" cols="50"><?php echo htmlspecialchars( $old_data['description'] ?? '' ); ?></textarea>
                    <?php if ( isset( $errors['description'] ) ) { ?>
                    <span class="error_form_msg"><?php echo $errors['description']; ?></span>
                    <?php } ?>
                  </p>
                  <p>
                    <label for="goal_amount">Fundraising Goal (PKR):</label><br>
                    <input type="number" id="goal_amount" name="goal_amount" min="1"
                           value="<?php echo htmlspecialchars( $old_data['goal_amount'] ?? '' ); ?>" required>
                    <?php if ( isset( $errors['goal_amount'] ) ) { ?>
                    <span class="error_form_msg"><?php echo $errors['goal_amount']; ?></span>
                    <?php } ?>
                  </p>
                  <p>
                    <label for="status">Status:</label><br>
                    <select id="status" name="status">
                      <option value="Active"
                          <?php if ( ( $old_data['status'] ?? 'Active' ) == 'Active' ) echo 'selected'; ?>>Active</option>
                      <option value="Paused"
                          <?php if ( ( $old_data['status'] ?? '' ) == 'Paused' ) echo 'selected'; ?>>Paused</option>
                      <option value="Completed"
                          <?php if ( ( $old_data['status'] ?? '' ) == 'Completed' ) echo 'selected'; ?>>Completed</option>
                    </select>
                  </p>
                  <p>
                    <input type="submit" value="Add Campaign">
                    <input type="reset" value="Clear Form">
                  </p>
                </fieldset>
              </form>
            </div>

            <hr>
            <div class="section">
              <p><a href="view_campaigns.php">View All Campaigns</a></p>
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
