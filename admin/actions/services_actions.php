<?php
ob_start();

require_once('../../config.php');

// ***************Add ****************
if (isset($_POST['create_service'])) {

    // Data from POST
    $service_name = mysqli_real_escape_string($conn, $_POST['service_name']);
    $service_desc = mysqli_real_escape_string($conn, $_POST['service_desc']);
    $service_rates = mysqli_real_escape_string($conn, $_POST['service_rates']);

    // Check if user exists
    $chk_stmt = mysqli_query($conn, "SELECT * FROM services WHERE service_name LIKE '%$service_name%'");
    $chk_result = mysqli_fetch_assoc($chk_stmt);

    if (mysqli_num_rows($chk_stmt) > 0) {
        // Check if exisiting staff id
        $message = "Service already exists. Please create new service.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-danger', time() + 15, '/');

        // Redirect 
        header("location: ../services.php");
        exit();
    } else {
        // If no error
        $stmt = "INSERT INTO services (service_name, service_desc, price) VALUES ('$service_name', '$service_desc', '$service_rates')";
        $qry = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

        $message = "New service has been created.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-success', time() + 15, '/');

        // Redirect 
        header("location: ../services.php");
        exit();
    }
}

// ***************Update Service****************
if (isset($_POST['update_service'])) {

    // Data from POST
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);
    $service_name = mysqli_real_escape_string($conn, $_POST['service_name']);
    $service_desc = mysqli_real_escape_string($conn, $_POST['service_desc']);
    $service_rates = mysqli_real_escape_string($conn, $_POST['service_rates']);

    $stmt = "UPDATE services SET service_name = '$service_name', service_desc = '$service_desc', price = '$service_rates' WHERE id = '$data_id'";
    $qry = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

    // If updating failed
    if (!$qry) {
        $message = "Service is not updated. Please check the details you entered.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-danger', time() + 15, '/');

        // Redirect 
        header("location: ../services.php");
        exit();
    } else { // Updating user success
        $message = "Service information updated.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-success', time() + 15, '/');

        // Redirect 
        header("location: ../services.php");
        exit();
    }
}

// ***************Remove Service****************
if (isset($_POST['remove_service'])) {
    // Data from POST
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);

    $stmt = "DELETE FROM services WHERE id = '$data_id'";
    $qry = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

    // If adding failed
    if (!$qry) {
        $message = "Service is not removed.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-danger', time() + 15, '/');

        // Redirect 
        header("location: ../services.php");
        exit();
    } else { // Adding user success
        $message = "Service has been removed.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-success', time() + 15, '/');

        // Redirect 
        header("location: ../services.php");
        exit();
    }
}
