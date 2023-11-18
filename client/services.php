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
            <h3 class="fw-bolder">Documents</h3>
        </div>
        <!-- End Page Header -->

        <!-- Div Starter -->
        <?php include("include/divider.php"); ?>
        <!-- Alert Banner -->
        <?php include("include/alert_banner.php"); ?>

        <!-- MAIN CONTENT -->
        <section class="contact-section section-padding">

            <h3 class="text-center mb-4">Start Your Transaction Here!</h3>

            <div class="container">
                <form action="actions/services_transact_action.php" method="POST" enctype="multipart/form-data">
                    <div class="row gx-5">
                        <!-- Find -->
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <h6 class="text-info">Choose a Document <span class="text-danger">*</span></h6>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-list-task"></i> </span>
                                    <select name="selectedService" class="form-select" id="selectedService" required>
                                        <option value="" readonly>Choose a Document</option>
                                        <?php
                                        $services_fetch = "SELECT * FROM services";
                                        $services_res = mysqli_query($conn, $services_fetch);

                                        foreach ($services_res as $services_row) {
                                        ?>
                                            <option value="<?= $services_row['id']; ?>"> <?= $services_row['service_name']; ?> </option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <small>
                                    <i><span class="text-danger">All fields are disabled unless an event is selected.</span></i>
                                </small>
                            </div>
                            <div class="mb-3">
                                <label for="servicePrice" class="form-label">Estimated Rate</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-cash"></i> </span>
                                    <input type="number" name="servicePrice" id="servicePrice" class="form-control" readonly>
                                </div>
                            </div>
                            <div class=" mb-3">
                                <label for="serviceDesc" class="form-label">Description</label>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-info"></i> </span>
                                    <textarea name="serviceDesc" id="serviceDesc" class="form-control" readonly></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Data -->
                        <div class="col-lg-8">
                            <!-- Additional Information -->
                            <div>
                                <h6 class="text-info">Transaction Information</h6>
                                <div class="mb-3">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="serviceDate" class="form-label">Desired Claim/Schedule Date <span class="text-danger">*</span></label>
                                            <div class="form-group input-group">
                                                <span class="input-group-text"> <i class="bi bi-calendar"></i> </span>
                                                <input type="date" name="serviceDate" id="serviceDate" class="form-control" required disabled>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="requestingFor" class="form-label">Requesting for <span class="text-danger">*</span></label>
                                            <div class="form-group input-group">
                                                <span class="input-group-text"> <i class="bi bi-list-task"></i> </span>
                                                <select name="requestingFor" class="form-select" id="requestingFor" required disabled>
                                                    <option value="">Requesting for who?</option>
                                                    <option value="myself">My Self</option>
                                                    <option value="other">Another Person</option>
                                                </select>
                                            </div>
                                            <small>
                                                <i><span class="text-danger">Are you requesting for yourself or for other person?.</span></i>
                                            </small>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="relationshipTo" class="form-label">Choose Relationship <span class="text-danger">*</span></label>
                                            <div class="form-group input-group">
                                                <span class="input-group-text"> <i class="bi bi-list-task"></i> </span>
                                                <select name="relationshipTo" class="form-select" id="relationshipTo" required disabled>
                                                    <option value="" readonly>Choose relationship...</option>
                                                    <option value="child">Child</option>
                                                    <option value="hu-wi">Husband/Wife</option>
                                                    <option value="mo-fa">Mother/Father</option>
                                                    <option value="guardian">Guardian</option>
                                                    <option value="rel-other">Other</option>

                                                </select>
                                            </div>
                                            <small>
                                                <i><span class="text-danger">If requesting for another person, choose the relationship for whom you are requesting for.</span></i>
                                            </small>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <small><span id="errMessage" class="text-danger"></span></small>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="serviceInfo" class="form-label">Additional Information</label>
                                    <div class="form-group input-group">
                                        <span class="input-group-text"> <i class="bi bi-info"></i> </span>
                                        <textarea name="serviceInfo" id="serviceInfo" class="form-control" disabled></textarea>
                                    </div>
                                </div>

                            </div>
                            <!-- Client Information -->
                            <div>

                                <div class="row">
                                    <small>
                                        <i><span class="text-danger">&#40; &#42; &#41; = Required fields.</span></i>
                                    </small>
                                </div>
                                <h6 class="text-info">Client Information</h6>
                                <div class="row">
                                    <div class="col-md-12 mb-3">

                                        <label class="form-label" for="clientName">Full Name <span class="text-danger">*</span> <small class="text-secondary"><i>(First Name Middle Initial, Last Name)</i></small></label>
                                        <div class="form-group input-group">
                                            <span class="input-group-text"> <i class="bi bi-person"></i> </span>
                                            <input type="text" id="clientName" name="clientName" class="form-control" value="<?php if (isset($_POST['clientName'])) echo $_POST['clientName']; ?>" placeholder="Requestor Full Name" required disabled />
                                            <input type="text" name="clientId" id="clientId" value="<?= $id; ?>" class="form-control" readonly hidden>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">

                                        <label class="form-label" for="clientEmail">Email <span class="text-secondary">(optional)</span></label>
                                        <div class="form-group input-group">
                                            <span class="input-group-text"> <i class="bi bi-envelope-at"></i> </span>
                                            <input type="email" id="clientEmail" name="clientEmail" placeholder="Email Address" class="form-control" value="<?php if (isset($_POST['clientEmail'])) echo $_POST['clientEmail']; ?>" disabled />
                                        </div>

                                    </div>
                                    <div class="col-md-6 mb-3">

                                        <label class="form-label" for="clientPhone">Phone Number <span class="text-danger">*</span></label>
                                        <div class="form-group input-group">
                                            <span class="input-group-text"> <i class="bi bi-telephone"></i> </span>
                                            <input type="tel" id="clientPhone" name="clientPhone" placeholder="639123456789" pattern="[6]{1}[3]{1}[0-9]{10}" class="form-control" value="<?php if (isset($_POST['clientPhone'])) echo $_POST['clientPhone']; ?>" required disabled />
                                        </div>

                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="form-label" for="clientAddress">Complete Address <span class="text-danger">*</span></label>
                                    <div class="form-group input-group">
                                        <span class="input-group-text"> <i class="bi bi-geo-alt"></i> </span>
                                        <textarea id="address" name="clientAddress" placeholder="Requestor's Current Address" class="form-control" value="<?php if (isset($_POST['clientAddress'])) echo $_POST['clientAddress']; ?>" required disabled></textarea>
                                    </div>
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
                                            <input type="text" id="requestorFirstName" name="requestorFirstName" class="form-control" value="<?php if (isset($_POST['requestorFirstName'])) echo $_POST['requestorFirstName']; ?>" placeholder="First Name" required disabled />
                                        </div>
                                    </div>


                                    <div class="col-lg-4">
                                        <label class="form-label" for="">Middle Name <span class="text-secondary">(optional)</span></label>
                                        <div class="form-group input-group">
                                            <span class="input-group-text"> <i class="bi bi-info-circle"></i> </span>
                                            <input type="text" id="requestorMiddleName" name="requestorMiddleName" class="form-control" value="<?php if (isset($_POST['requestorMiddleName'])) echo $_POST['requestorMiddleName']; ?>" placeholder="Middle Name" required disabled />
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <label class="form-label" for="">Last Name <span class="text-danger">*</span></label>
                                        <div class="form-group input-group">
                                            <span class="input-group-text"> <i class="bi bi-info-circle"></i> </span>
                                            <input type="text" id="requestorLastName" name="requestorLastName" class="form-control" value="<?php if (isset($_POST['requestorLastName'])) echo $_POST['requestorLastName']; ?>" placeholder="Last Name" required disabled />
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-lg-4">
                                        <label class="form-label" for="">Birthday <span class="text-danger">*</span></label>
                                        <div class="form-group input-group">
                                            <span class="input-group-text"> <i class="bi bi-calendar"></i> </span>
                                            <input type="date" id="requestorBirthday" name="requestorBirthday" class="form-control" value="<?php if (isset($_POST['requestortBirthday'])) echo $_POST['requestorBirthday']; ?>" required disabled />
                                        </div>
                                    </div>


                                    <div class="col-lg-4">
                                        <label class="form-label" for="">Age <span class="text-danger">*</span></label>
                                        <div class="form-group input-group">
                                            <span class="input-group-text"> <i class="bi bi-123"></i> </span>
                                            <input type="number" id="requestorAge" name="requestorAge" class="form-control" value="<?php if (isset($_POST['requestorAge'])) echo $_POST['requestorAge']; ?>" placeholder="Age" required disabled />
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <label class="form-label" for="">Sex <span class="text-danger">*</span></label>
                                        <div class="form-group input-group">
                                            <span class="input-group-text"> <i class="bi bi-info-circle"></i> </span>
                                            <select name="requestorSex" id="requestorSex" class="form-control" value="<?php if (isset($_POST['requestorSex'])) echo $_POST['requestorSex']; ?>" placeholder="Sex" required disabled>
                                                <option value="" readonly>Please choose</option>
                                                <option value="male">Male</option>
                                                <option value="female">Female</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="form-label" for="requestorAddress">Complete Address <span class="text-danger">*</span></label>
                                    <div class="form-group input-group">
                                        <span class="input-group-text"> <i class="bi bi-geo-alt"></i> </span>
                                        <textarea id="requestorAddress" name="requestorAddress" placeholder="Client's Current Address" class="form-control" value="<?php if (isset($_POST['requestorAddress'])) echo $_POST['requestorAddress']; ?>" required disabled></textarea>
                                    </div>
                                </div>

                                <div class="row">
                                    <small>
                                        <i><span class="text-danger">&#40; &#42; &#41; = Required fields.</span></i>
                                    </small>
                                </div>
                            </div>

                            <div class="mt-4 pt-2">
                                <div class="row d-flex flex-md-row-reverse gy-2">
                                    <div class="col-md-8 d-flex justify-content-end">
                                        <input type="reset" value="Clear Form" class="btn btn-warning me-1" id="resetBtn" disabled>
                                        <input class="btn btn-success" type="submit" value="Make Transaction" name="transactBtn" id="transactBtn" disabled />
                                    </div>
                                    <div class="col-md-4 d-flex justify-content-end justify-content-md-start">
                                        <a href="transactions.php" class="btn btn-danger"><i class="bi bi-caret-left"></i> Back to Transactions</a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

        </section>
        <!-- END MAIN CONTENT -->
    </div>

    <?php include("include/footer.php"); ?>
    <!-- JS Imports -->
    <?php include("include/foot.php"); ?>
    <script src="assets/js/dselect.js"></script>

    <script>
        var select_box_element = document.querySelector('#selectedService');

        dselect(select_box_element, {
            search: true
        });

        $(document).ready(function() {
            // Automatic data input when transaction selected
            $('#selectedService').change(function() {
                var selectedData = $(this).val();

                if (selectedData !== "") {
                    $.ajax({
                        url: 'fetch/get_services_auto.php',
                        method: 'GET',
                        data: {
                            id: selectedData
                        },
                        success: function(autoData) {
                            var values = JSON.parse(autoData);
                            $('#servicePrice').val(values.servicePrice);
                            $('#serviceDesc').val(values.serviceDesc);

                            // Remove disabled attribute
                            $('input').prop('disabled', false);
                            $('textarea').prop('disabled', false);
                            $('#requestingFor').prop('disabled', false);
                            $('#requestorSex').prop('disabled', false);
                        },
                        error: function() {
                            $('#servicePrice').val('No data found');
                            $('#serviceDesc').val('No data found');

                            // Add disabled attribute
                            $('input').prop('disabled', true);
                            $('textarea').prop('disabled', true);
                            $('#requestingFor').prop('disabled', true);
                            $('#requestorSex').prop('disabled', true);
                        }
                    });
                } else {
                    $('#servicePrice').val('');
                    $('#serviceDesc').val('');

                    // Disable input
                    $('input').prop('disabled', true);
                    $('textarea').prop('disabled', true);
                }
            });


            // Enable Choose Relationship when Other selected in Requesting For
            $('#requestingFor').change(function() {
                var selectedData = $(this).val();

                if (selectedData === "myself") {
                    // Disable relationshipTo and set its value to empty
                    $('#relationshipTo').prop('disabled', true).val('');

                    // Automatic fill out of client when for myself selected in Requesting for
                    $.ajax({
                        url: 'fetch/get_client_auto.php',
                        method: 'GET',
                        data: {
                            id: <?php echo $_SESSION['user_id']; ?>
                        },
                        success: function(clientData) {
                            var values = JSON.parse(clientData);

                            $('#requestorFirstName').val(values.clientFname);
                            $('#requestorMiddleName').val(values.clientMname);
                            $('#requestorLastName').val(values.clientLname);
                            $('#requestorAddress').val(values.clientAddress);
                        },
                        error: function() {
                            $('#requestorFirstName').val('');
                            $('#requestorMiddleName').val('');
                            $('#requestorLastName').val('');
                            $('#requestorAddress').val('');
                        }
                    });
                } else if (selectedData === "other") {
                    // Enable relationshipTo
                    $('#relationshipTo').prop('disabled', false);

                    // Set values to empty
                    $('#requestorFirstName').val('');
                    $('#requestorMiddleName').val('');
                    $('#requestorLastName').val('');
                    $('#requestorAddress').val('');
                    $('#requestorBirthday').val('');
                    $('#requestorAge').val('');
                    $('#requestorSex').val('');
                } else {
                    // Disable relationshipTo
                    $('#relationshipTo').prop('disabled', true);
                }
            });


            // Reset button click event
            $('#resetBtn').click(function() {
                // Clear selected data
                $('#selectedService').val('');
                $('#servicePrice').val('');
                $('#serviceDesc').val('');
                $('select').val('');
                $('input[type="text"]').val('');
                $('input[type="email"]').val('');
                $('input[type="tel"]').val('');
                $('input[type="date"]').val('');
                $('input[type="number"]').val('');
                $('textarea').val('');

                // Disable input
                $('input').prop('disabled', true);
                $('select').prop('disabled', true);
                $('textarea').prop('disabled', true);
                $('#requestingFor').prop('disabled', true);
            });

        });

        // Get the current date
        var currentDate = new Date().toISOString().split('T')[0];

        // Get the input element
        var serviceDateInput = document.getElementById('serviceDate');

        // Set the 'min' attribute to the current date
        serviceDateInput.min = currentDate;

        // Add an event listener to the input element to update the 'min' attribute if needed
        serviceDateInput.addEventListener('input', function() {
            if (this.value < currentDate) {
                this.value = currentDate;
            }
        });
    </script>
</body>

</html>