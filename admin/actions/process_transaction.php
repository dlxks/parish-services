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

// ***************Approve Transaction****************
if (isset($_POST['approve_transaction_btn'])) {
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);
    $transaction_id = mysqli_real_escape_string($conn, $_POST['transaction_id']);
    $serviceName = mysqli_real_escape_string($conn, $_POST['serviceName']);
    $toPay = mysqli_real_escape_string($conn, $_POST['toPay']);
    $transDate = mysqli_real_escape_string($conn, $_POST['transDate']);
    $transactionInfo = mysqli_real_escape_string($conn, $_POST['transactionInfo']);
    $clientName = mysqli_real_escape_string($conn, $_POST['clientName']);
    $clientPhone = mysqli_real_escape_string($conn, $_POST['clientPhone']);
    $clientEmail = mysqli_real_escape_string($conn, $_POST['clientEmail']);
    $clientAddress = mysqli_real_escape_string($conn, $_POST['clientAddress']);
    $transactionRemarks = mysqli_real_escape_string($conn, $_POST['transactionRemarks']);
    $transactionStatus = mysqli_real_escape_string($conn, $_POST['transactionStatus']);

    if ($transactionStatus === "pending") {
        setErrorMessageAndRedirect("Please update the status from 'pending' to 'approved'", "../transaction.php?transaction_id=$data_id");
    } else {
        $stmt = "UPDATE transactions SET price = '$toPay', trans_date = '$transDate', additional_info = '$transactionInfo', phone_number = '$clientPhone'";

        if ($clientEmail !== "") {
            $stmt .= ", email = '$clientEmail'";
        }

        $stmt .= ", address = '$clientAddress', remarks = '$transactionRemarks', status = '$transactionStatus' WHERE id = $data_id";

        $sql = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

        if ($sql) {
            setSuccessMessageAndRedirect("Transaction has been approved", "../transaction.php?transaction_id=$data_id");
        } else {
            setErrorMessageAndRedirect("There's a problem approving the transaction. Please try again later.", "../transaction.php?transaction_id=$data_id");
        }
    }
}

// ***************Approve Reservation****************
if (isset($_POST['approve_reservation_btn'])) {
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);
    $transaction_id = mysqli_real_escape_string($conn, $_POST['transaction_id']);
    $serviceName = mysqli_real_escape_string($conn, $_POST['eventName']);
    $toPay = mysqli_real_escape_string($conn, $_POST['toPay']);
    $eventDate = mysqli_real_escape_string($conn, $_POST['eventDate']);
    $startTime = mysqli_real_escape_string($conn, $_POST['startTime']);
    $endTime = mysqli_real_escape_string($conn, $_POST['endTime']);
    $reservationInfo = mysqli_real_escape_string($conn, $_POST['reservationInfo']);
    $clientName = mysqli_real_escape_string($conn, $_POST['clientName']);
    $clientPhone = mysqli_real_escape_string($conn, $_POST['clientPhone']);
    $clientEmail = mysqli_real_escape_string($conn, $_POST['clientEmail']);
    $clientAddress = mysqli_real_escape_string($conn, $_POST['clientAddress']);
    $processingDate = mysqli_real_escape_string($conn, $_POST['processingDate']);
    $reservationRemarks = mysqli_real_escape_string($conn, $_POST['reservationRemarks']);
    $reservationStatus = mysqli_real_escape_string($conn, $_POST['reservationStatus']);

    if ($reservationStatus === "pending") {
        setErrorMessageAndRedirect("Please update the status from 'pending' to 'approved'", "../reservation.php?reservation_id=$data_id");
    } else {
        $stmt = "UPDATE reservations SET price = '$toPay', event_date = '$eventDate', start_time = '$startTime', end_time = '$endTime', additional_info = '$reservationInfo', phone_number = '$clientPhone'";

        if ($clientEmail !== "") {
            $stmt .= ", email = '$clientEmail'";
        }

        $stmt .= ", address = '$clientAddress', trans_date = '$processingDate',  remarks = '$reservationRemarks', status = '$reservationStatus' WHERE id = $data_id";

        $sql = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

        if ($sql) {
            setSuccessMessageAndRedirect("Reservation has been approved", "../reservation.php?reservation_id=$data_id");
        } else {
            setErrorMessageAndRedirect("There's a problem approving the reservation. Please try again later.", "../reservation.php?reservation_id=$data_id");
        }
    }
}

