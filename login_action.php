<?php
session_start();
ob_start();
ob_clean();

$admin_id    = null;
$username    = null;
$password    = null;
$last_login  = null;
$added_on    = null;
$updated_on  = null;

$salt = "e8aa180fd2227b12e9aa91f71dc25b93deb26a2b51ebf1c1100d182ad7b0b9afd27284927b7eb662f48c7265382675bbc93dd3e71679a0ac87a1a498840cd4a1f12d7a9c6e1ae6135c138d670dc211a7d4ead5137bf82d865cc06dc2684364db6294089083d725517394d2987dc7ad65b6d7dbde781a178ba2e2514b6e194ace3022cf2e1aff286f8922923a613487ab9347f347384290ea7604c0c1ecddc9497096484aab48d2d61599446b85898f65a44c163b1667ba526756d01be8a738cb28f35702722f3bp7bd75d4b761daa9679d90d8cf4f0bc840b2fa9c019440a17233bec93616b5cc42848a5f35f3a160c9dbc16da88562d65c61789036a7b14b6e";

if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {

    if ( isset( $_POST["username"] ) && isset( $_POST["password"] ) ) {
        $username         = $_POST['username'];
        $password         = $_POST['password'];
        $encrypt_password = hash_pbkdf2( 'whirlpool', $password, $salt, 1000, false );

        require( "includes/config.php" );
        $conn = new mysqli( $DBServer, $DBUser, $DBPass, $DBName );
        if ( $conn->connect_error ) {
            trigger_error( 'Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
        }

        $sql  = "SELECT admin_id, username, added_on, last_login FROM admin WHERE username = ? AND password = ?";
        $stmt = $conn->prepare( $sql );
        if ( $stmt === false ) {
            trigger_error( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR );
        }
        $stmt->bind_param( 'ss', $username, $encrypt_password );
        $stmt->execute();
        $stmt->store_result();

        if ( $stmt->num_rows > 0 ) {
            $stmt->bind_result( $admin_id, $username, $added_on, $last_login );
            while ( $stmt->fetch() ) {
            }

            $updated_on = date( 'Y-m-d H:i:s', time() );
            $sql3       = "UPDATE admin SET last_login = ? WHERE admin_id = ?";
            $stmt3      = $conn->prepare( $sql3 );
            if ( $stmt3 === false ) {
                trigger_error( 'Wrong SQL: ' . $sql3 . ' Error: ' . $conn->error, E_USER_ERROR );
            }
            $stmt3->bind_param( 'si', $updated_on, $admin_id );
            $stmt3->execute();

            $_SESSION["admin_id"]   = $admin_id;
            $_SESSION["username"]   = $username;
            $_SESSION["added_on"]   = $added_on;
            $_SESSION["last_login"] = $last_login;
            $_SESSION['logged']     = "T";

            $_SESSION['status_msg']  = "<br>Welcome back, <u>" . $username . "!</u> You have successfully logged in. Last logged at : <u>" . $last_login . "</u><br><br>";
            $_SESSION['status_type'] = "success";

            header( "Location: view_campaigns.php" );
            exit();

        } else {
            header( "Location: login.php?status=error" );
            exit();
        }
    }

} else {
    header( "Location: login.php?status=resubmitted" );
    exit();
}
