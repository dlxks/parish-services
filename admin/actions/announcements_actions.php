<?php
ob_start();

require_once('../../config.php');

// Function to set error message and redirect
function setErrorMessageAndRedirect($message, $redirectLocation)
{
    setcookie('data_err_message', $message, time() + 15, '/');
    setcookie('data_message_class', 'alert-danger', time() + 15, '/');
    header("Location: $redirectLocation");
    exit();
}

// Function to set success message and redirect
function setSuccessMessageAndRedirect($message, $redirectLocation)
{
    setcookie('data_err_message', $message, time() + 15, '/');
    setcookie('data_message_class', 'alert-success', time() + 15, '/');
    header("Location: $redirectLocation");
    exit();
}

// ***************Create Announcement****************
if (isset($_POST['create_announcement_post'])) {
    $title = mysqli_real_escape_string($conn, $_POST['announcement_title']);
    $description = mysqli_real_escape_string($conn, $_POST['details']);
    $a_date = mysqli_real_escape_string($conn, $_POST['a_date']);
    $status = mysqli_real_escape_string($conn, $_POST['announcement_status']);

    $file = $_FILES["announcement_file"];

    if ($file["error"] === UPLOAD_ERR_NO_FILE) {
        $an_stmt = "INSERT INTO announcements (title, description, status, end_time) VALUES ('$title', '$description', '$status', '$a_date')";
        $an_qry = mysqli_query($conn, $an_stmt) or die(mysqli_error($conn));

        setSuccessMessageAndRedirect("Announcement created.", "../create_announcement.php");
    } else {
        $image_name = $_FILES['announcement_file']['name'];
        $image_temp = $_FILES['announcement_file']['tmp_name'];
        $image_size = $_FILES['announcement_file']['size'];
        $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
        $allowed_ext = array("jpg", "jpeg", "gif", "png");

        if (!in_array($ext, $allowed_ext)) {
            setErrorMessageAndRedirect("Invalid file/image format.", "../create_announcement.php");
        }

        if ($image_size > 5242880) {
            setErrorMessageAndRedirect("Image size is too big.", "../create_announcement.php");
        }

        $name = time() . ".$ext";
        $path = "../uploads/files/" . $name;

        if (!is_dir("../uploads/files/")) {
            mkdir("../uploads/files/");
        }

        if (move_uploaded_file($image_temp, $path)) {
            $new_path = "uploads/files/" . $name;
            $an_stmt = "INSERT INTO announcements (title, description, status, end_time, file_path) VALUES ('$title', '$description', '$status', '$a_date', '$new_path')";
            $an_qry = mysqli_query($conn, $an_stmt) or die(mysqli_error($conn));

            setSuccessMessageAndRedirect("Announcement created.", "../create_announcement.php");
        }
    }
}

// ***************Update Announcement****************
if (isset($_POST['update_announcement_post'])) {
    $data_id = $_POST['data_id'];
    $title = mysqli_real_escape_string($conn, $_POST['announcement_title']);
    $description = mysqli_real_escape_string($conn, $_POST['details']);
    $a_date = mysqli_real_escape_string($conn, $_POST['a_date']);
    $status = mysqli_real_escape_string($conn, $_POST['announcement_status']);

    $file = $_FILES["announcement_file"];
    $fileName = $file["name"];

    if (!empty($fileName) && $file["error"] === UPLOAD_ERR_OK) {
        $updateQuery = "UPDATE announcements SET title = '$title', description = '$description', end_time = '$a_date', status = '$status'";

        $announcementFileTmp = $file['tmp_name'];
        $announcementFileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExtensions = array("jpg", "jpeg", "png", "gif");

        if (in_array($announcementFileExt, $allowedExtensions)) {
            $newFileName = time() . ".$announcementFileExt";
            $announcementFilePath = '../uploads/files/' . $newFileName;
            $new_path = "uploads/files/" . $newFileName;

            if (!is_dir("../uploads/files/")) {
                mkdir("../uploads/files/");
            }

            move_uploaded_file($announcementFileTmp, $announcementFilePath);
            $updateQuery .= ", file_path = '$new_path'";
        }

        $updateQuery .= " WHERE id = $data_id";
        mysqli_query($conn, $updateQuery) or die(mysqli_error($conn));

        setSuccessMessageAndRedirect("Announcement updated.", "../view_announcement.php?announcement_id=$data_id");
    } elseif (empty($fileName)) {
        $updateQuery = "UPDATE announcements SET title = '$title', description = '$description', end_time = '$a_date', status = '$status' WHERE id = $data_id";
        mysqli_query($conn, $updateQuery) or die(mysqli_error($conn));

        setSuccessMessageAndRedirect("Announcement updated.", "../view_announcement.php?announcement_id=$data_id");
    } else {
        switch ($file['error']) {
            case UPLOAD_ERR_INI_SIZE:
                $message = 'The uploaded file exceeds the upload_max_filesize directive in php.ini.';
                break;
            case UPLOAD_ERR_FORM_SIZE:
                $message = 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form.';
                break;
            case UPLOAD_ERR_PARTIAL:
                $message = 'The uploaded file was only partially uploaded.';
                break;
            case UPLOAD_ERR_NO_FILE:
                $message = 'No file was uploaded.';
                break;
            case UPLOAD_ERR_NO_TMP_DIR:
                $message = 'Missing a temporary folder.';
                break;
            case UPLOAD_ERR_CANT_WRITE:
                $message = 'Failed to write file to disk.';
                break;
            case UPLOAD_ERR_EXTENSION:
                $message = 'A PHP extension stopped the file upload.';
                break;
            default:
                $message = 'Unknown error occurred.';
                break;
        }

        setErrorMessageAndRedirect($message, "../view_announcement.php?announcement_id=$data_id");
    }
}

// ***************Remove Announcement****************
if (isset($_POST['remove_announcement'])) {
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);

    $stmt = "DELETE FROM announcements WHERE id = '$data_id'";
    $qry = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

    if (!$qry) {
        setErrorMessageAndRedirect("There is a problem removing this announcement.", "../announcements.php");
    } else {
        setSuccessMessageAndRedirect("Announcement has been removed.", "../announcements.php");
    }
}
