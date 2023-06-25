<?php
ob_start();

require_once('../../config.php');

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

// ***************Update User****************
if (isset($_POST['reserveBtn'])) {

    // Dynamic data
    $clientId = $_POST['clientId'];
    $eventId = $_POST['selectedEvent'];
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

    echo $clientId;
}

ob_end_flush();
