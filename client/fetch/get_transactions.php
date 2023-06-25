<?php
ob_start();

require_once("../../config.php");

// Retrieve the search query from the Ajax request
$query = $_POST['query'];
$clientId = $_POST['clientId'];

// Perform the search query on the first table
$table1 = 'reservations'; // Replace with the name of the first table
$column1 = 'transaction_id'; // Replace with the name of the column in the first table

$sql1 = "SELECT ev.id AS ev_id, ev.event_name AS event_name, ev.price AS event_rates, rs.* FROM reservations AS rs INNER JOIN events AS ev ON rs.event_id = ev.id WHERE client_id = '$clientId' AND $column1 = '$query'";
$result1 = mysqli_query($conn, $sql1);

// Perform the search query on the second table
$table2 = 'transactions'; // Replace with the name of the second table
$column2 = 'transaction_id'; // Replace with the name of the column in the second table

$sql2 = "SELECT se.id AS se_id, se.service_name AS service_name, se.price AS service_rate, tr.* FROM transactions AS tr INNER JOIN services AS se ON tr.service_id = se.id WHERE client_id ='$clientId' AND $column2 = '$query'";
$result2 = mysqli_query($conn, $sql2);

// Prepare the response data
$response = array(
    'result1' => '',
    'result2' => ''
);

// Process the results for the first table
if (mysqli_num_rows($result1) > 0) {
    while ($event_row = mysqli_fetch_assoc($result1)) {
        $response['result1'] .= '<tr>
        <td class="text-center">' . $event_row['transaction_id'] . '</td>
        <td>' . $event_row['event_name'] . '</td>
        <td>' . $event_row['price'] . '</td>
        <td>' . $event_row['event_date'] . '</td>
        <td>' . $event_row['start_time'] . ' to ' . $event_row['end_time'] . '</td>
        <td>' . $event_row['status'] . '</td>
        <td>
            <button type="button" class="btn btn-sm btn-success rounded-pill" data-bs-toggle="modal" data-bs-target="#editEvent' . $event_row['id'] . '"><i class="bi bi-eye-fill"></i> View</button>
        </td>
    </tr>';
        // Add more HTML markup as needed
    }
} else {
    $response['result1'] .= '<td colspan="7" class="text-danger text-center fw-bolder">No events found with this transaction number</td>';
}

// Process the results for the second table
if (mysqli_num_rows($result2) > 0) {
    while ($service_row = mysqli_fetch_assoc($result2)) {
        $response['result2'] .= '<tr>
        <td class="text-center"> ' . $service_row['transaction_id'] . '</td>
        <td>' . $service_row["service_name"] . '</td>
        <td>' . $service_row['price'] . '</td>
        <td>' . $service_row['trans_date'] . '</td>
        <td>' . $service_row['status'] . '</td>
        <td>
            <button type="button" class="btn btn-sm btn-success rounded-pill" data-bs-toggle="modal" data-bs-target="#editEvent' . $service_row["id"] . '<i class="bi bi-eye-fill"></i> View</button>
        </td>
    </tr>';
    }
} else {
    $response['result2'] .= '<td colspan="7" class="text-danger text-center fw-bolder">No transactions found with this transaction number</td>';
}

// Return the response as JSON data
header('Content-Type: application/json');
echo json_encode($response);
