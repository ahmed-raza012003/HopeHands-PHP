<?php
session_start();
ob_start();
ob_clean();
if ( isset( $_SESSION["logged"] ) ) {
    if ( $_SESSION["logged"] == "T" ) {

        if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {

            $event_id    = trim( $_POST['event_id'] ?? '' );
            $title       = trim( $_POST['title'] ?? '' );
            $description = trim( $_POST['description'] ?? '' );
            $event_date  = trim( $_POST['event_date'] ?? '' );
            $location    = trim( $_POST['location'] ?? '' );
            $status      = trim( $_POST['status'] ?? '' );

            $errors = [];

            if ( empty( $title ) || strlen( $title ) < 3 ) {
                $errors['title'] = "Title must be at least 3 characters.";
            }

            if ( empty( $description ) || strlen( $description ) < 10 ) {
                $errors['description'] = "Description must be at least 10 characters.";
            }

            if ( empty( $event_date ) ) {
                $errors['event_date'] = "Event date is required.";
            }

            if ( empty( $location ) || strlen( $location ) < 3 ) {
                $errors['location'] = "Location must be at least 3 characters.";
            }

            $allowed_statuses = [ 'Upcoming', 'Completed', 'Cancelled' ];
            if ( empty( $status ) || ! in_array( $status, $allowed_statuses ) ) {
                $status = 'Upcoming';
            }

            if ( ! empty( $errors ) ) {
                $_SESSION['status_msg']  = "<br>Event was not updated. Please fix the errors.<br><br>";
                $_SESSION['status_type'] = "error";
                header( "Location: view_events.php" );
                exit();
            }

            require( "includes/config.php" );
            $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
            if ( $conn->connect_error ) {
                trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
            }

            $sql  = "UPDATE event SET title = ?, description = ?, event_date = ?, location = ?, status = ? WHERE event_id = ?";
            $stmt = $conn->prepare( $sql );
            if ( $stmt === false ) {
                trigger_error( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR );
            }
            $stmt->bind_param( 'sssssi', $title, $description, $event_date, $location, $status, $event_id );
            $stmt->execute();
            $conn->close();

            $_SESSION['status_msg']  = "<br>Event having ID : " . $event_id . " has been successfully updated.<br><br>";
            $_SESSION['status_type'] = "success";
            header( "Location: view_events.php" );
            exit();

        } else {
            $_SESSION['status_msg']  = "<br>You have resubmitted the page. Please enter new data.<br><br>";
            $_SESSION['status_type'] = "error";
            header( "Location: view_events.php" );
            exit();
        }

    } else {
        header( "Location: login.php?status=unauthorized" );
    }
} else {
    header( "Location: login.php?status=unauthorized" );
}
