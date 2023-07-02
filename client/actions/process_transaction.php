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

// ***************Cancel Reservation****************
if (isset($_POST['cancel_reservation'])) {
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);
    $stmt = "UPDATE reservations SET cancel_status = 1 WHERE id = '$data_id'";

    $sql = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

    if ($sql) {
        setSuccessMessageAndRedirect("Cancellation requested.", "../reservation.php?reservation_id=$data_id");
    } else {
        setErrorMessageAndRedirect("There's a problem approving the reservation. Please try again later.", "../reservation.php?reservation_id=$data_id");
    }
}
