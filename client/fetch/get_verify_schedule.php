<?php
ob_start();
require_once("../../config.php");

if (isset($_GET['selectedDate']) && isset($_GET['eventStartTime']) && isset($_GET['eventEndTime'])) {
    $selectedDate = $_GET['selectedDate'];
    $eventStartTime = $_GET['eventStartTime'];
    $eventEndTime = $_GET['eventEndTime'];

    $query = "SELECT * FROM reservations WHERE event_date = '$selectedDate' AND (start_time BETWEEN '$eventStartTime' AND '$eventEndTime' OR end_time BETWEEN '$eventStartTime' AND '$eventEndTime')";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // Schedule is not available
        $verifiedSchedule = array('availability' => false);
        echo json_encode($verifiedSchedule);
    } else {
        // Schedule is available
        $verifiedSchedule = array('availability' => true);
        echo json_encode($verifiedSchedule);
    }
}
