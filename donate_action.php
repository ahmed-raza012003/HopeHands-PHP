<?php
session_start();
ob_start();
ob_clean();

if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {

    $posted_token  = $_POST['form_token'] ?? '';
    $session_token = $_SESSION['form_token'] ?? '';
    if ( empty( $posted_token ) || empty( $session_token ) || ! hash_equals( $session_token, $posted_token ) ) {
        $_SESSION['status_msg']  = "<br>Invalid or expired form request! Please try again.<br><br>";
        $_SESSION['status_type'] = "error";
        header( "Location: donate.php" );
        exit();
    }
    unset( $_SESSION['form_token'] );

    $donor_name        = trim( $_POST['donor_name'] ?? '' );
    $donor_email       = trim( $_POST['donor_email'] ?? '' );
    $donor_phone       = trim( $_POST['donor_phone'] ?? '' );
    $donation_category = trim( $_POST['donation_category'] ?? '' );
    $campaign_id       = trim( $_POST['campaign_id'] ?? '' );
    $donation_amount   = trim( $_POST['donation_amount'] ?? '' );
    $custom_amount     = trim( $_POST['custom_amount'] ?? '' );
    $donor_message     = trim( $_POST['donor_message'] ?? '' );
    $is_anonymous      = isset( $_POST['is_anonymous'] ) ? 1 : 0;

    $errors = [];

    if ( empty( $donor_name ) ) {
        $errors['donor_name'] = "Full name is required.";
    } elseif ( ! preg_match( "/^[a-zA-Z\s]+$/", $donor_name ) ) {
        $errors['donor_name'] = "Name should contain alphabets only.";
    } elseif ( strlen( $donor_name ) < 3 ) {
        $errors['donor_name'] = "Name must be at least 3 characters.";
    }

    if ( empty( $donor_email ) ) {
        $errors['donor_email'] = "Email address is required.";
    } elseif ( ! filter_var( $donor_email, FILTER_VALIDATE_EMAIL ) ) {
        $errors['donor_email'] = "Please enter a valid email address (e.g. abc@gmail.com).";
    }

    $allowed_categories = [ 'Medical Assistance', 'Food for Families', 'General Fund' ];
    if ( empty( $donation_category ) ) {
        $errors['donation_category'] = "Please select a donation category.";
    } elseif ( ! in_array( $donation_category, $allowed_categories ) ) {
        $errors['donation_category'] = "Please select a valid donation category.";
    }

    $final_amount = 0;
    if ( empty( $donation_amount ) ) {
        $errors['donation_amount'] = "Please select or enter a donation amount.";
    } elseif ( $donation_amount == 'custom' ) {
        if ( empty( $custom_amount ) || ! is_numeric( $custom_amount ) || $custom_amount < 1 ) {
            $errors['donation_amount'] = "Please enter a valid custom amount (minimum PKR 1).";
        } else {
            $final_amount = (float) $custom_amount;
        }
    } else {
        $allowed_amounts = [ 500, 1000, 2500, 5000, 10000 ];
        if ( ! in_array( (int) $donation_amount, $allowed_amounts ) ) {
            $errors['donation_amount'] = "Please select a valid donation amount.";
        } else {
            $final_amount = (float) $donation_amount;
        }
    }

    if ( ! empty( $errors ) ) {
        $_SESSION['old_data']    = $_POST;
        $_SESSION['errors']      = $errors;
        $_SESSION['status_msg']  = "<br>Your donation was not submitted. Please fix the errors below.<br><br>";
        $_SESSION['status_type'] = "error";
        header( "Location: donate.php" );
        exit();
    }

    $campaign_id_val = ( $campaign_id != "" && is_numeric( $campaign_id ) ) ? (int) $campaign_id : null;

    require( "includes/config.php" );
    $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
    if ( $conn->connect_error ) {
        trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
    }

    $sql  = "INSERT INTO donation (donor_name, donor_email, donor_phone, campaign_id, donation_category, amount, message, is_anonymous) VALUES (?,?,?,?,?,?,?,?)";
    $stmt = $conn->prepare( $sql );
    if ( $stmt === false ) {
        trigger_error( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR );
    }
    $stmt->bind_param( 'sssisdsi', $donor_name, $donor_email, $donor_phone, $campaign_id_val, $donation_category, $final_amount, $donor_message, $is_anonymous );
    $stmt->execute();
    $insert_id = $stmt->insert_id;

    if ( $insert_id != "" && $campaign_id_val != null ) {
        $sql2  = "UPDATE campaign SET raised_amount = raised_amount + ? WHERE campaign_id = ?";
        $stmt2 = $conn->prepare( $sql2 );
        if ( $stmt2 === false ) {
            trigger_error( 'Wrong SQL: ' . $sql2 . ' Error: ' . $conn->error, E_USER_ERROR );
        }
        $stmt2->bind_param( 'di', $final_amount, $campaign_id_val );
        $stmt2->execute();
    }
    $conn->close();

    if ( $insert_id != "" ) {
        $_SESSION['status_msg']  = "<br>Thank you, " . $donor_name . "! Your donation of PKR " . number_format( $final_amount ) . " has been recorded successfully. Donation ID: " . $insert_id . "<br><br>";
        $_SESSION['status_type'] = "success";
        header( "Location: donate.php" );
        exit();
    } else {
        $_SESSION['status_msg']  = "<br>Your donation could not be recorded due to an error. Please try again.<br><br>";
        $_SESSION['status_type'] = "error";
        header( "Location: donate.php" );
        exit();
    }

} else {
    $_SESSION['status_msg']  = "<br>You have resubmitted the page. Please enter new data.<br><br>";
    $_SESSION['status_type'] = "error";
    header( "Location: donate.php" );
    exit();
}
