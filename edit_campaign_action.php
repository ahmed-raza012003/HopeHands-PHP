<?php
session_start();
ob_start();
ob_clean();
if ( isset( $_SESSION["logged"] ) ) {
    if ( $_SESSION["logged"] == "T" ) {

        if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {

            $campaign_id = trim( $_POST['campaign_id'] ?? '' );
            $title       = trim( $_POST['title'] ?? '' );
            $category    = trim( $_POST['category'] ?? '' );
            $description = trim( $_POST['description'] ?? '' );
            $goal_amount = trim( $_POST['goal_amount'] ?? '' );
            $status      = trim( $_POST['status'] ?? '' );

            $errors = [];

            if ( empty( $title ) ) {
                $errors['title'] = "Campaign title is required.";
            } elseif ( strlen( $title ) < 3 ) {
                $errors['title'] = "Title must be at least 3 characters.";
            }

            $allowed_categories = [ 'Medical Assistance', 'Food for Families' ];
            if ( empty( $category ) || ! in_array( $category, $allowed_categories ) ) {
                $errors['category'] = "Please select a valid category.";
            }

            if ( empty( $description ) || strlen( $description ) < 10 ) {
                $errors['description'] = "Description must be at least 10 characters.";
            }

            if ( empty( $goal_amount ) || ! is_numeric( $goal_amount ) || $goal_amount < 1 ) {
                $errors['goal_amount'] = "Goal amount must be a valid positive number.";
            }

            $allowed_statuses = [ 'Active', 'Paused', 'Completed' ];
            if ( empty( $status ) || ! in_array( $status, $allowed_statuses ) ) {
                $status = 'Active';
            }

            if ( ! empty( $errors ) ) {
                $_SESSION['status_msg']  = "<br>Campaign was not updated. Please fix the errors.<br><br>";
                $_SESSION['status_type'] = "error";
                header( "Location: view_campaigns.php" );
                exit();
            }

            require( "includes/config.php" );
            $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
            if ( $conn->connect_error ) {
                trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
            }

            $sql  = "UPDATE campaign SET title = ?, category = ?, description = ?, goal_amount = ?, status = ? WHERE campaign_id = ?";
            $stmt = $conn->prepare( $sql );
            if ( $stmt === false ) {
                trigger_error( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR );
            }
            $stmt->bind_param( 'sssdsi', $title, $category, $description, $goal_amount, $status, $campaign_id );
            $stmt->execute();
            $conn->close();

            $_SESSION['status_msg']  = "<br>Campaign has been successfully updated having ID : " . $campaign_id . ".<br><br>";
            $_SESSION['status_type'] = "success";
            header( "Location: view_campaigns.php" );
            exit();

        } else {
            $_SESSION['status_msg']  = "<br>You have resubmitted the page. Please enter new data.<br><br>";
            $_SESSION['status_type'] = "error";
            header( "Location: view_campaigns.php" );
            exit();
        }

    } else {
        header( "Location: login.php?status=unauthorized" );
    }
} else {
    header( "Location: login.php?status=unauthorized" );
}
