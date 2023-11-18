<?php
ob_start();
require_once("../../config.php");

if (isset($_GET['id'])) {
    $dataId = $_GET['id'];

    $query = "SELECT * FROM users WHERE id = '$dataId'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $clientFname = $row['first_name'];
        $clientMname = $row['middle_name'];
        $clientLname = $row['last_name'];
        $clientAddress = $row['address'];
        $clientPhone = $row['phone_number'];
        $clientEmail = $row['email'];

        $clientData = array('clientFname' => $clientFname, 'clientMname' => $clientMname, 'clientLname' => $clientLname, 'clientAddress' => $clientAddress, 'clientPhone' => $clientPhone, 'clientEmail' => $clientEmail);
        echo json_encode($clientData);
    } else {
        echo json_encode('No value found');
    }
}
