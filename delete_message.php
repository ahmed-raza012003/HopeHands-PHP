<?php
session_start();
ob_start();
ob_clean();
if ( isset( $_SESSION["logged"] ) ) {
    if ( $_SESSION["logged"] == "T" ) {

        if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {
            $message_id = trim( $_POST['message_id'] ?? '' );

            if ( empty( $message_id ) || ! is_numeric( $message_id ) ) {
                $_SESSION['status_msg']  = "<br>Invalid Message ID. Please try again.<br><br>";
                $_SESSION['status_type'] = "error";
                header( "Location: view_messages.php" );
                exit();
            }

            require( "includes/config.php" );
            $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
            if ( $conn->connect_error ) {
                trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
            }

            $sql  = "DELETE FROM contact_message WHERE message_id = ?";
            $stmt = $conn->prepare( $sql );
            if ( $stmt === false ) {
                trigger_error( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR );
            }
            $stmt->bind_param( 'i', $message_id );
            $stmt->execute();
            $conn->close();

            $_SESSION['status_msg']  = "<br>Message having ID : " . $message_id . " has been successfully deleted.<br><br>";
            $_SESSION['status_type'] = "success";
            header( "Location: view_messages.php" );
            exit();

        } else {
            header( "Location: view_messages.php" );
        }

    } else {
        header( "Location: login.php?status=unauthorized" );
    }
} else {
    header( "Location: login.php?status=unauthorized" );
}
