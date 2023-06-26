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
            <h3 class="fw-bolder py-2">Pending Transactions</h3>
        </div>
        <!-- End Page Header -->

        <!-- Div Starter -->
        <?php include("include/divider.php"); ?>
        <!-- End Div Starter -->

        <!-- Alert Banner -->
        <?php include("include/alert_banner.php"); ?>

        <div>
            <div class="p-3 my-3 container table-responsive shadow">
                <div class="p-3 d-flex justify-content-end">
                    <button type="button" class="btn btn-success rounded-pill" data-bs-toggle="modal" data-bs-target="#addService">
                        Add Service
                    </button>
                </div>

                <table class="table table-striped my-3" id="pendingTransactionTable">
                    <thead>
                        <tr>
                            <th class="text-center">Transaction ID</th>
                            <th>Event</th>
                            <th>Client Name</th>
                            <th>Client Name</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = "SELECT rs.*, ev.event_name FROM reservations AS rs
                            LEFT JOIN events AS ev 
                                ON rs.event_id = ev.id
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
                                <td>
                                    <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#editService<?= $id; ?>"><i class="bi bi-eye-fill"></i></button>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#removeService<?= $id; ?>"><i class="bi bi-trash3-fill"></i></button>
                                    <?php include('modals/modify_service_modal.php'); ?>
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
        $('#pendingTransactionTable').DataTable({ // ID From dataTable 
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
            // columnDefs: [{
            //     targets: [2], // Define the column indexes you want to hide on load
            //     visible: false
            // }],
            dom: 'Bf<t>lp',
            colVis: {
                buttonText: 'Column Visibility',
                overlayFade: 0,
                align: 'right'
            }
        });
    </script>
</body>

</html>