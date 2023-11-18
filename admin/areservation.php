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

// Get reservation id
$data_id = $_GET['reservation_id'];
$data_stmt = mysqli_query($conn, "SELECT rs.*, ev.event_name, st.name as staff_name 
FROM reservations as rs
    LEFT JOIN events as ev
    ON rs.event_id = ev.id
    LEFT JOIN staffs as st
    ON rs.updated_by = st.id
WHERE rs.id = $data_id LIMIT 1
") or die(mysqli_error($conn));
$data_fetch = mysqli_fetch_assoc($data_stmt);

// Event date 
$eventDate = $data_fetch["event_date"];
$formattedDate = date("Y-m-d", strtotime($eventDate));

// Processing Date
$transDate = $data_fetch["trans_date"];
$formattedTransDate = date("Y-m-d", strtotime($transDate));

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
            <h5 class="fw-bolder py-2">Review Reservation</h5>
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
                    <div class="d-flex justify-content-between">
                        <h5>Transaction Number: <span class="text-primary"><?= $data_fetch['transaction_id']; ?></h5>
                        <a href="approved_transactions.php" class="rounded-pill link-secondary"><i class="bi bi-x-lg"></i></a>
                    </div>
                    <div>
                        <span class="text-secondary fw-bold">Approved By: </span>
                        <span class="text-secondary fst-italic"><?= $data_fetch['staff_name']; ?></span>
                    </div>

                    <form method="POST" action="actions/process_transaction.php" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="eventName" class="form-label">Service</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-info-square"></i> </span>
                                    <input type="text" class="form-control d-none" id="data_id" name="data_id" value="<?= $data_id; ?>" required readonly>
                                    <input type="text" class="form-control d-none" id="staff_id" name="staff_id" value="<?= $id ?>" required readonly>
                                    <input type="text" class="form-control d-none" id="transaction_id" name="transaction_id" value="<?= $data_fetch['transaction_id']; ?>" required readonly>
                                    <input type="text" class="form-control text-secondary" id="eventName" name="eventName" value="<?= $data_fetch['event_name']; ?>" required readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="toPay" class="form-label">To Pay (Php)</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-cash"></i> </span>
                                    <input type="number" class="form-control" id="toPay" name="toPay" value="<?= $data_fetch['price']; ?>" required>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="eventDate" class="form-label">Desired Schedule Date</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-calendar"></i> </span>
                                    <input type="date" class="form-control" id="eventDate" name="eventDate" value="<?= $formattedDate; ?>" required>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="startTime" class="form-label">Start Time</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-calendar"></i> </span>
                                    <input type="time" class="form-control" id="startTime" name="startTime" value="<?= $data_fetch['start_time']; ?>" required>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="endTime" class="form-label">End Time</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-calendar"></i> </span>
                                    <input type="time" class="form-control" id="endTime" name="endTime" value="<?= $data_fetch['end_time']; ?>" required>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label for="reservationInfo" class="form-label">Reservation Additional Information</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-info-circle"></i> </span>
                                    <textarea name="reservationInfo" id="reservationInfo" class="form-control"><?= $data_fetch['additional_info']; ?></textarea>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <h5>Client Information</h5>
                            </div>

                            <div class="col-md-12">
                                <label for="clientName" class="form-label">Requestor Name</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-person-circle"></i> </span>
                                    <input type="text" class="form-control text-secondary" id="clientName" name="clientName" value="<?= $data_fetch['client_name']; ?>" required readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="clientPhone" class="form-label">Contact Number</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-telephone"></i> </span>
                                    <input type="text" class="form-control" id="clientPhone" name="clientPhone" value="<?= $data_fetch['phone_number']; ?>" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="clientEmail" class="form-label">Email <span class="text-secondary">(optional)</span></label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-envelope-at"></i> </span>
                                    <input type="text" class="form-control" id="clientEmail" name="clientEmail" value="<?= $data_fetch['email']; ?>">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label for="clientAddress" class="form-label">Address</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-geo-alt"></i> </span>
                                    <textarea name="clientAddress" id="clientAddress" class="form-control" rows="5"><?= $data_fetch['address']; ?></textarea>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <h5>Remarks</h5>
                            </div>

                            <div class="col-md-6">
                                <label for="reservationRemarks" class="form-label">Instructions/Transaction Details
                                    <br><i><small class="text-danger">(Update all information needed before approving the transaction.)</small></i>
                                </label>
                                <div class="form-group input-group">
                                    <?php
                                    $visitationDate = date("F d, Y", strtotime($transDate));
                                    $toPayAmount = $data_fetch['price'];

                                    include('include/information_content.php');
                                    $formattedContent = htmlspecialchars_decode($remarksBody); // Convert HTML entities back to their original form
                                    ?>
                                    <textarea name="reservationRemarks" id="editor" class="form-control">
                                        <?= $formattedContent; ?>
                                    </textarea>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="processingDate" class="form-label">Processing Date</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-calendar"></i> </span>
                                    <input type="date" class="form-control" id="processingDate" name="processingDate" value="<?= $formattedTransDate; ?>" required>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="reservationStatus" class="form-label">Status</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-check-circle"></i> </span>
                                    <select id="reservationStatus" class="form-select" name="reservationStatus" required>
                                        <option disabled>Choose status...</option>
                                        <?php
                                        $sts_stmt = "SELECT * FROM status WHERE status_for = 'events' AND status != 'pending'";
                                        $sts_qry = mysqli_query($conn, $sts_stmt) or die(mysqli_error($conn));

                                        while ($sts_row = mysqli_fetch_assoc($sts_qry)) {
                                        ?>
                                            <option value="<?= $sts_row['status'] ?>" <?php if ($data_fetch['status'] === $sts_row['status']) echo "selected"; ?>><?= $sts_row['status'] ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-2 d-flex justify-content-end">
                            <a href="approved_transactions.php" class="btn btn-secondary rounded-pill "> <i class="bi bi-caret-left me-1"></i>Approved Transactions</a>
                            <input type="submit" class="btn btn-success rounded-pill ms-1" name="verify_reservation_btn" value="Verify">
                        </div>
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