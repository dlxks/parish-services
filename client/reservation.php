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
$data_id = $_GET['reservation_id'];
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

<body>
    <!-- Header -->
    <?php include("include/header.php"); ?>

    <!-- Main Section -->
    <div class="container pb-5">
        <!-- Navbar -->
        <?php include("include/navbar.php"); ?>

        <!-- Page Header -->
        <div class="page-header px-5 py-2 text-custom-darkgreen">
            <h5 class="fw-bolder py-2">View Reservation</h5>
        </div>
        <!-- End Page Header -->

        <!-- Div Starter -->
        <?php include("include/divider.php"); ?>
        <!-- End Div Starter -->

        <!-- Alert Banner -->
        <?php include("include/alert_banner.php"); ?>

        <div>

            <div class="p-3 my-3 container shadow">
                <div>
                    <div>
                        <div class="d-flex justify-content-between">
                            <div>
                                <span class="fs-5">
                                    Transaction No: <span class="text-primary fw-bold"><?= $data_fetch['transaction_id']; ?>
                                    </span>
                                </span>
                                <small class="badge rounded-pill bg-danger fw-light text-uppercase position-absolute"><?= $data_fetch['status']; ?></small>
                            </div>
                            <a href="transactions.php" class="rounded-pill link-secondary"><i class="bi bi-x-lg"></i></a>
                        </div>
                        <div>
                            <i class="text-danger">You cannot cancel your request/reservation once transaction is already approved.</i>
                        </div>
                    </div>
                    <form method="POST" action="actions/process_transaction.php" enctype="multipart/form-data">

                        <div class="d-flex justify-content-between">
                            <h5>Details</h5>
                        </div>
                        <div class="col-md-12 shadow p-4">
                            <?php
                            echo htmlspecialchars_decode($data_fetch['remarks']); // Convert HTML entities back to their original form
                            ?>
                        </div>
                        <div class="row g-3 my-2">

                            <div class="col-md-3">
                                <label for="eventName" class="form-label">Event</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-info-square"></i> </span>
                                    <input type="text" class="form-control d-none" id="data_id" name="data_id" value="<?= $data_id; ?>" required readonly>
                                    <input type="text" class="form-control d-none" id="transaction_id" name="transaction_id" value="<?= $data_fetch['transaction_id']; ?>" required readonly>
                                    <input type="text" class="form-control text-secondary" id="eventName" name="eventName" value="<?= $data_fetch['event_name']; ?>" required readonly>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="eventDate" class="form-label"> Schedule Date</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-calendar"></i> </span>
                                    <input type="date" class="form-control" id="eventDate" name="eventDate" value="<?= $formattedDate; ?>" required readonly>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="startTime" class="form-label">Start Time</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-calendar"></i> </span>
                                    <input type="time" class="form-control" id="startTime" name="startTime" value="<?= $data_fetch['start_time']; ?>" required readonly>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="endTime" class="form-label">End Time</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-calendar"></i> </span>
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

                            <div class="d-flex justify-content-between">
                                <h5>Client Information</h5>
                            </div>

                            <div class="col-md-12">
                                <label for="clientName" class="form-label">Client Name</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-person-circle"></i> </span>
                                    <input type="text" class="form-control text-secondary" id="clientName" name="clientName" value="<?= $data_fetch['client_name']; ?>" required readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="clientPhone" class="form-label">Contact Number</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-telephone"></i> </span>
                                    <input type="text" class="form-control" id="clientPhone" name="clientPhone" value="<?= $data_fetch['phone_number']; ?>" required readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="clientEmail" class="form-label">Email</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-envelope-at"></i> </span>
                                    <input type="text" class="form-control" id="clientEmail" name="clientEmail" value="<?= $data_fetch['email']; ?>">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label for="clientAddress" class="form-label">Address</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-geo-alt"></i> </span>
                                    <textarea name="clientAddress" id="clientAddress" class="form-control" rows="5" required readonly><?= $data_fetch['address']; ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-2 d-flex justify-content-end">

                            <a href="transactions.php" class="btn btn-secondary rounded-pill "> <i class="bi bi-caret-left me-1"></i>Back to Transactions</a>

                            <input type="submit" class="btn btn-danger rounded-pill ms-1" name="cancel_reservation" value="Cancel Request" <?php if ($data_fetch['status'] !== "pending" || $data_fetch['cancel_status'] != 0) {
                                                                                                                                                echo "disabled";
                                                                                                                                            } ?>>
                            <a href="reservation_receipt.php?data_id=<?= $data_id; ?>" class="btn btn-success rounded-pill ms-1" <?php if ($data_fetch['status'] !== "verified") {
                                                                                                                                        echo "style='display: none'";
                                                                                                                                    } ?>>View Receipt <i class="bi bi-receipt"></i></a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Imports -->
    <?php include("include/foot.php"); ?>
    <script>
        ClassicEditor
            .create(document.querySelector('#editor'), {
                toolbar: {
                    items: [
                        'undo',
                        'redo',
                        '|',
                        'heading',
                        '|',
                        'bold',
                        'italic',
                        'link',
                        'bulletedList',
                        'numberedList',
                        '|',
                        'indent',
                        'outdent',
                        '|',
                        'blockQuote',
                        'insertTable',
                    ],
                },
                width: '100%' // CSS unit (percent)
            })
            .catch(error => {
                console.error(error);
            });
    </script>
</body>

</html>