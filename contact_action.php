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
        header( "Location: contact.php" );
        exit();
    }
    unset( $_SESSION['form_token'] );

    $full_name  = trim( $_POST['full_name'] ?? '' );
    $email      = trim( $_POST['email'] ?? '' );
    $phone      = trim( $_POST['phone'] ?? '' );
    $subject    = trim( $_POST['subject'] ?? '' );
    $query_type = trim( $_POST['query_type'] ?? '' );
    $message    = trim( $_POST['message'] ?? '' );

    $errors = [];

    if ( empty( $full_name ) ) {
        $errors['full_name'] = "Full name is required.";
    } elseif ( ! preg_match( "/^[a-zA-Z\s]+$/", $full_name ) ) {
        $errors['full_name'] = "Name should contain alphabets only.";
    } elseif ( strlen( $full_name ) < 3 ) {
        $errors['full_name'] = "Name must be at least 3 characters.";
    }

    if ( empty( $email ) ) {
        $errors['email'] = "Email address is required.";
    } elseif ( ! filter_var( $email, FILTER_VALIDATE_EMAIL ) ) {
        $errors['email'] = "Please enter a valid email address (e.g. abc@gmail.com).";
    }

    if ( empty( $subject ) ) {
        $errors['subject'] = "Subject is required.";
    } elseif ( strlen( $subject ) < 3 ) {
        $errors['subject'] = "Subject must be at least 3 characters.";
    }

    if ( empty( $message ) ) {
        $errors['message'] = "Message is required.";
    } elseif ( strlen( $message ) < 10 ) {
        $errors['message'] = "Message must be at least 10 characters.";
    }

    if ( ! empty( $errors ) ) {
        $_SESSION['old_data']    = $_POST;
        $_SESSION['errors']      = $errors;
        $_SESSION['status_msg']  = "<br>Your message was not sent. Please fix the errors below.<br><br>";
        $_SESSION['status_type'] = "error";
        header( "Location: contact.php" );
        exit();
    }

    require( "includes/config.php" );
    $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
    if ( $conn->connect_error ) {
        trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
    }

    $sql  = "INSERT INTO contact_message (full_name, email, phone, subject, query_type, message) VALUES (?,?,?,?,?,?)";
    $stmt = $conn->prepare( $sql );
    if ( $stmt === false ) {
        trigger_error( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR );
    }
    $stmt->bind_param( 'ssssss', $full_name, $email, $phone, $subject, $query_type, $message );
    $stmt->execute();
    $insert_id = $stmt->insert_id;
    $conn->close();

    if ( $insert_id != "" ) {
        $_SESSION['status_msg']  = "<br>Thank you, " . $full_name . "! Your message has been sent successfully. We will get back to you soon.<br><br>";
        $_SESSION['status_type'] = "success";
        header( "Location: contact.php" );
        exit();
    } else {
        $_SESSION['status_msg']  = "<br>Your message could not be sent due to an error. Please try again.<br><br>";
        $_SESSION['status_type'] = "error";
        header( "Location: contact.php" );
        exit();
    }

} else {
    $_SESSION['status_msg']  = "<br>You have resubmitted the page. Please enter new data.<br><br>";
    $_SESSION['status_type'] = "error";
    header( "Location: contact.php" );
    exit();
}
