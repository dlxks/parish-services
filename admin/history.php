<!DOCTYPE html>
<html lang="en">
<?php
include('../config.php');

// Check session
include('include/session_check.php');
include('include/admin_auth.php');

// Get active user
$id = $_SESSION['staff_id'];
$stmt = mysqli_query($conn, "SELECT * FROM staffs WHERE id = $id");
$fetch = mysqli_fetch_assoc($stmt);

?>

<!-- HTML Head -->
<?php include("include/head.php"); ?>

<body>
    <!-- Header -->
    <?php include("include/header.php"); ?>

    <!-- Main Section -->
    <div class="container-fluid pb-5">
        <!-- Navbar -->
        <?php include("include/navbar.php"); ?>

        <!-- Page Header -->
        <div class="page-header px-5 py-2 text-custom-darkgreen">
            <h3 class="fw-bolder py-2">Transactons History</h3>
        </div>
        <!-- End Page Header -->

        <!-- Div Starter -->
        <?php include("include/divider.php"); ?>
        <!-- End Div Starter -->

        <!-- Alert Banner -->
        <?php include("include/alert_banner.php"); ?>

        <div class="row">
            <div class="mt-2 d-flex justify-content-end">
                <table class="rounded-2">
                    <thead>
                        <tr>
                            <td class="text-uppercase fw-bold" colspan="2">Filter Data by Last Update:</td>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Start date:</td>
                            <td><input type="date" id="min" name="min" class="form-control form-control-sm"></td>
                        </tr>
                        <tr>
                            <td>End date:</td>
                            <td><input type="date" id="max" name="max" class="form-control form-control-sm"></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="col-lg-6 py-4">
                <div class="py-2 w-100 bg-secondary rounded-top">
                    <h4 class="text-center text-white fw-light">Reservations</h4>
                </div>
                <div class="p-3 table-responsive shadow">
                    <table class="table table-striped my-3" id="histroyReservationsTable">
                        <thead>
                            <tr>
                                <th class="text-center">Transaction ID</th>
                                <th>Event</th>
                                <th>Requestor Name</th>
                                <th>Created At</th>
                                <th>Updated At</th>
                                <th>Updated By</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = "SELECT rs.*, DATE_FORMAT(rs.event_date, '%Y-%m-%d') AS formatted_event_date, ev.event_name, st.name AS staff_name
                                FROM reservations AS rs
                                LEFT JOIN events AS ev 
                                ON rs.event_id = ev.id
                                LEFT JOIN staffs as st
                                ON rs.updated_by = st.id
                                ";

                            $result = mysqli_query($conn, $stmt);

                            // Display the records 
                            while ($row = mysqli_fetch_assoc($result)) {
                                $id = $row['id'];
                            ?>
                                <tr>
                                    <td><?= $row['transaction_id']; ?></td>
                                    <td><?= $row['event_name']; ?></td>
                                    <td><?= $row['client_name']; ?></td>
                                    <td>
                                        <?php

                                        $parsedDate = date("m/d/Y", strtotime($row['created_at']));
                                        echo $parsedDate;

                                        ?>

                                    </td>
                                    <td>
                                        <?php

                                        $parsedDate = date("m/d/Y", strtotime($row['updated_at']));
                                        echo $parsedDate;

                                        ?>

                                    </td>
                                    <td><?= $row['staff_name']; ?></td>
                                    <td><span class="badge bg-success fw-light text-uppercase"><?= $row['status']; ?></span></td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6 py-4">
                <div class="py-2 w-100 bg-secondary rounded-top">
                    <h4 class="text-center text-white fw-light">Requests</h4>
                </div>
                <div class="p-3 my-3 table-responsive shadow">
                    <table class="table table-striped my-3" id="histroyTransactionsTable">
                        <thead>
                            <tr>
                                <th class="text-center">Transaction ID</th>
                                <th>Event</th>
                                <th>Requestor Name</th>
                                <th>Created At</th>
                                <th>Updated At</th>
                                <th>Updated By</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = "SELECT tr.*, DATE_FORMAT(tr.trans_date, '%Y-%m-%d') AS formatted_event_date, sr.service_name, st.name AS staff_name
                            FROM transactions AS tr
                            LEFT JOIN services AS sr 
                            ON tr.service_id = sr.id
                            LEFT JOIN staffs as st
                            ON tr.updated_by = st.id";

                            $result = mysqli_query($conn, $stmt);

                            // Display the records 
                            while ($row = mysqli_fetch_assoc($result)) {
                                $id = $row['id'];
                            ?>
                                <tr>
                                    <td><?= $row['transaction_id']; ?></td>
                                    <td><?= $row['service_name']; ?></td>
                                    <td><?= $row['requestor_name']; ?></td>
                                    <td>
                                        <?php

                                        $parsedDate = date("m/d/Y", strtotime($row['created_at']));
                                        echo $parsedDate;

                                        ?>

                                    </td> 
                                    <td>
                                        <?php

                                        $parsedDate = date("m/d/Y", strtotime($row['updated_at']));
                                        echo $parsedDate;

                                        ?>

                                    </td>
                                    <td><?= $row['staff_name']; ?></td>
                                    <td><span class="badge bg-success fw-light text-uppercase"><?= $row['status']; ?></span></td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- JS Imports -->
        <?php include('modals/add_service_modal.php'); ?>
        <?php include('include/foot.php'); ?>

        <script>
            $(document).ready(function() {
                var reservationsTable = $('#histroyReservationsTable').DataTable({
                    buttons: [
                        'colvis',
                        {
                            extend: 'excelHtml5',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'pdfHtml5',
                            titleAttr: 'PDF',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                    ],
                    responsive: true,
                    dom: 'Bf<t>lp',
                    colVis: {
                        buttonText: 'Column Visibility',
                        overlayFade: 0,
                        align: 'right'
                    },
                    order: [
                        [4, 'desc']
                    ]
                });

                var transactionsTable = $('#histroyTransactionsTable').DataTable({
                    buttons: [
                        'colvis',
                        {
                            extend: 'excelHtml5',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'pdfHtml5',
                            titleAttr: 'PDF',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                    ],
                    responsive: true,
                    dom: 'Bf<t>lp',
                    colVis: {
                        buttonText: 'Column Visibility',
                        overlayFade: 0,
                        align: 'right'
                    },
                    order: [
                        [4, 'desc']
                    ]
                });

                // Custom filtering function for reservationsTable (Event Date)
                $.fn.dataTable.ext.search.push(
                    function(settings, data, dataIndex) {
                        var min = $('#min').val();
                        var max = $('#max').val();
                        var date = new Date(data[4]); // Assuming event_date column index is 7

                        // Get year, month, and day from the date object
                        var year = date.getFullYear();
                        var month = String(date.getMonth() + 1).padStart(2, '0'); // Months are zero-based
                        var day = String(date.getDate()).padStart(2, '0');

                        // Create the "Y-m-d" formatted date string
                        var formattedDate = year + '-' + month + '-' + day;

                        if ((min === '' || min <= formattedDate) && (max === '' || formattedDate <= max)) {
                            return true;
                        }
                        return false;
                    }
                );

                // Custom filtering function for transactionsTable (Transaction Date)
                $.fn.dataTable.ext.search.push(
                    function(settings, data, dataIndex) {
                        var min = $('#min').val();
                        var max = $('#max').val();
                        var date = new Date(data[7]); // Assuming event_date column index is 7

                        // Get year, month, and day from the date object
                        var year = date.getFullYear();
                        var month = String(date.getMonth() + 1).padStart(2, '0'); // Months are zero-based
                        var day = String(date.getDate()).padStart(2, '0');

                        // Create the "Y-m-d" formatted date string
                        var formattedDate = year + '-' + month + '-' + day;

                        // Format the dates to match the database format
                        var minDate = min ? min : '0000-00-00';
                        var maxDate = max ? max : '9999-12-31';

                        if ((min === '' || minDate <= formattedDate) && (max === '' || formattedDate <= maxDate)) {
                            return true;
                        }
                        return false;
                    }
                );

                // Apply the filtering based on the date inputs for both tables
                $('#min, #max').on('change', function() {
                    reservationsTable.draw();
                    transactionsTable.draw();
                });
            });
        </script>
</body>

</html>