// ***************Verify Transaction****************
if (isset($_POST['verify_transaction_btn'])) {
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);
    $transaction_id = mysqli_real_escape_string($conn, $_POST['transaction_id']);
    $serviceName = mysqli_real_escape_string($conn, $_POST['serviceName']);
    $toPay = mysqli_real_escape_string($conn, $_POST['toPay']);
    $transDate = mysqli_real_escape_string($conn, $_POST['transDate']);
    $transactionInfo = mysqli_real_escape_string($conn, $_POST['transactionInfo']);
    $clientName = mysqli_real_escape_string($conn, $_POST['clientName']);
    $clientPhone = mysqli_real_escape_string($conn, $_POST['clientPhone']);
    $clientEmail = mysqli_real_escape_string($conn, $_POST['clientEmail']);
    $clientAddress = mysqli_real_escape_string($conn, $_POST['clientAddress']);
    $transactionRemarks = mysqli_real_escape_string($conn, $_POST['transactionRemarks']);
    $transactionStatus = mysqli_real_escape_string($conn, $_POST['transactionStatus']);

    if ($transactionStatus === "approved") {
        setErrorMessageAndRedirect("Please update the status from 'approved' to 'verified'", "../atransaction.php?transaction_id=$data_id");
    } else {
        $stmt = "UPDATE transactions SET price = '$toPay', trans_date = '$transDate', additional_info = '$transactionInfo', phone_number = '$clientPhone'";

        if ($clientEmail !== "") {
            $stmt .= ", email = '$clientEmail'";
        }

        $stmt .= ", address = '$clientAddress', remarks = '$transactionRemarks', status = '$transactionStatus' WHERE id = $data_id";

        $sql = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

        if ($sql) {
            setSuccessMessageAndRedirect("Transaction has been verified.", "../atransaction.php?transaction_id=$data_id");
        } else {
            setErrorMessageAndRedirect("There's a problem approving the transaction. Please try again later.", "../atransaction.php?transaction_id=$data_id");
        }
    }
}

// ***************Verify Reservation****************
if (isset($_POST['verify_reservation_btn'])) {
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);
    $transaction_id = mysqli_real_escape_string($conn, $_POST['transaction_id']);
    $serviceName = mysqli_real_escape_string($conn, $_POST['eventName']);
    $toPay = mysqli_real_escape_string($conn, $_POST['toPay']);
    $eventDate = mysqli_real_escape_string($conn, $_POST['eventDate']);
    $startTime = mysqli_real_escape_string($conn, $_POST['startTime']);
    $endTime = mysqli_real_escape_string($conn, $_POST['endTime']);
    $reservationInfo = mysqli_real_escape_string($conn, $_POST['reservationInfo']);
    $clientName = mysqli_real_escape_string($conn, $_POST['clientName']);
    $clientPhone = mysqli_real_escape_string($conn, $_POST['clientPhone']);
    $clientEmail = mysqli_real_escape_string($conn, $_POST['clientEmail']);
    $clientAddress = mysqli_real_escape_string($conn, $_POST['clientAddress']);
    $processingDate = mysqli_real_escape_string($conn, $_POST['processingDate']);
    $reservationRemarks = mysqli_real_escape_string($conn, $_POST['reservationRemarks']);
    $reservationStatus = mysqli_real_escape_string($conn, $_POST['reservationStatus']);

    if ($reservationStatus === "approved") {
        setErrorMessageAndRedirect("Please update the status from 'approved' to 'verified'", "../areservation.php?reservation_id=$data_id");
    } else {
        $stmt = "UPDATE reservations SET price = '$toPay', event_date = '$eventDate', start_time = '$startTime', end_time = '$endTime', additional_info = '$reservationInfo', phone_number = '$clientPhone'";

        if ($clientEmail !== "") {
            $stmt .= ", email = '$clientEmail'";
        }

        $stmt .= ", address = '$clientAddress', trans_date = '$processingDate',  remarks = '$reservationRemarks', status = '$reservationStatus' WHERE id = $data_id";

        $sql = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

        if ($sql) {
            setSuccessMessageAndRedirect("Reservation has been verified", "../areservation.php?reservation_id=$data_id");
        } else {
            setErrorMessageAndRedirect("There's a problem approving the reservation. Please try again later.", "../areservation.php?reservation_id=$data_id");
        }
    }
}



