<?php
ob_start();

require_once('../../config.php');

// ***************Add User****************
if (isset($_POST['create_event'])) {

    // Data from POST
    $event_name = mysqli_real_escape_string($conn, $_POST['event_name']);
    $event_desc = mysqli_real_escape_string($conn, $_POST['event_desc']);
    $event_rates = mysqli_real_escape_string($conn, $_POST['event_rates']);

    // Check if user exists
    $chk_stmt = mysqli_query($conn, "SELECT * FROM events WHERE event_name LIKE '%$event_name%'");
    $chk_result = mysqli_fetch_assoc($chk_stmt);

    if (mysqli_num_rows($chk_stmt) > 0) {
        // Check if exisiting staff id
        $message = "Event already exists. Please create new event.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-danger', time() + 15, '/');

        // Redirect 
        header("location: ../events.php");
        exit();
    } else {
        // If no error
        $stmt = "INSERT INTO events (event_name, event_desc, price) VALUES ('$event_name', '$event_desc', '$event_rates')";
        $qry = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

        $message = "New event has been created.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-success', time() + 15, '/');

        // Redirect 
        header("location: ../events.php");
        exit();
    }
}

// ***************Update User****************
if (isset($_POST['update_event'])) {

    // Data from POST
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);
    $event_name = mysqli_real_escape_string($conn, $_POST['e_event_name']);
    $event_desc = mysqli_real_escape_string($conn, $_POST['e_event_desc']);
    $event_rates = mysqli_real_escape_string($conn, $_POST['e_event_rates']);

    $stmt = "UPDATE events SET event_name = '$event_name', event_desc = '$event_desc', price = '$event_rates' WHERE id = '$data_id'";
    $qry = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

    // If updating failed
    if (!$qry) {
        $message = "Event is not updated. Please check the details you entered.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-danger', time() + 15, '/');

        // Redirect 
        header("location: ../events.php");
        exit();
    } else { // Updating user success
        $message = "Event information updated.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-success', time() + 15, '/');

        // Redirect 
        header("location: ../events.php");
        exit();
    }
}

// ***************Remove User****************
if (isset($_POST['remove_event'])) {
    // Data from POST
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);

    $stmt = "DELETE FROM events WHERE id = '$data_id'";
    $qry = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

    // If adding failed
    if (!$qry) {
        $message = "Event is not removed.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-danger', time() + 15, '/');

        // Redirect 
        header("location: ../events.php");
        exit();
    } else { // Adding user success
        $message = "Event has been removed.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-success', time() + 15, '/');

        // Redirect 
        header("location: ../events.php");
        exit();
    }
}
