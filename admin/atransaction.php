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

// Get announcement id
$data_id = $_GET['transaction_id'];
$data_stmt = mysqli_query($conn, "SELECT tr.*, sr.service_name, st.name as staff_name 
FROM transactions as tr
    LEFT JOIN services as sr
    ON tr.service_id = sr.id
    LEFT JOIN staffs as st
    ON tr.updated_by = st.id
WHERE tr.id = $data_id LIMIT 1
") or die(mysqli_error($conn));
$data_fetch = mysqli_fetch_assoc($data_stmt);


$transDate = $data_fetch["trans_date"];
$formattedDate = date("Y-m-d", strtotime($transDate));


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
            <h5 class="fw-bolder py-2">Review Transaction</h5>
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
                            <div class="col-md-4">
                                <label for="serviceName" class="form-label">Service</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-info-square"></i> </span>
                                    <input type="text" class="form-control d-none" id="staff_id" name="staff_id" value="<?= $id ?>" required readonly>
                                    <input type="text" class="form-control d-none" id="data_id" name="data_id" value="<?= $data_id; ?>" required readonly>
                                    <input type="text" class="form-control d-none" id="transaction_id" name="transaction_id" value="<?= $data_fetch['transaction_id']; ?>" required readonly>
                                    <input type="text" class="form-control text-secondary" id="serviceName" name="serviceName" value="<?= $data_fetch['service_name']; ?>" required readonly>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="toPay" class="form-label">To Pay (Php)</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-cash"></i> </span>
                                    <input type="number" class="form-control" id="toPay" name="toPay" value="<?= $data_fetch['price']; ?>" required>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="transDate" class="form-label">Desired Transaction Date</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-calendar"></i> </span>
                                    <input type="date" class="form-control" id="transDate" name="transDate" value="<?= $formattedDate; ?>" required>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label for="transactionInfo" class="form-label">Reservation Additional Information</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-info-circle"></i> </span>
                                    <textarea name="transactionInfo" id="transactionInfo" class="form-control"><?= $data_fetch['additional_info']; ?></textarea>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <h5 class="text-info">Client Information</h5>
                            </div>

                            <div class="col-md-12">
                                <label for="clientName" class="form-label">Requestor Name</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-person-circle"></i> </span>
                                    <input type="text" class="form-control text-secondary" id="clientName" name="clientName" value="<?= $data_fetch['requestor_name']; ?>" required readonly>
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

                            <!-- Requesting Document For -->
                            <div>
                                <h6 class="text-info">Requestor Information</h6><small class="text-secondary"><i>Please fill out the information for whom you are requesting the document for.</i></small>
                                <div class="row mb-3">
                                    <div class="col-lg-4">
                                        <label class="form-label" for="">First Name <span class="text-danger">*</span></label>
                                        <div class="form-group input-group">
                                            <span class="input-group-text"> <i class="bi bi-info-circle"></i> </span>
                                            <input type="text" id="requestorFirstName" name="requestorFirstName" class="form-control" value="<?= $data_fetch['client_fname']; ?>" placeholder="First Name" required />
                                        </div>
                                    </div>


                                    <div class="col-lg-4">
                                        <label class="form-label" for="">Middle Name <span class="text-secondary">(optional)</span></label>
                                        <div class="form-group input-group">
                                            <span class="input-group-text"> <i class="bi bi-info-circle"></i> </span>
                                            <input type="" id="requestorMiddleName" name="requestorMiddleName" class="form-control" value="<?= $data_fetch['client_mname']; ?>" placeholder="Middle Name" required />
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <label class="form-label" for="">Last Name <span class="text-danger">*</span></label>
                                        <div class="form-group input-group">
                                            <span class="input-group-text"> <i class="bi bi-info-circle"></i> </span>
                                            <input type="text" id="requestorLastName" name="requestorLastName" class="form-control" value="<?= $data_fetch['client_lname']; ?>" placeholder="Last Name" required />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-lg-4">
                                    <label class="form-label" for="">Birthday <span class="text-danger">*</span></label>
                                    <div class="form-group input-group">
                                        <span class="input-group-text"> <i class="bi bi-calendar"></i> </span>
                                        <input type="date" id="requestorBirthday" name="requestorBirthday" class="form-control" value="<?= $data_fetch['client_birthday']; ?>" required />
                                    </div>
                                </div>


                                <div class="col-lg-4">
                                    <label class="form-label" for="">Age <span class="text-danger">*</span></label>
                                    <div class="form-group input-group">
                                        <span class="input-group-text"> <i class="bi bi-123"></i> </span>
                                        <input type="number" id="requestorAge" name="requestorAge" class="form-control" value="<?= $data_fetch['client_age']; ?>" placeholder="Age" required />
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <label class="form-label" for="">Sex <span class="text-danger">*</span></label>
                                    <div class="form-group input-group">
                                        <span class="input-group-text"> <i class="bi bi-info-circle"></i> </span>
                                        <input type="text" id="requestorSex" name="requestorSex" class="form-control" value="<?= $data_fetch['client_sex']; ?>" placeholder="Sex" required />
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="form-label" for="requestorAddress">Complete Address <span class="text-danger">*</span></label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-geo-alt"></i> </span>
                                    <textarea id="requestorAddress" name="requestorAddress" placeholder="Client's Current Address" class="form-control" required><?= $data_fetch['client_address']; ?></textarea>
                                </div>
                            </div>

                            <div class="row">
                                <small>
                                    <i><span class="text-danger">&#40; &#42; &#41; = Required fields.</span></i>
                                </small>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <h5>Remarks</h5>
                        </div>

                        <div class="col-md-8">
                            <label for="transactionRemarks" class="form-label">Instructions/Transaction Details</label>
                            <div class="form-group input-group">
                                <?php
                                $visitationDate = date("F d, Y", strtotime($transDate));
                                $toPayAmount  = $data_fetch['price'];;

                                include('include/information_content.php');
                                $formattedContent = htmlspecialchars_decode($data_fetch['remarks']); // Convert HTML entities back to their original form

                                ?>
                                <textarea name="transactionRemarks" id="editor" class="form-control">
                                    <?= $formattedContent; ?>
                                </textarea>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label for="transactionStatus" class="form-label">Status</label>
                            <div class="form-group input-group">
                                <span class="input-group-text"> <i class="bi bi-check-circle"></i> </span>
                                <select id="transactionStatus" class="form-select" name="transactionStatus" required>
                                    <option disabled>Choose status...</option>
                                    <?php
                                    $sts_stmt = "SELECT * FROM status WHERE status_for = 'transactions' AND status != 'pending'";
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
                    <input type="submit" class="btn btn-success rounded-pill ms-1" name="verify_transaction_btn" value="Verify">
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