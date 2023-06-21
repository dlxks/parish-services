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

            <nav class="navbar navbar-expand-xl navbar-light bg-light shadow-sm">
                <div class="container-fluid">
                    <!-- <a class="navbar-brand" href="index.php"><img src="assets/images/parish-logo.png" alt="Parish Logo" class="w-25"></a> -->
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#pageControlsNav" aria-controls="pageControlsNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="pageControlsNav">
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-events-tab" data-bs-toggle="pill" data-bs-target="#pills-events" type="button" role="tab" aria-controls="pills-events" aria-selected="true">
                                    Events
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-services-tab" data-bs-toggle="pill" data-bs-target="#pills-services" type="button" role="tab" aria-controls="pills-services" aria-selected="false">
                                    Services
                                </button>
                            </li>
                        </ul>
                    </div>

                    <!-- Start Profile Nav -->
                    <div class="nav-item dropdown">

                        <!-- Profile icon -->

                        <a href="events.php" class="btn btn-success rounded-pill">Reserve Event</a>
                        <a href="services.php" class="btn btn-warning rounded-pill">Find Services</a>
                    </div>
                    <!-- End Profile Nav -->

                </div>
            </nav>

            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-events" role="tabpanel" aria-labelledby="pills-events-tab">
                    <div class="table-responsive">
                        <table class="table my-3" id="transactionTable1">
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
                <div class="tab-pane fade" id="pills-services" role="tabpanel" aria-labelledby="pills-services-tab">
                    <div class="table-responsive ">
                        <table class="table my-3" id="transactionTable2">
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


        </section>
        <!-- END MAIN CONTENT -->
    </div>

    <?php include("include/footer.php"); ?>
    <!-- JS Imports -->
    <?php include("include/foot.php"); ?>
</body>

</html>