// ***************Update Transaction****************
if (isset($_POST['update_transaction_btn'])) {
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);
    $transaction_id = mysqli_real_escape_string($conn, $_POST['transaction_id']);
    $serviceName = mysqli_real_escape_string($conn, $_POST['serviceName']);
    $toPay = mysqli_real_escape_string($conn, $_POST['toPay']);
    $transDate = mysqli_real_escape_string($conn, $_POST['transDate']);
    $transactionInfo = mysqli_real_escape_string($conn, $_POST['transactionInfo']);
    $clientName = mysqli_real_escape_string($conn, $_POST['clientName']);
    $clientPhone = mysqli_real_escape_string($conn, $_POST['clientPhone']);
    $clientEmail = mysqli_real_escape_string($conn, $_POST['clientEmail']);
    $clientAddress = mysqli_real_escape_string($conn, $_POST['clientAddress']);
    $transactionRemarks = mysqli_real_escape_string($conn, $_POST['transactionRemarks']);
    $transactionStatus = mysqli_real_escape_string($conn, "done");

    $stmt = "UPDATE transactions SET price = '$toPay', trans_date = '$transDate', additional_info = '$transactionInfo', phone_number = '$clientPhone'";

    if ($clientEmail !== "") {
        $stmt .= ", email = '$clientEmail'";
    }

    $stmt .= ", address = '$clientAddress', remarks = '$transactionRemarks' WHERE id = $data_id";

    $sql = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

    if ($sql) {
        setSuccessMessageAndRedirect("Transaction has been updated.", "../vtransaction.php?transaction_id=$data_id");
    } else {
        setErrorMessageAndRedirect("There's a problem approving the transaction. Please try again later.", "../vtransaction.php?transaction_id=$data_id");
    }
}

// ***************Update Reservation****************
if (isset($_POST['update_reservation_btn'])) {
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);
    $transaction_id = mysqli_real_escape_string($conn, $_POST['transaction_id']);
    $serviceName = mysqli_real_escape_string($conn, $_POST['eventName']);
    $toPay = mysqli_real_escape_string($conn, $_POST['toPay']);
    $eventDate = mysqli_real_escape_string($conn, $_POST['eventDate']);
    $startTime = mysqli_real_escape_string($conn, $_POST['startTime']);
    $endTime = mysqli_real_escape_string($conn, $_POST['endTime']);
    $reservationInfo = mysqli_real_escape_string($conn, $_POST['reservationInfo']);
    $clientName = mysqli_real_escape_string($conn, $_POST['clientName']);
    $clientPhone = mysqli_real_escape_string($conn, $_POST['clientPhone']);
    $clientEmail = mysqli_real_escape_string($conn, $_POST['clientEmail']);
    $clientAddress = mysqli_real_escape_string($conn, $_POST['clientAddress']);
    $processingDate = mysqli_real_escape_string($conn, $_POST['processingDate']);
    $reservationRemarks = mysqli_real_escape_string($conn, $_POST['reservationRemarks']);
    $reservationStatus = mysqli_real_escape_string($conn, "done");
    $stmt = "UPDATE reservations SET price = '$toPay', event_date = '$eventDate', start_time = '$startTime', end_time = '$endTime', additional_info = '$reservationInfo', phone_number = '$clientPhone'";

    if ($clientEmail !== "") {
        $stmt .= ", email = '$clientEmail'";
    }

    $stmt .= ", address = '$clientAddress', trans_date = '$processingDate',  remarks = '$reservationRemarks' WHERE id = $data_id";

    $sql = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

    if ($sql) {
        setSuccessMessageAndRedirect("Reservation has been updated", "../vreservation.php?reservation_id=$data_id");
    } else {
        setErrorMessageAndRedirect("There's a problem approving the reservation. Please try again later.", "../vreservation.php?reservation_id=$data_id");
    }
}
