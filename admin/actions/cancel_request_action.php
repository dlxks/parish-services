<?php
ob_start();
require_once('../../config.php');
require '../phpmailer/src/Exception.php';
require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';
require '../twilio/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Twilio\Rest\Client;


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

// Mail message
function mailMessage($subject, $body, $email)
{
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = "smtp.gmail.com";
    $mail->SMTPAuth = true;

    $mail->Username = 'noreply.stfrancisofassisi.parish@gmail.com';
    $mail->Password = 'uimhiksuatfeazjo';
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    $mail->addAddress($email);
    $mail->isHTML(true);

    $mail->setFrom('noreply.stfrancisofassisi.parish@gmail.com');

    $mail->Subject = $subject;
    $mail->Body = $body;

    $mail->send();
}

// SMS Message
function sendSMS($recipientPhone, $message)
{
    $accountSid = 'AC0744ef9ff510791357bc88f96d0ca132'; // Replace with your Twilio Account SID
    $authToken = '97362c8c17230a4589de07fec01cdb6b'; // Replace with your Twilio Auth Token
    $twilioPhone = '+18149148350'; // Replace with your Twilio phone number

    $client = new Client($accountSid, $authToken);

    try {
        $message = $client->messages->create(
            $recipientPhone,
            [
                'from' => $twilioPhone,
                'body' => $message
            ]
        );

        return $message->sid;
    } catch (Exception $e) {
        return false;
    }
}

// Format numbers
function formatPhoneNumber($phoneNumber, $countryCode = '63')
{
    // Remove any non-numeric characters from the phone number
    $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);

    // Check if the phone number already has a country code
    if (substr($phoneNumber, 0, strlen($countryCode)) !== $countryCode) {
        // If not, remove leading zeroes (if any) from the phone number
        $phoneNumber = ltrim($phoneNumber, '0');
        // Add the plus sign and country code
        $phoneNumber = '+' . $countryCode . $phoneNumber;
    } else {
        // The phone number already has the correct country code, so just add the plus sign
        $phoneNumber = '+' . $phoneNumber;
    }

    return $phoneNumber;
}

// ***************Approve Cancel Reservation****************
if (isset($_POST['cancel_reservation'])) {
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);
    $clientPhone = mysqli_real_escape_string($conn, $_POST['clientPhone']);
    $clientEmail = mysqli_real_escape_string($conn, $_POST['clientEmail']);

    // Get user data
    $fetch_data = "SELECT * FROM reservations WHERE id = '$data_id' LIMIT 1";
    $fetch_data_sql = mysqli_query($conn, $fetch_data) or die(mysqli_error($conn));
    $fetch_data_row = mysqli_fetch_assoc($fetch_data_sql);

    $formattedNumber = formatPhoneNumber($clientPhone);

    if ($fetch_data_row['phone_number'] != "" || $fetch_data_row['phone_number'] != NULL || $clientPhone != NULL || $clientPhone != "") {

        $recipientPhone = $formattedNumber;
        $message = "
        Hello  " . $fetch_data_row['client_name'] . ",<br>
        Your request to cancel transaction " . $fetch_data_row['transaction_id'] . " has been approved.
        ";
        // sendSMS($recipientPhone, $message);

        // If there is email
        if ($fetch_data_row['email'] != "" || $fetch_data_row['email'] != NULL || $clientEmail != NULL || $clientEmail != "") {
            $userEmail = $clientEmail;
            $mailSubject = "Reservation Cancellation Request Update";
            $mailBody = "
        <h3>Hello  " . $fetch_data_row['client_name'] . ",</h3>
        <p>Your request to cancel transaction <b>" . $fetch_data_row['transaction_id'] . "</b> has been approved.</p>
        <br>
        <p>Thank you!</p>
        <br>
        <p>Regards,</p>
        <p>St. Francis of Assisi Parish Church</p>
        ";
            mailMessage($mailSubject, $mailBody, $userEmail);
        }

        $stmt = "UPDATE reservations SET cancel_status = 0, status = 'cancelled' WHERE id = '$data_id'";
        $sql = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

        setSuccessMessageAndRedirect("Reservation has been cancelled. Email and SMS Sent", "../cancellation_requests.php");
    } else {
        setErrorMessageAndRedirect("Phone number is required to cancel the request.", "../cancellation_requests.php");
    }
}


// ***************Approve Cancel Transaction****************
if (isset($_POST['cancel_transaction'])) {
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);
    $clientPhone = mysqli_real_escape_string($conn, $_POST['clientPhone']);
    $clientEmail = mysqli_real_escape_string($conn, $_POST['clientEmail']);

    // Get user data
    $fetch_data = "SELECT * FROM transactions WHERE id = '$data_id' LIMIT 1";
    $fetch_data_sql = mysqli_query($conn, $fetch_data) or die(mysqli_error($conn));
    $fetch_data_row = mysqli_fetch_assoc($fetch_data_sql);

    $formattedNumber = formatPhoneNumber($clientPhone);

    if ($fetch_data_row['phone_number'] != "" || $fetch_data_row['phone_number'] != NULL || $clientPhone != NULL || $clientPhone != "") {

        $recipientPhone = $formattedNumber;
        $message = "
        Hello  " . $fetch_data_row['requestor_name'] . ",<br>
        Your request to cancel transaction " . $fetch_data_row['transaction_id'] . " has been approved.
        ";
        // sendSMS($recipientPhone, $message);

        // If there is email
        if ($fetch_data_row['email'] != "" || $fetch_data_row['email'] != NULL || $clientEmail != NULL || $clientEmail != "") {
            $userEmail = $clientEmail;
            $mailSubject = "Transaction Cancellation Request Update";
            $mailBody = "
        <h3>Hello  " . $fetch_data_row['requestor_name'] . ",</h3>
        <p>Your request to cancel transaction <b>" . $fetch_data_row['transaction_id'] . "</b> has been approved.</p>
        <br>
        <p>Thank you!</p>
        <br>
        <p>Regards,</p>
        <p>St. Francis of Assisi Parish Church</p>
        ";
            mailMessage($mailSubject, $mailBody, $userEmail);
        }

        $stmt = "UPDATE transactions SET cancel_status = 0, status = 'cancelled' WHERE id = '$data_id'";
        $sql = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

        setSuccessMessageAndRedirect("Transaction has been cancelled. Email and SMS Sent", "../cancellation_requests.php");
    } else {
        setErrorMessageAndRedirect("Phone number is required to cancel the request.", "../cancellation_requests.php");
    }
}
