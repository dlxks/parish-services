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

// ***************Approve Transaction****************
if (isset($_POST['approve_transaction_btn'])) {
    $staff_id = mysqli_real_escape_string($conn, $_POST['staff_id']);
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

    //Client
    $requestorFirstName = mysqli_real_escape_string($conn, $_POST['requestorFirstName']);
    $requestorMiddleName = mysqli_real_escape_string($conn, $_POST['requestorMiddleName']);
    $requestorLastName = mysqli_real_escape_string($conn, $_POST['requestorLastName']);
    $requestorBirthday = mysqli_real_escape_string($conn, $_POST['requestorBirthday']);
    $requestorAge = mysqli_real_escape_string($conn, $_POST['requestorAge']);
    $requestorSex = mysqli_real_escape_string($conn, $_POST['requestorSex']);
    $requestorAddress = mysqli_real_escape_string($conn, $_POST['requestorAddress']);

    if ($transactionStatus === "pending") {
        setErrorMessageAndRedirect("Please update the status from 'pending' to 'approved'", "../transaction.php?transaction_id=$data_id");
    } else {
        // Formatted number
        $formattedNumber = formatPhoneNumber($clientPhone);

        if ($clientPhone != NULL || $clientPhone != "") {

            $recipientPhone = $formattedNumber;
            $message = "
                Hello  " . $clientName . ",<br>
                Your request with Transaction Number " . $transaction_id . " has been approved. Please proceed to pay PHP" . $toPay  . " to verify the reservation. Thank you
                ";
            // sendSMS($recipientPhone, $message);

            // If there is email
            if ($clientEmail != NULL || $clientEmail != "") {
                $userEmail = $clientEmail;
                $mailSubject = "Transaction Request Update";
                $mailBody = "
                    <h3>Hello  " . $clientName . ",</h3>
                    <p>Your request with Transaction Number: <b>" . $transaction_id . "</b> has been approved. Please proceed on paying <b>PHP" . $toPay  . "</b> to verify the reservation.</p>
                    <br>
                    <p>Thank you!</p>
                    <br>
                    <p>Regards,</p>
                    <p>St. Francis of Assisi Parish Church</p>
                    ";
                mailMessage($mailSubject, $mailBody, $userEmail);
            }

            // Update Status
            $stmt = "UPDATE transactions SET price = '$toPay', trans_date = '$transDate', additional_info = '$transactionInfo', phone_number = '$clientPhone'";

            if ($clientEmail !== "") {
                $stmt .= ", email = '$clientEmail'";
            }

            $stmt .= ", address = '$clientAddress', remarks = '$transactionRemarks', status = '$transactionStatus', client_fname = '$requestorFirstName', client_mname = '$requestorMiddleName', client_lname = '$requestorLastName', client_birthday = '$requestorBirthday', client_age = '$requestorAge', client_sex = '$requestorSex', client_address = '$requestorAddress', updated_by = $staff_id WHERE id = $data_id";

            $sql = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

            if ($sql) {
                setSuccessMessageAndRedirect("Transaction has been approved. Email and/or SMS has been sent.", "../transaction.php?transaction_id=$data_id");
            } else {
                setErrorMessageAndRedirect("There's a problem approving the transaction. Please try again later.", "../transaction.php?transaction_id=$data_id");
            }
        } else {
            setErrorMessageAndRedirect("Phone number is required. Please enter valid phone number", "../transaction.php?transaction_id=$data_id");
        }
    }
}

// ***************Approve Reservation****************
if (isset($_POST['approve_reservation_btn'])) {
    $staff_id = mysqli_real_escape_string($conn, $_POST['staff_id']);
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
        // Formatted number
        $formattedNumber = formatPhoneNumber($clientPhone);

        if ($clientPhone != NULL || $clientPhone != "") {

            $recipientPhone = $formattedNumber;
            $message = "
                Hello  " . $clientName . ",<br>
                Your reservation with Transaction Number " . $transaction_id . " has been approved. Please proceed to pay PHP" . $toPay  . " to verify the reservation. Thank you!
                ";
            // sendSMS($recipientPhone, $message);

            // If there is email
            if ($clientEmail != NULL || $clientEmail != "") {
                $userEmail = $clientEmail;
                $mailSubject = "Transaction Request Update";
                $mailBody = "
                    <h3>Hello  " . $clientName . ",</h3>
                    <p>Your reservation with Transaction Number: <b>" . $transaction_id . "</b> has been approved. Please proceed on paying <b>PHP" . $toPay  . "</b> to verify the reservation.</p>
                    <br>
                    <p>Thank you!</p>
                    <br>
                    <p>Regards,</p>
                    <p>St. Francis of Assisi Parish Church</p>
                    ";
                mailMessage($mailSubject, $mailBody, $userEmail);
            }

            $stmt = "UPDATE reservations SET price = '$toPay', event_date = '$eventDate', start_time = '$startTime', end_time = '$endTime', additional_info = '$reservationInfo', phone_number = '$clientPhone'";

            if ($clientEmail !== "") {
                $stmt .= ", email = '$clientEmail'";
            }

            $stmt .= ", address = '$clientAddress', trans_date = '$processingDate',  remarks = '$reservationRemarks', status = '$reservationStatus', updated_by = $staff_id WHERE id = $data_id";

            $sql = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

            if ($sql) {
                setSuccessMessageAndRedirect("Reservation has been approved. Email and/or SMS has been sent.", "../reservation.php?reservation_id=$data_id");
            } else {
                setErrorMessageAndRedirect("There's a problem approving the reservation. Please try again later.", "../reservation.php?reservation_id=$data_id");
            }
        } else {
            setErrorMessageAndRedirect("Phone number is required. Please enter valid phone number", "../reservation.php?reservation_id=$data_id");
        }
    }
}

