<?php
ob_start();

require_once('../../config.php');

// ***************Update User****************
if (isset($_POST['edit_client'])) {
    $client_id = mysqli_real_escape_string($conn, $_POST['client_id']);
    $first_name = mysqli_real_escape_string($conn, $_POST['firstname']);
    $middle_name = mysqli_real_escape_string($conn, $_POST['middlename']);
    $last_name = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone_number = mysqli_real_escape_string($conn, $_POST['phonenumber']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $stmt = $conn->prepare("UPDATE users SET first_name = ?, middle_name = ?, last_name = ?, email = ?, phone_number = ?, address = ?, remember_token = NULL, remember_token_expiry = NULL WHERE id = ?");
    $stmt->bind_param("ssssssi", $first_name, $middle_name, $last_name, $email, $phone_number, $address, $client_id);
    $qry = $stmt->execute();

    if (!$qry) {
        $message = "User is not updated. Please check the details you entered.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-danger', time() + 15, '/');
        header("Location: ../staff.php");
        exit();
    } else {
        $message = "Client information updated.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-success', time() + 15, '/');
        header("Location: ../clients.php");
        exit();
    }
}

// ***************Reset User Password****************
if (isset($_POST['client_reset_password'])) {
    $client_id = mysqli_real_escape_string($conn, $_POST['client_id']);
    $first_name = mysqli_real_escape_string($conn, $_POST['firstname']);
    $last_name = mysqli_real_escape_string($conn, $_POST['lastname']);

    $password = strtolower($first_name . '.' . $last_name);
    $hash_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET password = ?, remember_token = NULL, remember_token_expiry = NULL WHERE id = ?");
    $stmt->bind_param("si", $hash_password, $client_id);
    $qry = $stmt->execute();

    if (!$qry) {
        $message = "Unable to reset password.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-danger', time() + 15, '/');
        header("Location: ../clients.php");
        exit();
    } else {
        $message = "Password for " . $client_id . " has been reset.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-success', time() + 15, '/');
        header("Location: ../clients.php");
        exit();
    }
}

if (isset($_POST['remove_client'])) {
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);

    // Check if there is an active session for the user
    $query = "SELECT * FROM users WHERE id = $user_id AND remember_token IS NOT NULL";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $message = "Cannot remove user with an active session.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-danger', time() + 15, '/');
        header("Location: ../clients.php");
        exit();
    }

    // Perform deletion
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $qry = $stmt->execute();

    // If Deleting failed
    if (!$qry) {
        $message = "User is not removed.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-danger', time() + 15, '/');
        header("Location: ../clients.php");
        exit();
    } else { // Deleting user success
        $message = "User has been removed.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-success', time() + 15, '/');
        header("Location: ../clients.php");
        exit();
    }
}
