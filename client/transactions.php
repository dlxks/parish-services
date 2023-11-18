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
            <h3 class="fw-bolder">Transactions</h3>
        </div>
        <!-- End Page Header -->

        <!-- Div Starter -->
        <?php include("include/divider.php"); ?>
        <!-- End Div Starter -->

        <!-- MAIN CONTENT -->
        <section class="contact-section section-padding">

            <h3 class="text-center mb-4">See your current transactions here!</h3>

            <div class="container">
                <div class="row gx-5">
                    <!-- Find -->
                    <div class="col col-md-4">
                        <div class="row mb-4">
                            <div class="py-5 px-3 bg-white shadow rounded">
                                <h6>Find Transaction Here</h6>
                                <form id="searchForm">
                                    <div class="form-group">
                                        <div class="input-group input-group mb-3">
                                            <input type="text" class="form-control" name="searchQuery" id="searchQuery" placeholder="Enter Transaction Number" aria-label="Transaction Number" required aria-describedby="inputGroup-sizing">
                                            <input type="text" class="form-control d-none" id="clientId" value="<?= $id; ?>" required readonly>
                                            <button type="submit" class="btn btn-success">Find</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="row mb-4 gy-2">
                            <!-- Buttons -->
                            <a href="events.php" class="btn new-btn2 rounded-pill">Make Reservation</a>
                            <a href="services.php" class="btn new-btn rounded-pill">Request Documents</a>
                        </div>
                    </div>

                    <!-- Data -->
                    <div class="col col-md-8">
                        <!-- Events -->
                        <div class="row">
                            <div class="p-2 mb-3 bg-white shadow rounded">
                                <div class="px-4 py-2 transaction-header">
                                    <h6 class="text-dark">Events</h6>
                                </div>
                                <div class="table table-responsive">
                                    <table class="table my-3">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Transaction No.</th>
                                                <th>Event</th>
                                                <th>Rate/Price</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th class="text-center">*</th>
                                            </tr>
                                        </thead>
                                        <tbody id="eventsSearchResults">
                                            <?php
                                            $event_stmt = "SELECT ev.id AS ev_id, ev.event_name AS event_name, ev.price AS event_rates, rs.* 
                                            FROM reservations AS rs 
                                                LEFT JOIN events AS ev 
                                                ON rs.event_id = ev.id 
                                                WHERE client_id = '$id'
                                                ORDER BY created_at DESC";
                                            $event_res = mysqli_query($conn, $event_stmt);

                                            // Display the records 
                                            while ($event_row = mysqli_fetch_assoc($event_res)) {
                                                $event_id = $event_row['id'];
                                            ?>
                                                <tr>
                                                    <td class="text-center"><?= $event_row['transaction_id']; ?></td>
                                                    <td><?= $event_row['event_name']; ?></td>
                                                    <td><?= $event_row['price']; ?></td>
                                                    <td><?= $event_row['event_date']; ?></td>
                                                    <td>
                                                        <?php
                                                        // Pending
                                                        if ($event_row['status'] === "pending") {
                                                        ?>
                                                            <span class="badge rounded-pill bg-warning fw-light text-uppercase"><?= $event_row['status']; ?></span>
                                                        <?php
                                                        }
                                                        // Approved
                                                        if ($event_row['status'] === "approved") {
                                                        ?>
                                                            <span class="badge rounded-pill bg-primary fw-light text-uppercase"><?= $event_row['status']; ?></span>
                                                        <?php
                                                        }
                                                        // Verified
                                                        if ($event_row['status'] === "verified") {
                                                        ?>
                                                            <span class="badge rounded-pill bg-success fw-light text-uppercase"><?= $event_row['status']; ?></span>
                                                        <?php
                                                        }
                                                        // Cancel request
                                                        if ($event_row['cancel_status'] === 1) {
                                                        ?>
                                                            <span class="badge rounded-pill bg-danger fw-light text-uppercase">Cancel Request</span>
                                                        <?php
                                                        }
                                                        // Cancelled
                                                        if ($event_row['status'] === "cancelled") {
                                                        ?>
                                                            <span class="badge rounded-pill bg-danger fw-light text-uppercase"><?= $event_row['status']; ?></span>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <a href="reservation.php?reservation_id=<?= $event_row['id']; ?>" class="btn btn-success btn-sm rounded-pill"><i class="bi bi-eye-fill"></i>View</a>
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
                                <div class="px-4 py-2 transaction-header">
                                    <h6 class="text-dark">Transactions</h6>
                                </div>
                                <div class="table table-responsive">
                                    <table class="table my-3">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Transaction No.</th>
                                                <th>Document Type</th>
                                                <th>Rate/Price</th>
                                                <th>Claim Date</th>
                                                <th>Status</th>
                                                <th class="text-center">*</th>
                                            </tr>
                                        </thead>
                                        <tbody id="servicesSearchResults">
                                            <?php
                                            $service_stmt = "SELECT se.id AS se_id, se.service_name AS service_name, se.price AS service_rate, tr.* 
                                                FROM transactions AS tr
                                                    INNER JOIN services AS se 
                                                    ON tr.service_id = se.id 
                                                    WHERE client_id ='$id'
                                                    ORDER BY created_at DESC";
                                            $service_res = mysqli_query($conn, $service_stmt);

                                            // Display the records 
                                            while ($service_row = mysqli_fetch_assoc($service_res)) {
                                                $service_id = $service_row['id'];
                                            ?>
                                                <tr>
                                                    <td class="text-center"><?= $service_row['transaction_id']; ?></td>
                                                    <td><?= $service_row['service_name']; ?></td>
                                                    <td><?= $service_row['price']; ?></td>
                                                    <td><?= $service_row['trans_date']; ?></td>
                                                    <td>
                                                        <?php
                                                        // Pending
                                                        if ($service_row['status'] === "pending") {
                                                        ?>
                                                            <span class="badge rounded-pill bg-warning fw-light text-uppercase"><?= $service_row['status']; ?></span>
                                                        <?php
                                                        }
                                                        // Approved
                                                        if ($service_row['status'] === "approved") {
                                                        ?>
                                                            <span class="badge rounded-pill bg-primary fw-light text-uppercase"><?= $service_row['status']; ?></span>
                                                        <?php
                                                        }
                                                        // Verified
                                                        if ($service_row['status'] === "verified") {
                                                        ?>
                                                            <span class="badge rounded-pill bg-success fw-light text-uppercase"><?= $service_row['status']; ?></span>
                                                        <?php
                                                        }
                                                        // Cancel request
                                                        if ($service_row['cancel_status'] === 1) {
                                                        ?>
                                                            <span class="badge rounded-pill bg-danger fw-light text-uppercase">Cancel Request</span>
                                                        <?php
                                                        }
                                                        // Cancelled
                                                        if ($service_row['status'] === "cancelled") {
                                                        ?>
                                                            <span class="badge rounded-pill bg-danger fw-light text-uppercase"><?= $service_row['status']; ?></span>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <a href="transaction.php?transaction_id=<?= $service_row['id']; ?>" class="btn btn-success btn-sm rounded-pill"><i class="bi bi-eye-fill"></i>View</a>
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

        </section>
        <!-- END MAIN CONTENT -->
    </div>

    <?php include("include/footer.php"); ?>
    <!-- JS Imports -->
    <?php include("include/foot.php"); ?>

    <script>
        $(document).ready(function() {
            // Save the initial content of the div elements
            var initialContent1 = $('#eventsSearchResults').html();
            var initialContent2 = $('#servicesSearchResults').html();

            $('#searchForm').submit(function(event) {
                event.preventDefault();

                var searchQuery = $('#searchQuery').val();
                var clientId = $('#clientId').val();

                $.ajax({
                    url: 'fetch/get_transactions.php',
                    type: 'POST',
                    data: {
                        query: searchQuery,
                        clientId: clientId
                    },
                    success: function(response) {
                        $('#eventsSearchResults').html(response.result1);
                        $('#servicesSearchResults').html(response.result2);
                    }
                });
            });

            // Handle search field changes
            $('#searchQuery').on('input', function() {
                var searchQuery = $(this).val();

                // Restore initial content if search field is empty
                if (searchQuery === '') {
                    $('#eventsSearchResults').html(initialContent1);
                    $('#servicesSearchResults').html(initialContent2);
                }
            });
        });
    </script>
</body>

</html>