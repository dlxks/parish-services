<!DOCTYPE html>
<html lang="en">
<?php
require_once('../config.php');

// Check session
require_once('include/session_check.php');

// Get active user
$id = $_SESSION['staff_id'];
$stmt = mysqli_query($conn, "SELECT * FROM staffs WHERE id = $id");
$fetch = mysqli_fetch_assoc($stmt);

// Parish Information fetch
$parish_stmt = "SELECT * FROM parish_info LIMIT 1";
$parish_qry = mysqli_query($conn, $parish_stmt) or die(mysqli_error($conn));
$fetch_parish_info = mysqli_fetch_assoc($parish_qry);


// Prepare the data for display
$content = $fetch_parish_info['description'];
$formattedContent = htmlspecialchars_decode($content); // Convert HTML entities back to their original form

// New image path
$logo_path = $fetch_parish_info["logo"];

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
            <h3 class="fw-bolder">Dashboard</h3>
        </div>
        <!-- End Page Header -->

        <!-- Div Starter -->
        <?php include("include/divider.php"); ?>
        <!-- End Div Starter -->

        <div class="p-3 my-3 container">
            <div class="row">

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Pending Transactions
                                    </div>
                                    <div class="row no-gutters align-items-center">
                                        <div class="col-auto">
                                            <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                                <?= $totalPending; ?>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="mr-2">
                                                <a href="pending_transactions.php" class="text-xs">Show more <i class="bi bi-caret-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-auto">
                                    <h3 class="bi bi-file-earmark-plus text-primary"></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Approved Transactions
                                    </div>
                                    <div class="row no-gutters align-items-center">
                                        <div class="col-auto">
                                            <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                                <?= $totalApproved; ?>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="mr-2">
                                                <a href="approved_transactions.php" class="text-xs">Show more <i class="bi bi-caret-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-auto">
                                    <h3 class="bi bi-file-earmark-check text-success"></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Verified Transactions
                                    </div>
                                    <div class="row no-gutters align-items-center">
                                        <div class="col-auto">
                                            <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                                <?= $totalVerified; ?>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="mr-2">
                                                <a href="verified_transactions.php" class="text-xs">Show more <i class="bi bi-caret-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-auto">
                                    <h3 class="bi bi-patch-check text-info"></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-0 shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                        Cancelled Transactions
                                    </div>
                                    <div class="row no-gutters align-items-center">
                                        <div class="col-auto">
                                            <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                                <?= $totalCancelled; ?>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="mr-2">
                                                <a href="cancelled_transactions.php" class="text-xs">Show more <i class="bi bi-caret-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-auto">
                                    <h3 class="bi bi-x-circle text-danger"></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="card shadow">
                    <div class="card-header site-header">
                        <h5 class="fw-bold">
                            About Us
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- <canvas id="myChart"></canvas> -->
                        <div class="row">
                            <div class="col-md-4">
                                <img src="<?= $logo_path; ?>" class="img-fluid rounded w-100">
                            </div>
                            <div class="col-md-8">
                                <h3 class=""><?= $fetch_parish_info['name']; ?></h3>
                                <?= $formattedContent; ?>

                                <h6>Contact Information</h6>
                                <div class="ps-3 text-secondary">
                                    <span class="d-block">
                                        <?= $fetch_parish_info['contact_no']; ?>
                                    </span>
                                    <span class="d-block">
                                        <?= $fetch_parish_info['email']; ?>
                                    </span>
                                    <span class="d-block">
                                        <?= $fetch_parish_info['address']; ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer site-header">
                        <!--  -->
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- JS Imports -->
    <?php include("include/foot.php"); ?>
</body>

</html>