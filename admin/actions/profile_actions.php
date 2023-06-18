<?php
ob_start();

require_once('../../config.php');

// ***************Update User****************
if (isset($_POST['update_profile'])) {
    // Data from POST
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);
    $staff_id = mysqli_real_escape_string($conn, $_POST['edit_staff_id']);
    $name = mysqli_real_escape_string($conn, $_POST['edit_staff_name']);
    $email = mysqli_real_escape_string($conn, $_POST['edit_staff_email']);
    $phone_number = mysqli_real_escape_string($conn, $_POST['edit_staff_phone']);
    $password = mysqli_real_escape_string($conn, $_POST['edit_staff_password']);

    // Fetch image upload
    $file = $_FILES["image_file"];
    $fileName = $file["name"];

    // Get user
    $user_stmt = "SELECT * FROM staffs WHERE id = '$data_id'";
    $user_qry = mysqli_query($conn, $user_stmt);
    $user_res = mysqli_fetch_assoc($user_qry);

    if (!empty($fileName) && $file["error"] === UPLOAD_ERR_OK) {
        $profileTmp = $file['tmp_name'];
        $profileExt = pathinfo($fileName, PATHINFO_EXTENSION);
        $allowedExtensions = array("jpg", "jpeg", "png", "gif");

        // Check if the uploaded file has a valid extension
        if (in_array(strtolower($profileExt), $allowedExtensions)) {
            $ext = explode(".", $fileName);
            $end = end($ext);
            $newFileName = time() . "." . $end;
            $profilePath = '../uploads/profile/' . $newFileName;
            $new_path = "uploads/profile/" . $newFileName;

            if (!is_dir("../uploads/profile/")) {
                mkdir("../uploads/profile/");
            } else {
                $path = "../uploads/profile/" . $newFileName;
            }

            move_uploaded_file($profileTmp, $profilePath);

            $updateQuery = "UPDATE staffs SET staff_id = '$staff_id', name = '$name', email = '$email', phone_number = '$phone_number', img_path = '$new_path'";

            if (!empty($password)) {
                $hash_password = password_hash($password, PASSWORD_DEFAULT);
                $updateQuery .= ", password = '$hash_password'";
            }

            $updateQuery .= " WHERE id = '$data_id'";

            mysqli_query($conn, $updateQuery) or die(mysqli_error($conn));

            // Set message
            $message = "Profile updated.";
            setcookie('data_err_message', $message, time() + 15, '/');
            setcookie('data_message_class', 'alert-success', time() + 15, '/');

            // Redirect to the profile page after successful update
            header("Location: ../profile.php?staff_id=$data_id");
            exit;
        } else {
            $message = 'Invalid file extension. Only JPG, JPEG, PNG, and GIF files are allowed.';
            setcookie('data_err_message', $message, time() + 15, '/');
            setcookie('data_message_class', 'alert-danger', time() + 15, '/');
        }
    } else {
        // Handle other cases or validations if needed
        $updateQuery = "UPDATE staffs SET staff_id = '$staff_id', name = '$name', email = '$email', phone_number = '$phone_number'"; //Update query

        if (!empty($password)) { // Check if password is not empty
            $hash_password = password_hash($password, PASSWORD_DEFAULT);
            $updateQuery .= ", password = '$hash_password'"; //add query for updating passowrd
        }

        $updateQuery .= " WHERE id = $data_id"; //Add condition to query

        mysqli_query($conn, $updateQuery) or die(mysqli_error($conn));

        // Set message
        $message = "Profile updated.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-success', time() + 15, '/');
    }

    // Redirect to the profile page after update or error
    header("Location: ../profile.php?staff_id=$data_id");
    exit;
}

ob_end_flush();