// ***************Verify Transaction****************
if (isset($_POST['verify_transaction_btn'])) {
    $staff_id = mysqli_real_escape_string($conn, $_POST['staff_id']);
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

    //Client
    $requestorFirstName = mysqli_real_escape_string($conn, $_POST['requestorFirstName']);
    $requestorMiddleName = mysqli_real_escape_string($conn, $_POST['requestorMiddleName']);
    $requestorLastName = mysqli_real_escape_string($conn, $_POST['requestorLastName']);
    $requestorBirthday = mysqli_real_escape_string($conn, $_POST['requestorBirthday']);
    $requestorAge = mysqli_real_escape_string($conn, $_POST['requestorAge']);
    $requestorSex = mysqli_real_escape_string($conn, $_POST['requestorSex']);
    $requestorAddress = mysqli_real_escape_string($conn, $_POST['requestorAddress']);

    if ($transactionStatus === "approved") {
        setErrorMessageAndRedirect("Please update the status from 'approved' to 'verified'", "../atransaction.php?transaction_id=$data_id");
    } else {
        // Formatted data
        $formattedNumber = formatPhoneNumber($clientPhone);
        $formattedTransDate = date("F j, Y, l", strtotime($transDate));

        if ($clientPhone != NULL || $clientPhone != "") {

            $recipientPhone = $formattedNumber;
            $message = "
                Hello  " . $clientName . ",<br>
                Your request with Transaction Number " . $transaction_id . " has been verified. Please claim the requested document/s or service on " . $formattedTransDate . ". Thank you!
                ";
            // sendSMS($recipientPhone, $message);

            // If there is email
            if ($clientEmail != NULL || $clientEmail != "") {
                $userEmail = $clientEmail;
                $mailSubject = "Transaction Request Update";
                $mailBody = "
                    <h3>Hello  " . $clientName . ",</h3>
                    <p>Your request with Transaction Number: <b>" . $transaction_id . "</b> has been verified.</p> 
                    <p>Your request has been succesfully processed. Please claim the requested document/s or service on " . $formattedTransDate . ".</p>
                    <br>
                    <p>Thank you!</p>
                    <br>
                    <p>Regards,</p>
                    <p>St. Francis of Assisi Parish Church</p>
                    ";
                mailMessage($mailSubject, $mailBody, $userEmail);
            }

            $stmt = "UPDATE transactions SET price = '$toPay', trans_date = '$transDate', additional_info = '$transactionInfo', phone_number = '$clientPhone'";

            if ($clientEmail !== "") {
                $stmt .= ", email = '$clientEmail'";
            }

            $stmt .= ", address = '$clientAddress', remarks = '$transactionRemarks', status = '$transactionStatus', client_fname = '$requestorFirstName', client_mname = '$requestorMiddleName', client_lname = '$requestorLastName', client_birthday = '$requestorBirthday', client_age = '$requestorAge', client_sex = '$requestorSex', client_address = '$requestorAddress', updated_by = $staff_id WHERE id = $data_id";

            $sql = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

            if ($sql) {
                setSuccessMessageAndRedirect("Transaction has been verified. Email and/or SMS has been sent.", "../atransaction.php?transaction_id=$data_id");
            } else {
                setErrorMessageAndRedirect("There's a problem approving the transaction. Please try again later.", "../atransaction.php?transaction_id=$data_id");
            }
        } else {
            setErrorMessageAndRedirect("Phone number is required. Please enter valid phone number", "../reservation.php?reservation_id=$data_id");
        }
    }
}

