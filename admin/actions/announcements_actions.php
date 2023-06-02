<?php
ob_start();

require_once('../../config.php');

// ***************Create Announcement****************
if (isset($_POST['create_announcement'])) {

    // Data from POST
    $title = mysqli_real_escape_string($conn, $_POST['announcement_title']);
    $description = mysqli_real_escape_string($conn, $_POST['details']);
    $attachment = mysqli_real_escape_string($conn, $_POST['attachment']);
    $a_date = mysqli_real_escape_string($conn, $_POST['a_date']);
    $status = mysqli_real_escape_string($conn, $_POST['announcement_status']);

    //file upload
    $file_name = $_FILES['attachment']['name'];
    $file_new_name = rand(1000, 100000) . "-" . $_FILES['attachment']['name'];
    $file_tempname = $_FILES['attachment']['tmp_name'];
    $file_size = $_FILES['attachment']['size'];
    $file_error = $_FILES['attachment']['error'];
    $file_type = $_FILES['attachment']['type'];
    $file_ext = explode('.', $file_name);
    $file_actext = strtolower(end($file_ext));

    $stmt = "INSERT INTO announcements (title, description, status, end_time, file_path) VALUES ('$title', '$description', '$status', '$end_time', '$file_new_name', )";

    // File upload
    // $file_finald = 'files/' . $file_new_name;
    // move_uploaded_file($file_tempname, $file_finald);
    // $upload_file_request = mysqli_query($conn, "INSERT INTO tbl_talent_list_files (year, semester, talent_list_file) VALUES ('$tl_year', '$tl_semester','$file_new_name')");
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
