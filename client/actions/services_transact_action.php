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

// *************** Create Transaction ****************
if (isset($_POST['transactBtn'])) {

    // Dynamic data
    $clientId = $_POST['clientId'];
    $serviceId = $_POST['selectedService'];
    $servicePrice = $_POST['servicePrice'];

    //Transaction Information
    $serviceDate = $_POST['serviceDate'];
    $requestingFor = $_POST['requestingFor'];
    $serviceInfo = $_POST['serviceInfo'];

    if ($requestingFor == "other") {
        $relationshipTo = $_POST['relationshipTo'];
    }

    //Requestor
    $clientName = $_POST['clientName'];
    $clientEmail = $_POST['clientEmail'];
    $clientPhone = $_POST['clientPhone'];
    $clientAddress = $_POST['clientAddress'];

    //Client
    $requestorFirstName = $_POST['requestorFirstName'];
    $requestorMiddleName = $_POST['requestorMiddleName'];
    $requestorLastName = $_POST['requestorLastName'];
    $requestorBirthday = $_POST['requestorBirthday'];
    $requestorAge = $_POST['requestorAge'];
    $requestorSex = $_POST['requestorSex'];
    $requestorAddress = $_POST['requestorAddress'];

    // Static data
    $status = "pending";

    //Generated ID
    $uniqueID = generateRandomID();
    $transactionID = date('md') . '-' . date('y') . $uniqueID;

    // Transaction check
    $trans_check = "SELECT * FROM transactions WHERE client_id = '$clientId' AND service_id = '$serviceId' AND status = 'pending' AND cancel_status = 0";
    $trans_res = mysqli_query($conn, $trans_check) or die(mysqli_error($conn));

    if (mysqli_num_rows($trans_res) > 4) {
        // Check if a transaction already exists.
        $message = "You are only allowed to have 5 pending transactions. Wait for the approval or of your initial requests or request to cancel you pending requests before you can create new request.";
        setcookie('data_err_message', $message, time() + 30, '/');
        setcookie('data_message_class', 'alert-danger', time() + 30, '/');
        header("Location: ../services.php");
        exit();
    } else {
        $trans_qry = "INSERT INTO transactions 
        (client_id, transaction_id, service_id, price, requestor_name, phone_number, email, address, trans_date, additional_info, requesting_for, relationship, client_fname, client_mname, client_lname, client_birthday, client_age, client_sex, client_address, status)
        VALUES
        ('$clientId', '$transactionID', $serviceId, '$servicePrice', '$clientName', '$clientPhone', '$clientEmail', '$clientAddress', '$serviceDate', '$serviceInfo', '$requestingFor', ";

        // Add relationshipTo in INSERT if applicable
        if ($requestingFor == "other") {
            $trans_qry .= "'$relationshipTo', ";
        } else {
            // Handle empty case or provide a default value
            $trans_qry .= "'other', ";
        }

        $trans_qry .= "'$requestorFirstName', '$requestorMiddleName', '$requestorLastName', '$requestorBirthday', '$requestorAge', '$requestorSex', '$requestorAddress', '$status')";

        $trans_sql = mysqli_query($conn, $trans_qry) or die(mysqli_error($conn));

        if ($trans_sql) {
            // Formatted number
            $formattedNumber = formatPhoneNumber($clientPhone);

            if ($clientPhone != NULL || $clientPhone != "") {

                $recipientPhone = $formattedNumber;
                $message = "
                    Good Day  " . $clientName . ",<br>
                    You requested a service with transaction number " . $transactionID . ". You cannot cancel this request once it has been approved. Thank you!
                    ";
                // sendSMS($recipientPhone, $message);
            }

            // If there is email
            if ($clientEmail != NULL || $clientEmail != "") {
                $userEmail = $clientEmail;
                $mailSubject = "Transaction Request Update";
                $mailBody = "
                    <h3>Hello  " . $clientName . ",</h3>
                    <p>
                    You requested a service with transaction number <b>" . $transactionID . "</b>. You cannot cancel this request once it has been approved. Thank you!</p>
                    <br>
                    <p>Thank you!</p>
                    <br>
                    <p>Regards,</p>
                    <p>St. Francis of Assisi Parish Church</p>
                    ";
                mailMessage($mailSubject, $mailBody, $userEmail);
            }

            $message = "Reservation request success! Email and/or SMS has been sent for reference.";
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
