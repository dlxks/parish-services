<?php
ob_start();
require_once("../../config.php");

if (isset($_GET['id'])) {
    $dataId = $_GET['id'];

    $query = "SELECT * FROM events WHERE id = '$dataId'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $eventPrice = $row['price'];
        $eventDesc = $row['event_desc'];
        $autoData = array('eventPrice' => $eventPrice, 'eventDesc' => $eventDesc);
        echo json_encode($autoData);
    } else {
        echo json_encode('No value found');
    }
}
