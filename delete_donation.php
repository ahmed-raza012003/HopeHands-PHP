<?php
session_start();
ob_start();
ob_clean();
if ( isset( $_SESSION["logged"] ) ) {
    if ( $_SESSION["logged"] == "T" ) {

        if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {
            $donation_id = trim( $_POST['donation_id'] ?? '' );

            if ( empty( $donation_id ) || ! is_numeric( $donation_id ) ) {
                $_SESSION['status_msg']  = "<br>Invalid Donation ID. Please try again.<br><br>";
                $_SESSION['status_type'] = "error";
                header( "Location: view_donations.php" );
                exit();
            }

            require( "includes/config.php" );
            $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
            if ( $conn->connect_error ) {
                trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
            }

            $sql  = "DELETE FROM donation WHERE donation_id = ?";
            $stmt = $conn->prepare( $sql );
            if ( $stmt === false ) {
                trigger_error( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR );
            }
            $stmt->bind_param( 'i', $donation_id );
            $stmt->execute();
            $conn->close();

            $_SESSION['status_msg']  = "<br>Donation having ID : " . $donation_id . " has been successfully deleted.<br><br>";
            $_SESSION['status_type'] = "success";
            header( "Location: view_donations.php" );
            exit();

        } else {
            header( "Location: view_donations.php" );
        }

    } else {
        header( "Location: login.php?status=unauthorized" );
    }
} else {
    header( "Location: login.php?status=unauthorized" );
}
