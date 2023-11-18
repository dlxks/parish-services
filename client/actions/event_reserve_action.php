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
                    // Formatted number
                    $formattedNumber = formatPhoneNumber($clientPhone);

                    if ($clientPhone != NULL || $clientPhone != "") {

                        $recipientPhone = $formattedNumber;
                        $message = "
                        Good Day  " . $clientName . ",<br>
                        You requested a reservation with transaction number " . $transactionID . ". You cannot cancel this reservation once it has been approved. Thank you!
                        ";
                        // sendSMS($recipientPhone, $message);

                        // If there is email
                        if ($clientEmail != NULL || $clientEmail != "") {
                            $userEmail = $clientEmail;
                            $mailSubject = "Transaction Request Update";
                            $mailBody = "
                            <h3>Hello  " . $clientName . ",</h3>
                            <p>
                            You requested a reservation with transaction number <b>" . $transactionID . "</b>. You cannot cancel this reservation once it has been approved. Thank you!</p>
                            <br>
                            <p>Thank you!</p>
                            <br>
                            <p>Regards,</p>
                            <p>St. Francis of Assisi Parish Church</p>
                            ";
                            mailMessage($mailSubject, $mailBody, $userEmail);
                        }
                    }

                    $message = "Reservation request success! Email and/or SMS has been sent for reference.";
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
