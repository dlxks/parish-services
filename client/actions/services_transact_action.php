<?php
ob_start();

require_once('../../config.php');

// ***************Update User****************
if (isset($_POST['transactBtn'])) {

    // Dynamic data
    $clientId = $_POST['clientId'];
    $serviceId = $_POST['selectedService'];
    $servicePrice = $_POST['servicePrice'];
    $serviceDate = $_POST['serviceDate'];
    $serviceInfo = $_POST['serviceInfo'];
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
    $trans_check = "SELECT * FROM transactions WHERE client_id = '$clientId' AND service_id = '$serviceId' AND status = 'pending' AND cancel_status = 0";
    $trans_res = mysqli_query($conn, $trans_check) or die(mysqli_error($conn));

    if (mysqli_num_rows($trans_res) > 0) {
        // Check if a transaction already exists.
        $message = "You already have a pending transaction for this. Please wait for approval or cancel the initial transaction.";
        setcookie('data_err_message', $message, time() + 30, '/');
        setcookie('data_message_class', 'alert-danger', time() + 30, '/');
        header("Location: ../services.php");
        exit();
    } else {
        $trans_qry = "INSERT INTO transactions 
            (client_id, transaction_id, service_id, price, client_name, phone_number, email, address, trans_date, additional_info, status)
            VALUES
            ('$clientId', '$transactionID', $serviceId, '$servicePrice', '$clientName', '$clientPhone', '$clientEmail', '$clientAddress', '$serviceDate', '$serviceInfo', '$status')
            ";
        $trans_sql = mysqli_query($conn, $trans_qry) or die(mysqli_error($conn));

        if ($trans_sql) {
            $message = "Transaction initiated. Wait for the approval of your request.";
            setcookie('data_err_message', $message, time() + 30, '/');
            setcookie('data_message_class', 'alert-success', time() + 30, '/');
            header("Location: ../services.php");
            exit();
        } else {
            $message = "Transaction failed. Please try again later.";
            setcookie('data_err_message', $message, time() + 30, '/');
            setcookie('data_message_class', 'alert-danger', time() + 30, '/');
            header("Location: ../services.php");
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
