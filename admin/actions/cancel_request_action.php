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

// ***************Approve Cancel Reservation****************
if (isset($_POST['cancel_reservation'])) {
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);

    $stmt = "UPDATE reservations SET cancel_status = 0, status = 'cancelled' WHERE id = '$data_id'";

    $sql = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

    if ($sql) {
        setSuccessMessageAndRedirect("Reservation has been cancelled", "../cancellation_requests.php");
    } else {
        setErrorMessageAndRedirect("There's a problem cancelling the reservation. Please try again later.", "../cancellation_requests.php");
    }
}


// ***************Approve Cancel Transaction****************
if (isset($_POST['cancel_transaction'])) {
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);

    $stmt = "UPDATE transactions SET cancel_status = 0, status = 'cancelled' WHERE id = '$data_id'";

    $sql = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

    if ($sql) {
        setSuccessMessageAndRedirect("Transaction has been cancelled", "../cancellation_requests.php");
    } else {
        setErrorMessageAndRedirect("There's a problem cancelling the transaction. Please try again later.", "../cancellation_requests.php");
    }
}
