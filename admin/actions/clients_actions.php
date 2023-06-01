<?php
ob_start();

require_once('../../config.php');

// ***************Update User****************
if (isset($_POST['edit_client'])) {
    // Data from POST
    $client_id = mysqli_real_escape_string($conn, $_POST['client_id']);
    $first_name = mysqli_real_escape_string($conn, $_POST['firstname']);
    $middle_name = mysqli_real_escape_string($conn, $_POST['middlename']);
    $last_name = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone_number = mysqli_real_escape_string($conn, $_POST['phonenumber']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // Get user
    $user_stmt = "SELECT * FROM users WHERE id = '$client_id'";
    $user_qry = mysqli_query($conn, $user_stmt);
    $user_res = mysqli_fetch_assoc($user_qry);

    $stmt = "UPDATE users SET first_name = '$first_name', middle_name = '$middle_name', last_name = '$last_name', email = '$email', phone_number = '$phone_number', address = '$address', remember_token = NULL, remember_token_expiry = NULL WHERE id = '$data_id'";
    $qry = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

    // If updating failed
    if (!$qry) {
        $message = "User is not updated. Please check the details you entered.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-danger', time() + 15, '/');

        // Redirect 
        header("location: ../staff.php");
        exit();
    } else { // Updating user success
        $message = "Client information updated.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-success', time() + 15, '/');

        // Redirect 
        header("location: ../clients.php");
        exit();
    }
}

// ***************Reset User Password****************
if (isset($_POST['client_reset_password'])) {
    // Data from POST
    $client_id = mysqli_real_escape_string($conn, $_POST['client_id']);
    $first_name = mysqli_real_escape_string($conn, $_POST['firstname']);
    $last_name = mysqli_real_escape_string($conn, $_POST['lastname']);

    // Concat password
    $password = $first_name . $last_name;

    // Secure password
    $hash_password = password_hash($password, PASSWORD_DEFAULT); // Hash the password using the default algorithm

    $stmt = "UPDATE users SET password = '$hash_password', remember_token = NULL, remember_token_expiry = NULL WHERE id = '$client_id'";
    $qry = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

    // If reset failed
    if (!$qry) {
        $message = "Unable to reset password.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-danger', time() + 15, '/');

        // Redirect 
        header("location: ../clients.php");
        exit();
    } else { // User reset
        $message = "Password for " . $client_id . " has been reset.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-success', time() + 15, '/');

        // Redirect 
        header("location: ../clients.php");
        exit();
    }
}

// ***************Remove User****************
if (isset($_POST['remove_client'])) {
    // Data from POST
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);

    $stmt = "DELETE FROM users WHERE id = '$user_id'";
    $qry = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

    // If adding failed
    if (!$qry) {
        $message = "User is not removed.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-danger', time() + 15, '/');

        // Redirect 
        header("location: ../staff.php");
        exit();
    } else { // Adding user success
        $message = "User has been removed.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-success', time() + 15, '/');

        // Redirect 
        header("location: ../clients.php");
        exit();
    }
}
