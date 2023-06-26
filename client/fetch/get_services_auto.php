<?php
ob_start();
require_once("../../config.php");

if (isset($_GET['id'])) {
    $dataId = $_GET['id'];

    $query = "SELECT * FROM services WHERE id = '$dataId'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $servicePrice = $row['price'];
        $serviceDesc = $row['service_desc'];
        $autoData = array('servicePrice' => $servicePrice, 'serviceDesc' => $serviceDesc);
        echo json_encode($autoData);
    } else {
        echo json_encode('No value found');
    }
}