// ***************Verify Reservation****************
if (isset($_POST['verify_reservation_btn'])) {
    $staff_id = mysqli_real_escape_string($conn, $_POST['staff_id']);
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
        // Formatted data
        $formattedNumber = formatPhoneNumber($clientPhone);
        $formattedTransDate = date("F j, Y, l", strtotime($processingDate));

        if ($clientPhone != NULL || $clientPhone != "") {

            $recipientPhone = $formattedNumber;
            $message = "
                Hello  " . $clientName . ",<br>
                Your reservation with Transaction Number " . $transaction_id . " has been verified. Thank you!
                ";
            // sendSMS($recipientPhone, $message);

            // If there is email
            if ($clientEmail != NULL || $clientEmail != "") {
                $userEmail = $clientEmail;
                $mailSubject = "Transaction Request Update";
                $mailBody = "
                    <h3>Hello  " . $clientName . ",</h3>
                    <p>Your reservation with Transaction Number: <b>" . $transaction_id . "</b> has been verified.</p> 
                    <br>
                    <p>Thank you!</p>
                    <br>
                    <p>Regards,</p>
                    <p>St. Francis of Assisi Parish Church</p>
                    ";
                mailMessage($mailSubject, $mailBody, $userEmail);
            }

            $stmt = "UPDATE reservations SET price = '$toPay', event_date = '$eventDate', start_time = '$startTime', end_time = '$endTime', additional_info = '$reservationInfo', phone_number = '$clientPhone'";

            if ($clientEmail !== "") {
                $stmt .= ", email = '$clientEmail'";
            }

            $stmt .= ", address = '$clientAddress', trans_date = '$processingDate',  remarks = '$reservationRemarks', status = '$reservationStatus', updated_by = $staff_id WHERE id = $data_id";

            $sql = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

            if ($sql) {
                setSuccessMessageAndRedirect("Reservation has been verified. Email and/or SMS has been sent.", "../areservation.php?reservation_id=$data_id");
            } else {
                setErrorMessageAndRedirect("There's a problem approving the reservation. Please try again later.", "../areservation.php?reservation_id=$data_id");
            }
        } else {
            setErrorMessageAndRedirect("Phone number is required. Please enter valid phone number", "../reservation.php?reservation_id=$data_id");
        }
    }
}

// ***************Update Transaction****************
if (isset($_POST['update_transaction_btn'])) {
    $staff_id = mysqli_real_escape_string($conn, $_POST['staff_id']);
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

    //Client
    $requestorFirstName = mysqli_real_escape_string($conn, $_POST['requestorFirstName']);
    $requestorMiddleName = mysqli_real_escape_string($conn, $_POST['requestorMiddleName']);
    $requestorLastName = mysqli_real_escape_string($conn, $_POST['requestorLastName']);
    $requestorBirthday = mysqli_real_escape_string($conn, $_POST['requestorBirthday']);
    $requestorAge = mysqli_real_escape_string($conn, $_POST['requestorAge']);
    $requestorSex = mysqli_real_escape_string($conn, $_POST['requestorSex']);
    $requestorAddress = mysqli_real_escape_string($conn, $_POST['requestorAddress']);

    $stmt = "UPDATE transactions SET price = '$toPay', trans_date = '$transDate', additional_info = '$transactionInfo', phone_number = '$clientPhone'";

    if ($clientEmail !== "") {
        $stmt .= ", email = '$clientEmail'";
    }

    $stmt .= ", address = '$clientAddress', remarks = '$transactionRemarks', status = '$transactionStatus', client_fname = '$requestorFirstName', client_mname = '$requestorMiddleName', client_lname = '$requestorLastName', client_birthday = '$requestorBirthday', client_age = '$requestorAge', client_sex = '$requestorSex', client_address = '$requestorAddress', updated_by = $staff_id WHERE id = $data_id";

    $sql = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

    if ($sql) {
        setSuccessMessageAndRedirect("Transaction has been updated.", "../vtransaction.php?transaction_id=$data_id");
    } else {
        setErrorMessageAndRedirect("There's a problem approving the transaction. Please try again later.", "../vtransaction.php?transaction_id=$data_id");
    }
}

// ***************Update Reservation****************
if (isset($_POST['update_reservation_btn'])) {
    $staff_id = mysqli_real_escape_string($conn, $_POST['staff_id']);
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

    $stmt .= ", address = '$clientAddress', trans_date = '$processingDate',  remarks = '$reservationRemarks', updated_by = $staff_id WHERE id = $data_id";

    $sql = mysqli_query($conn, $stmt) or die(mysqli_error($conn));

    if ($sql) {
        setSuccessMessageAndRedirect("Reservation has been updated", "../vreservation.php?reservation_id=$data_id");
    } else {
        setErrorMessageAndRedirect("There's a problem approving the reservation. Please try again later.", "../vreservation.php?reservation_id=$data_id");
    }
}
