<?php
ob_start();

require_once('../../config.php');

// ***************Update User****************
if (isset($_POST['update_profile'])) {
    // Data from POST
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);
    $firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
    $middleName = mysqli_real_escape_string($conn, $_POST['middleName']);
    $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
    $userEmail = mysqli_real_escape_string($conn, $_POST['userEmail']);
    $userPhone = mysqli_real_escape_string($conn, $_POST['userPhone']);
    $userAddress = mysqli_real_escape_string($conn, $_POST['userAddress']);
    $userPassword = mysqli_real_escape_string($conn, $_POST['userPassword']);
    $confirmPassword = mysqli_real_escape_string($conn, $_POST['confirmPassword']);

    // Check if email or phone number exists on different account
    $user_stmt = "SELECT * FROM users WHERE (email = '$userEmail' OR phone_number = '$userPhone') AND id != '$data_id'";
    $user_qry = mysqli_query($conn, $user_stmt);

    if (mysqli_num_rows($user_qry) > 0) {

        // Check if Email exists
        $message = "The E-mail or Phone Number you entered already belongs to another account.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-danger', time() + 15, '/');
        header("Location: ../profile.php?user_id=$data_id");
        exit();
    } else {

        // If no error
        $updateQuery = "UPDATE users SET first_name = '$firstName', middle_name = '$middleName', last_name = '$lastName', phone_number = '$userPhone', email = '$userEmail', address = '$userAddress'";

        if (!empty($userPassword) && !empty($confirmPassword)) {
            if ($userPassword === $confirmPassword) {
                $hash_password = password_hash($userPassword, PASSWORD_DEFAULT);
                $updateQuery .= ", password = '$hash_password'";
            } else {
                $message = "Password did not matched. Please enter your new password.";
                setcookie('data_err_message', $message, time() + 15, '/');
                setcookie('data_message_class', 'alert-warning', time() + 15, '/');
                header("Location: ../profile.php?user_id=$data_id");
                exit();
            }
        }

        $updateQuery .= " WHERE id = '$data_id'";

        $result = mysqli_query($conn, $updateQuery) or die(mysqli_error($conn));

        if ($result) {
            $message = "Account information has been update.";
            setcookie('data_err_message', $message, time() + 15, '/');
            setcookie('data_message_class', 'alert-success', time() + 15, '/');
            header("Location: ../profile.php?user_id=$data_id");
            exit();
        } else {
            $message = "There is problem updating your profile information.";
            setcookie('data_err_message', $message, time() + 15, '/');
            setcookie('data_message_class', 'alert-danger', time() + 15, '/');
            header("Location: ../profile.php?user_id=$data_id");
            exit();
        }
    }
}

ob_end_flush();
