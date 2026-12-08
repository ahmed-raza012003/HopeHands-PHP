<?php
session_start();
ob_start();
ob_clean();
if ( isset( $_SESSION["logged"] ) ) {
    if ( $_SESSION["logged"] == "T" ) {

        if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {

            $posted_token  = $_POST['form_token'] ?? '';
            $session_token = $_SESSION['form_token'] ?? '';
            if ( empty( $posted_token ) || empty( $session_token ) || ! hash_equals( $session_token, $posted_token ) ) {
                $_SESSION['status_msg']  = "<br>Invalid or expired form request! Please try again.<br><br>";
                $_SESSION['status_type'] = "error";
                header( "Location: add_event.php" );
                exit();
            }
            unset( $_SESSION['form_token'] );

            $title       = trim( $_POST['title'] ?? '' );
            $description = trim( $_POST['description'] ?? '' );
            $event_date  = trim( $_POST['event_date'] ?? '' );
            $location    = trim( $_POST['location'] ?? '' );
            $status      = trim( $_POST['status'] ?? '' );

            $errors = [];

            if ( empty( $title ) ) {
                $errors['title'] = "Event title is required.";
            } elseif ( strlen( $title ) < 3 ) {
                $errors['title'] = "Title must be at least 3 characters.";
            }

            if ( empty( $description ) ) {
                $errors['description'] = "Description is required.";
            } elseif ( strlen( $description ) < 10 ) {
                $errors['description'] = "Description must be at least 10 characters.";
            }

            if ( empty( $event_date ) ) {
                $errors['event_date'] = "Event date is required.";
            }

            if ( empty( $location ) ) {
                $errors['location'] = "Location is required.";
            } elseif ( strlen( $location ) < 3 ) {
                $errors['location'] = "Location must be at least 3 characters.";
            }

            $allowed_statuses = [ 'Upcoming', 'Completed', 'Cancelled' ];
            if ( empty( $status ) || ! in_array( $status, $allowed_statuses ) ) {
                $status = 'Upcoming';
            }

            if ( ! empty( $errors ) ) {
                $_SESSION['old_data']    = $_POST;
                $_SESSION['errors']      = $errors;
                $_SESSION['status_msg']  = "<br>Event was not added. Please fix the errors below.<br><br>";
                $_SESSION['status_type'] = "error";
                header( "Location: add_event.php" );
                exit();
            }

            require( "includes/config.php" );
            $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
            if ( $conn->connect_error ) {
                trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
            }

            $sql  = "INSERT INTO event (title, description, event_date, location, status) VALUES (?,?,?,?,?)";
            $stmt = $conn->prepare( $sql );
            if ( $stmt === false ) {
                trigger_error( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR );
            }
            $stmt->bind_param( 'sssss', $title, $description, $event_date, $location, $status );
            $stmt->execute();
            $insert_id = $stmt->insert_id;
            $conn->close();

            if ( $insert_id != "" ) {
                $_SESSION['status_msg']  = "<br>Event has been successfully added with ID : " . $insert_id . ".<br><br>";
                $_SESSION['status_type'] = "success";
                header( "Location: add_event.php" );
                exit();
            } else {
                $_SESSION['status_msg']  = "<br>Event could not be added due to an error. Please try again.<br><br>";
                $_SESSION['status_type'] = "error";
                header( "Location: add_event.php" );
                exit();
            }

        } else {
            $_SESSION['status_msg']  = "<br>You have resubmitted the page. Please enter new data.<br><br>";
            $_SESSION['status_type'] = "error";
            header( "Location: add_event.php" );
            exit();
        }

    } else {
        header( "Location: login.php?status=unauthorized" );
    }
} else {
    header( "Location: login.php?status=unauthorized" );
}
