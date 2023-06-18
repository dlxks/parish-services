<?php
ob_start();

require_once('../../config.php');

// ***************Add User****************
if (isset($_POST['add_staff'])) {

    // Data from POST
    $staff_id = mysqli_real_escape_string($conn, $_POST['staff_id']);
    $role = mysqli_real_escape_string($conn, $_POST['staff_role']);
    $name = mysqli_real_escape_string($conn, $_POST['staff_name']);
    $email = mysqli_real_escape_string($conn, $_POST['staff_email']);
    $phone_number = mysqli_real_escape_string($conn, $_POST['staff_phone']);
    $password = mysqli_real_escape_string($conn, $_POST['staff_password']);

    // Check if user exists
    $chk_stmt = mysqli_query($conn, "SELECT * FROM staffs WHERE staff_id = '$staff_id'");
    $chk_result = mysqli_fetch_assoc($chk_stmt);

    // Check if email exists
    $chk_email_stmt = mysqli_query($conn, "SELECT * FROM staffs WHERE email = '$email' OR staff_id = '$staff_id'");
    $chk_email_res = mysqli_fetch_assoc($chk_email_stmt);

    if (mysqli_num_rows($chk_stmt) > 0) {
        // Check if exisiting staff id
        $message = "Staff ID belongs to another user. Please create new Staff ID.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-danger', time() + 15, '/');

        // Redirect 
        header("location: ../staff.php");
        exit();
    } elseif (mysqli_num_rows($chk_email_stmt) > 0) {
        // Check if Employee ID or Email exists
        $message = "The E-mail or Employee ID you entered already belongs to another account.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-danger', time() + 15, '/');

        // Redirect 
        header("location: ../staff.php");
        exit();
    } else {
        // Secure password
        $hash_password = password_hash($password, PASSWORD_DEFAULT); // Hash the password using the default algorithm

        // Set default image
        $img_path = "uploads/profile/default-profile.png";

        // If no error
        $stmt = "INSERT INTO staffs (staff_id, name, email, phone_number, password, role, img_path) VALUES ('$staff_id', '$name', '$email', '$phone_number', '$hash_password', '$role', '$img_path')";
        $qry = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

        $message = "New staff has been added.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-success', time() + 15, '/');

        // Redirect 
        header("location: ../staff.php");
        exit();
    }
}

// ***************Update User****************
if (isset($_POST['edit_staff'])) {
    // Data from POST
    $data_id = mysqli_real_escape_string($conn, $_POST['staff_data_id']);
    $staff_id = mysqli_real_escape_string($conn, $_POST['edit_staff_id']);
    $role = mysqli_real_escape_string($conn, $_POST['edit_staff_role']);
    $name = mysqli_real_escape_string($conn, $_POST['edit_staff_name']);
    $email = mysqli_real_escape_string($conn, $_POST['edit_staff_email']);
    $phone_number = mysqli_real_escape_string($conn, $_POST['edit_staff_phone']);
    $password = mysqli_real_escape_string($conn, $_POST['edit_staff_password']);

    // Get user
    $user_stmt = "SELECT * FROM staffs WHERE id = '$data_id'";
    $user_qry = mysqli_query($conn, $user_stmt);
    $user_res = mysqli_fetch_assoc($user_qry);

    $stmt = "UPDATE staffs SET staff_id = '$staff_id', name = '$name', email = '$email', phone_number = '$phone_number', role = '$role', remember_token = NULL, remember_token_expiry = NULL WHERE id = '$data_id'";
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
        $message = "Staff information updated.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-success', time() + 15, '/');

        // Redirect 
        header("location: ../staff.php");
        exit();
    }
}

// ***************Reset User Password****************
if (isset($_POST['staff_reset_password'])) {
    // Data from POST
    $data_id = mysqli_real_escape_string($conn, $_POST['staff_data_id']);
    $staff_id = mysqli_real_escape_string($conn, $_POST['edit_staff_id']);
    $phone_number = mysqli_real_escape_string($conn, $_POST['edit_staff_phone']);
    $role = mysqli_real_escape_string($conn, $_POST['edit_staff_role']);

    // Concat password
    $password = $staff_id . $phone_number;

    // Secure password
    $hash_password = password_hash($password, PASSWORD_DEFAULT); // Hash the password using the default algorithm

    $stmt = "UPDATE staffs SET password = '$hash_password', remember_token = NULL, remember_token_expiry = NULL WHERE id = '$data_id'";
    $qry = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

    // If reset failed
    if (!$qry) {
        $message = "Unable to reset password.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-danger', time() + 15, '/');

        // Redirect 
        header("location: ../staff.php");
        exit();
    } else { // User reset
        $message = "Password for " . $data_id . " has been reset.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-success', time() + 15, '/');

        // Redirect 
        header("location: ../staff.php");
        exit();
    }
}

// ***************Remove User****************
if (isset($_POST['remove_staff'])) {
    // Data from POST
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);

    $stmt = "DELETE FROM staffs WHERE id = '$user_id'";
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
        header("location: ../staff.php");
        exit();
    }
}
