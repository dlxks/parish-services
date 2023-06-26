<?php
ob_start();

require_once('../../config.php');

// ***************Update User****************
if (isset($_POST['reserveBtn'])) {

    // Dynamic data
    $clientId = $_POST['clientId'];
    $eventId = $_POST['selectedEvent'];
    $eventStartTime = $_POST['eventStartTime'];
    $eventEndTime = $_POST['eventEndTime'];
    $eventPrice = $_POST['eventPrice'];
    $eventDate = $_POST['eventDate'];
    $eventInformation = $_POST['eventInformation'];
    $clientName = $_POST['clientName'];
    $clientEmail = $_POST['clientEmail'];
    $clientPhone = $_POST['clientPhone'];
    $clientAddress = $_POST['clientAddress'];

    // Static data
    $status = "pending";

    //Generated ID
    $uniqueID = generateRandomID();
    $transactionID = date('md') . '-' . date('y') . $uniqueID;

    // Reservation check
    $res_check = "SELECT * FROM reservations WHERE client_id = '$clientId' AND event_id = '$eventId' AND status = 'pending' AND cancel_status = 0 AND event_date = '$eventDate' AND (start_time BETWEEN '$eventStartTime' AND '$eventEndTime' OR end_time BETWEEN '$eventStartTime' AND '$eventEndTime')";
    $res_result = mysqli_query($conn, $res_check);

    if (mysqli_num_rows($res_result) > 0) {
        // Check if a reservation already exists.
        $message = "You already have a pending reservation for this event on the same date and time. Request to cancel the first reservation or choose a new date and time.";
        setcookie('data_err_message', $message, time() + 30, '/');
        setcookie('data_message_class', 'alert-danger', time() + 30, '/');
        header("Location: ../events.php");
        exit();
    } else {
        // Check if there is already a scheduled event on the same date and time by other people
        $res_exist_check = "SELECT * FROM reservations WHERE event_date = '$eventDate' AND (start_time BETWEEN '$eventStartTime' AND '$eventEndTime' OR end_time BETWEEN '$eventStartTime' AND '$eventEndTime')";
        $res_exist_result = mysqli_query($conn, $res_exist_check);

        if (mysqli_num_rows($res_exist_result) > 0) {
            // 
            $message = "There is already a scheduled event on this date and time. Please choose a different date and time.";
            setcookie('data_err_message', $message, time() + 30, '/');
            setcookie('data_message_class', 'alert-danger', time() + 30, '/');
        } else {
            // 
            $res_qry = "INSERT INTO reservations 
            (client_id, transaction_id, event_id, price, client_name, phone_number, email, address, event_date, start_time, end_time, additional_info, status)
            VALUES
            ('$clientId', '$transactionID', '$eventId', '$eventPrice', '$clientName', '$clientPhone', '$clientEmail', '$clientAddress', '$eventDate', '$eventStartTime', '$eventEndTime', '$eventInformation', '$status')
            ";
            $res_sql = mysqli_query($conn, $res_qry);

            if ($res_sql) {
                $message = "You have successfully requested a reservation. Please wait for the approval and additional process. Thank you.";
                setcookie('data_err_message', $message, time() + 30, '/');
                setcookie('data_message_class', 'alert-success', time() + 30, '/');
                header("Location: ../events.php");
                exit();
            } else {
                $message = "Reservation failed. Please try again later.";
                setcookie('data_err_message', $message, time() + 30, '/');
                setcookie('data_message_class', 'alert-danger', time() + 30, '/');
                header("Location: ../events.php");
            }
        }
    }
}

ob_end_flush();

// FUNCTIONS
// ID Generation function
function generateRandomID($length = 4)
{
    $characters = '0123456789';
    $randomID = '';

    for ($i = 0; $i < $length; $i++) {
        $randomID .= $characters[rand(0, strlen($characters) - 1)];
    }

    return $randomID;
}
