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
    <div class="container pb-5">
        <!-- Navbar -->
        <?php include("include/navbar.php"); ?>

        <!-- Page Header -->
        <div class="page-header px-5 py-2 text-custom-darkgreen">
            <h3 class="fw-bolder">Welcome to St. Francis of Assisi Parish Church</h3>
        </div>
        <!-- End Page Header -->

        <!-- Div Starter -->
        <?php include("include/divider.php"); ?>
        <!-- End Div Starter -->

        <!-- MAIN CONTENT -->
        <section class="pricing-section section-padding" id="section_5">
            <div class="container-fluid">
                <div class="row">

                    <div class="col-lg-8 col-12 mx-auto">
                        <h3 class="text-center mb-4">Start your transactions here!</h3>
                    </div>

                    <div class="col-lg-6 col-12">
                        <div class="pricing-thumb">
                            <div class="d-flex">
                                <div>
                                    <h3>Events</h3>

                                    <p>Available events for reservation.</p>
                                </div>

                                <!-- <p class="pricing-tag ms-auto">Save up to <span>50%</span></h2> -->
                            </div>

                            <ul class="pricing-list mt-3">
                                <?php
                                $services_stmt = "SELECT * FROM events LIMIT 5";
                                $services_qry = mysqli_query($conn, $services_stmt) or die(mysqli_error($conn));

                                $services_res = mysqli_num_rows($services_qry);

                                if ($services_res > 0) {

                                    while ($services_row = mysqli_fetch_assoc($services_qry)) {
                                ?>
                                        <li class="pricing-list-item"><?= $services_row["event_name"]; ?></li>
                                <?php
                                    }
                                } else {
                                    echo "<li  class='pricing-list-item'>No available services</li>";
                                }
                                ?>
                            </ul>

                            <a class="link-fx-1 mt-4" href="events.php">
                                <span>Make Reservation</span>
                                <svg class="icon" viewBox="0 0 32 32" aria-hidden="true">
                                    <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="16" cy="16" r="15.5"></circle>
                                        <line x1="10" y1="18" x2="16" y2="12"></line>
                                        <line x1="16" y1="12" x2="22" y2="18"></line>
                                    </g>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-6 col-12 mt-4 mt-lg-0">
                        <div class="pricing-thumb">
                            <div class="d-flex">
                                <div>
                                    <h3>Request Document</h3>

                                    <p>What do you want to request?</p>
                                </div>
                            </div>

                            <ul class="pricing-list mt-3">
                                <?php
                                $services_stmt = "SELECT * FROM services LIMIT 5";
                                $services_qry = mysqli_query($conn, $services_stmt) or die(mysqli_error($conn));

                                $services_res = mysqli_num_rows($services_qry);

                                if ($services_res > 0) {

                                    while ($services_row = mysqli_fetch_assoc($services_qry)) {
                                ?>
                                        <li class="pricing-list-item"><?= $services_row["service_name"]; ?></li>
                                <?php
                                    }
                                } else {
                                    echo "<li  class='pricing-list-item'>No available services</li>";
                                }
                                ?>
                            </ul>

                            <a class="link-fx-1 mt-4" href="services.php">
                                <span>View More Documents</span>
                                <svg class="icon" viewBox="0 0 32 32" aria-hidden="true">
                                    <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="16" cy="16" r="15.5"></circle>
                                        <line x1="10" y1="18" x2="16" y2="12"></line>
                                        <line x1="16" y1="12" x2="22" y2="18"></line>
                                    </g>
                                </svg>
                            </a>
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
</body>

</html>