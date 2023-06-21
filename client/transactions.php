<!DOCTYPE html>
<html lang="en">
<?php
include('../config.php');

// Check session
include('include/session_check.php');
include('include/fetch.php');

// Get active user
$id = $_SESSION['user_id'];
$stmt = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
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
            <h3 class="fw-bolder">Transactions</h3>
        </div>
        <!-- End Page Header -->

        <!-- Div Starter -->
        <?php include("include/divider.php"); ?>
        <!-- End Div Starter -->

        <!-- MAIN CONTENT -->
        <section class="contact-section section-padding">

            <h2 class="text-center mb-4">See your current transactions here!</h2>

            <div class="container">
                <div class="row">
                    <!-- Find -->
                    <div class="col-md-4">
                        <div class="mb-2">
                            <div class="py-5 px-3 bg-white shadow rounded">
                                <h6>Find Transaction Here</h6>
                                <form action="find_actions.php" method="POST" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <div class="input-group input-group mb-3">
                                            <input type="text" class="form-control" name="transaction_find" placeholder="Enter Transaction Number" aria-label="Transaction Number" required aria-describedby="inputGroup-sizing">
                                            <button type="submit" class="btn btn-success">Find</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Data -->
                    <div class="col-md-8">
                        <div>
                            <!-- Events -->
                            <div class="row">
                                <div class="p-2 mb-3 bg-white shadow rounded">
                                    <div class="px-4 py-2 site-header">
                                        <h6 class="text-white">Events</h6>
                                    </div>
                                    <div class="table table-responsive">
                                        <table class="table my-3">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">Transaction No.</th>
                                                    <th>Event</th>
                                                    <th>Rate/Price</th>
                                                    <th>Date</th>
                                                    <th>Duration</th>
                                                    <th>Status</th>
                                                    <th class="text-center">*</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $event_stmt = "SELECT ev.id AS ev_id, ev.event_name AS event_name, ev.price AS event_rates, rs.* FROM reservations AS rs INNER JOIN events AS ev ON rs.event_id = ev.id WHERE client_id = '$id'";
                                                $event_res = mysqli_query($conn, $event_stmt);

                                                // Display the records 
                                                while ($event_row = mysqli_fetch_assoc($event_res)) {
                                                    $event_id = $event_row['id'];
                                                ?>
                                                    <tr>
                                                        <td class="text-center"><?= $event_row['id']; ?></td>
                                                        <td><?= $event_row['event_name']; ?></td>
                                                        <td><?= $event_row['price']; ?></td>
                                                        <td><?= $event_row['event_date']; ?></td>
                                                        <td><?= $event_row['start_time']; ?> to <?= $event_row['end_time']; ?></td>
                                                        <td><?= $event_row['status']; ?></td>
                                                        <td>
                                                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#editEvent<?= $event_id; ?>"><i class="bi bi-eye-fill"></i> View</button>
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

                            <!-- Services -->
                            <div class="row">
                                <div class="p-2 bg-white shadow rounded">
                                    <div class="px-4 py-2 site-header">
                                        <h6 class="text-white">Services</h6>
                                    </div>
                                    <div class="table table-responsive">
                                        <table class="table my-3">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">Transaction No.</th>
                                                    <th>Service</th>
                                                    <th>Rate/Price</th>
                                                    <th>Claim Date</th>
                                                    <th>Status</th>
                                                    <th class="text-center">*</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $service_stmt = "SELECT se.id AS se_id, se.service_name AS service_name, se.price AS service_rate, tr.* FROM transactions AS tr INNER JOIN services AS se ON tr.service_id = se.id WHERE client_id ='$id'";
                                                $service_res = mysqli_query($conn, $service_stmt);

                                                // Display the records 
                                                while ($service_row = mysqli_fetch_assoc($service_res)) {
                                                    $service_id = $service_row['id'];
                                                ?>
                                                    <tr>
                                                        <td class="text-center"><?= $service_row['id']; ?></td>
                                                        <td><?= $service_row['service_name']; ?></td>
                                                        <td><?= $service_row['price']; ?></td>
                                                        <td><?= $service_row['trans_date']; ?></td>
                                                        <td><?= $service_row['status']; ?></td>
                                                        <td>
                                                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#editEvent<?= $service_id; ?>"><i class="bi bi-eye-fill"></i> View</button>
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
                        </div>
                    </div>

                </div>
            </div>

        </section>
        <!-- END MAIN CONTENT -->
    </div>

    <?php include("include/footer.php"); ?>
    <!-- JS Imports -->
    <?php include("include/foot.php"); ?>
    <script src="assets/js/datatable.js"></script>
</body>

</html>