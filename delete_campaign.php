<?php
session_start();
ob_start();
ob_clean();
if ( isset( $_SESSION["logged"] ) ) {
    if ( $_SESSION["logged"] == "T" ) {

        if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {
            $campaign_id = trim( $_POST['campaign_id'] ?? '' );

            if ( empty( $campaign_id ) || ! is_numeric( $campaign_id ) ) {
                $_SESSION['status_msg']  = "<br>Invalid Campaign ID. Please try again.<br><br>";
                $_SESSION['status_type'] = "error";
                header( "Location: view_campaigns.php" );
                exit();
            }

            require( "includes/config.php" );
            $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
            if ( $conn->connect_error ) {
                trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
            }

            $sql  = "DELETE FROM campaign WHERE campaign_id = ?";
            $stmt = $conn->prepare( $sql );
            if ( $stmt === false ) {
                trigger_error( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR );
            }
            $stmt->bind_param( 'i', $campaign_id );
            $stmt->execute();
            $conn->close();

            $_SESSION['status_msg']  = "<br>Campaign having ID : " . $campaign_id . " has been successfully deleted.<br><br>";
            $_SESSION['status_type'] = "success";
            header( "Location: view_campaigns.php" );
            exit();

        } else {
            header( "Location: view_campaigns.php" );
        }

    } else {
        header( "Location: login.php?status=unauthorized" );
    }
} else {
    header( "Location: login.php?status=unauthorized" );
}
