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
            <h3 class="fw-bolder py-2">Cancellation Requests</h3>
        </div>
        <!-- End Page Header -->

        <!-- Div Starter -->
        <?php include("include/divider.php"); ?>
        <!-- End Div Starter -->

        <!-- Alert Banner -->
        <?php include("include/alert_banner.php"); ?>

        <div class="row">
            <div class="col-lg-6 py-4">
                <div class="py-2 w-100 bg-secondary rounded-top">
                    <h4 class="text-center text-white fw-light">Reservations</h4>
                </div>
                <div class="p-3 table-responsive shadow">
                    <table class="table table-striped my-3" id="pendingReservationsTable">
                        <thead>
                            <tr>
                                <th class="text-center">Transaction ID</th>
                                <th>Event</th>
                                <th>Requestor Name</th>
                                <th>To Pay</th>
                                <th>Contact Number</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>Event Date</th>
                                <th>Status</th>
                                <th>Transaction Created</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = "SELECT rs.*, ev.event_name FROM reservations AS rs
                            LEFT JOIN events AS ev 
                                ON rs.event_id = ev.id
                            WHERE cancel_status = 1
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
                                    <td><?= $row['price']; ?></td>
                                    <td><?= $row['phone_number']; ?></td>
                                    <td><?= $row['email']; ?></td>
                                    <td><?= $row['address']; ?></td>
                                    <td><?= $row['event_date']; ?></td>
                                    <td>
                                        <?php
                                        if ($row['cancel_status'] == 1) {
                                        ?>
                                            <span class="badge bg-danger fw-light text-uppercase">Cancel Request</span>
                                        <?php
                                        }
                                        ?>
                                    </td>
                                    <td><?= $row['created_at']; ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#cancelReservationModal<?= $id; ?>"><i class="bi bi-eye-fill"></i></button>
                                        <?php include("modals/reservation_cancel_modal.php"); ?>
                                    </td>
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
                    <h4 class="text-center text-white fw-light">Services</h4>
                </div>
                <div class="p-3 my-3 table-responsive shadow">
                    <table class="table table-striped my-3" id="pendingTransactionsTable">
                        <thead>
                            <tr>
                                <th class="text-center">Transaction ID</th>
                                <th>Service</th>
                                <th>Requestor Name</th>
                                <th>To Pay</th>
                                <th>Contact Number</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>Transaction Date</th>
                                <th>Status</th>
                                <th>Transaction Created</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = "SELECT tr.*, sr.service_name FROM transactions AS tr
                            LEFT JOIN services AS sr 
                                ON tr.service_id = sr.id
                            WHERE cancel_status = 1
                        ";
                            $result = mysqli_query($conn, $stmt);

                            // Display the records 
                            while ($row = mysqli_fetch_assoc($result)) {
                                $id = $row['id'];
                            ?>
                                <tr>
                                    <td><?= $row['transaction_id']; ?></td>
                                    <td><?= $row['service_name']; ?></td>
                                    <td><?= $row['requestor_name']; ?></td>
                                    <td><?= $row['price']; ?></td>
                                    <td><?= $row['phone_number']; ?></td>
                                    <td><?= $row['email']; ?></td>
                                    <td><?= $row['address']; ?></td>
                                    <td><?= $row['trans_date']; ?></td>
                                    <td>
                                        <?php
                                        if ($row['cancel_status'] == 1) {
                                        ?>
                                            <span class="badge bg-danger fw-light text-uppercase">Cancel Request</span>
                                        <?php
                                        }
                                        ?>
                                    </td>
                                    <td><?= $row['created_at']; ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#cancelTransactionModal<?= $id; ?>"><i class="bi bi-eye-fill"></i></button>
                                        <?php include("modals/transaction_cancel_modal.php"); ?>
                                    </td>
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
            $('#pendingReservationsTable').DataTable({ // ID From dataTable 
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
                columnDefs: [{
                    targets: [4, 5, 6, 7, 9], // Define the column indexes you want to hide on load
                    visible: false
                }],
                dom: 'Bf<t>lp',
                colVis: {
                    buttonText: 'Column Visibility',
                    overlayFade: 0,
                    align: 'right'
                },
                order: [
                    [9, 'desc']
                ]
            });

            $('#pendingTransactionsTable').DataTable({ // ID From dataTable 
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
                columnDefs: [{
                    targets: [4, 5, 6, 7, 9], // Define the column indexes you want to hide on load
                    visible: false
                }],
                dom: 'Bf<t>lp',
                colVis: {
                    buttonText: 'Column Visibility',
                    overlayFade: 0,
                    align: 'right'
                },
                order: [
                    [9, 'desc']
                ]
            });
        </script>
</body>

</html>