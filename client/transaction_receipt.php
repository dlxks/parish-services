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

// Get reservation id
$data_id = $_GET['data_id'];
$data_stmt = mysqli_query($conn, "SELECT rs.*, ev.event_name 
FROM reservations as rs
    LEFT JOIN events as ev
    ON rs.event_id = ev.id
WHERE rs.id = $data_id LIMIT 1
") or die(mysqli_error($conn));
$data_fetch = mysqli_fetch_assoc($data_stmt);

$eventDate = $data_fetch["event_date"];
$formattedDate = date("Y-m-d", strtotime($eventDate));

$transDate = $data_fetch["trans_date"];
$formattedTransDate = date("F d, Y (l)", strtotime($transDate));

?>

<!-- HTML Head -->
<?php include("include/head.php"); ?>
<style>
    @media print {

        #print,
        #back-button {
            display: none;
        }
    }

    @media print {

        #PrintButton,
        #back-button {
            display: none;
        }
    }

    @page {
        margin: 0;
        /* this affects the margin in the printer settings */
    }
</style>

<body>
    <!-- Header -->
    <?php include("include/header.php"); ?>

    <!-- Main Section -->
    <div class="container pb-5">

        <!-- Div Starter -->
        <?php include("include/divider.php"); ?>
        <!-- End Div Starter -->

        <!-- Alert Banner -->
        <?php include("include/alert_banner.php"); ?>

        <div>

            <div class="p-3 my-3 container shadow">
                <div class="row g-3 my-2">
                    <div>
                        <div class="d-flex justify-content-between">
                            <div>
                                <span class="fs-5">
                                    Transaction No: <span class="text-primary fw-bold"><?= $data_fetch['transaction_id']; ?>
                                    </span>
                                </span>
                                <small class="badge rounded-pill text-success fw-light text-uppercase position-absolute"><?= $data_fetch['status']; ?></small>
                            </div>
                        </div>
                        <div>
                            <i class="text-danger">You cannot cancel your request/reservation once transaction is already approved.</i>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <h5>Client Information</h5>
                    </div>

                    <div class="col-12">
                        <label for="clientName" class="form-label">Client Name: </label>
                        <?= $data_fetch['client_name']; ?>
                    </div>

                    <div class="col-6">
                        <label for="clientPhone" class="form-label">Contact Number: </label>
                        <?= $data_fetch['phone_number']; ?>
                    </div>

                    <div class="col-6">
                        <label for="clientEmail" class="form-label">Email:</label>
                        <?= $data_fetch['email']; ?>
                    </div>

                    <div class="col-12">
                        <label for="clientAddress" class="form-label">Address: </label>
                        <?= $data_fetch['address']; ?>
                    </div>

                    <div class="d-flex justify-content-between">
                        <h5>Details</h5>
                    </div>

                    <div class="col-12">
                        <label for="eventName" class="form-label">Event: </label>
                        <?= $data_fetch['event_name']; ?>
                    </div>

                    <div class="col-4">
                        <label for="eventDate" class="form-label"> Schedule Date</label>
                        <div class="form-group input-group">
                            <input type="date" class="form-control" id="eventDate" name="eventDate" value="<?= $formattedDate; ?>" required readonly>
                        </div>
                    </div>

                    <div class="col-4">
                        <label for="startTime" class="form-label">Start Time</label>
                        <div class="form-group input-group">
                            <input type="time" class="form-control" id="startTime" name="startTime" value="<?= $data_fetch['start_time']; ?>" required readonly>
                        </div>
                    </div>

                    <div class="col-4">
                        <label for="endTime" class="form-label">End Time</label>
                        <div class="form-group input-group">
                            <input type="time" class="form-control" id="endTime" name="endTime" value="<?= $data_fetch['end_time']; ?>" required readonly>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label for="reservationInfo" class="form-label">Reservation Additional Information</label>
                        <div class="form-group input-group">
                            <span class="input-group-text"> <i class="bi bi-info-circle"></i> </span>
                            <textarea name="reservationInfo" id="reservationInfo" class="form-control" required readonly><?= $data_fetch['additional_info']; ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="row g-3 my-2">
                    <div class="mt-4 pt-2 d-flex justify-content-end">

                        <a href="transaction.php?transaction_id=<?= $data_id; ?>" class="btn btn-secondary rounded-pill me-1" id="back-button"> <i class="bi bi-caret-left me-1"></i>Back to Transactions</a>
                        <button id="PrintButton" onclick="PrintPage()" class="btn btn-success rounded-pill">Save <i class="bi bi-printer"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Imports -->
    <?php include("include/foot.php"); ?>

    <script type="text/javascript">
        function PrintPage() {
            window.print();
        }
    </script>
</body>

</html>