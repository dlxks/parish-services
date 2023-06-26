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
            <h3 class="fw-bolder">Services</h3>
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
                <form action="actions/event_reserve_action.php" method="POST" enctype="multipart/form-data">
                    <div class="row gx-5">
                        <!-- Find -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <h6 class="text-info">Choose a Service <span class="text-danger">*</span></h6>
                                <div class="form-group input-group">
                                    <span class="input-group-text"> <i class="bi bi-list-task"></i> </span>
                                    <select name="selectedService" class="form-select" id="selectedService" required>
                                        <option value="" readonly>Choose a Service</option>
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
                        <div class="col-md-8">
                            <!-- Addition Information -->
                            <div>
                                <h6 class="text-info">Reservation Information</h6>
                                <div class="mb-3">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="serviceDate" class="form-label">Desired Claim/Schedule Date <span class="text-danger">*</span></label>
                                            <div class="form-group input-group">
                                                <span class="input-group-text"> <i class="bi bi-calendar"></i> </span>
                                                <input type="date" name="serviceDate" id="serviceDate" class="form-control" required disabled>
                                            </div>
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
                                <h6 class="text-info">Client Information</h6>
                                <div class="row">
                                    <div class="col-md-12 mb-3">

                                        <label class="form-label" for="clientName">Full Name <span class="text-danger">*</span> <small class="text-secondary"><i>(First Name Middle Initial, Last Name)</i></small></label>
                                        <div class="form-group input-group">
                                            <span class="input-group-text"> <i class="bi bi-person"></i> </span>
                                            <input type="text" id="clientName" name="clientName" class="form-control" value="<?php if (isset($_POST['clientName'])) echo $_POST['clientName']; ?>" placeholder="Client Full Name" required disabled />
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

                                        <label class="form-label" for="phonenumber">Phone Number <span class="text-danger">*</span></label>
                                        <div class="form-group input-group">
                                            <span class="input-group-text"> <i class="bi bi-telephone"></i> </span>
                                            <input type="tel" id="clientPhone" name="clientPhone" placeholder="639123456789" pattern="[6]{1}[3]{1}[0-9]{10}" class="form-control" value="<?php if (isset($_POST['clientPhone'])) echo $_POST['clientPhone']; ?>" required disabled />
                                        </div>

                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="form-label" for="clientAddress">Full Address <span class="text-danger">*</span></label>
                                    <div class="form-group input-group">
                                        <span class="input-group-text"> <i class="bi bi-geo-alt"></i> </span>
                                        <textarea id="address" name="clientAddress" placeholder="Client's Current Address" class="form-control" value="<?php if (isset($_POST['clientAddress'])) echo $_POST['clientAddress']; ?>" required disabled></textarea>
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
                                        <input class="btn btn-success" type="submit" value="Make Transaction" name="reserveBtn" id="transactBtn" disabled />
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
        var select_box_element = document.querySelector('#selectedEvent');

        dselect(select_box_element, {
            search: true
        });

        $(document).ready(function() {
            // Auto data
            $('#selectedEvent').change(function() {
                var selectedData = $(this).val();

                if (selectedData !== "") {
                    $.ajax({
                        url: 'fetch/get_events_auto.php',
                        method: 'GET',
                        data: {
                            id: selectedData
                        },
                        success: function(autoData) {
                            var values = JSON.parse(autoData);
                            $('#eventPrice').val(values.eventPrice);
                            $('#eventDesc').val(values.eventDesc);

                            // Remove disabled attribute
                            $('input').prop('disabled', false);
                            $('textarea').prop('disabled', false);
                        },
                        error: function() {
                            $('#eventPrice').val('No data found');
                            $('#eventDesc').val('No data found');

                            // Add disabled attribute
                            $('input').prop('disabled', true);
                            $('textarea').prop('disabled', true);
                        }
                    });
                } else {
                    $('#eventPrice').val('');
                    $('#eventDesc').val('');

                    // Disable input
                    $('input').prop('disabled', true);
                    $('textarea').prop('disabled', true);
                }
            });

            // Reset button click event
            $('#resetBtn').click(function() {
                // Clear selected data
                $('#selectedEvent').val('');
                $('#eventPrice').val('');
                $('#eventDesc').val('');

                // Disable input
                $('input').prop('disabled', true);
                $('textarea').prop('disabled', true);
            });

            // Verify date and time
            $('#eventDate, #eventStartTime, #eventEndTime').change(function() {
                var selectedDate = $('#eventDate').val();
                var eventStartTime = $('#eventStartTime').val();
                var eventEndTime = $('#eventEndTime').val();

                if (selectedDate !== "" && eventStartTime !== "" && eventEndTime !== "") {
                    $.ajax({
                        url: 'fetch/get_verify_schedule.php',
                        method: 'GET',
                        data: {
                            selectedDate: selectedDate,
                            eventStartTime: eventStartTime,
                            eventEndTime: eventEndTime
                        },
                        success: function(response) {
                            var availability = JSON.parse(response).availability;

                            if (availability) {
                                // Schedule is available
                                $('#errMessage').text('');
                                $('input[type=submit]').prop('disabled', false);
                            } else {
                                // Schedule is not available
                                $('#errMessage').text('The selected time is not available.');
                                $('input[type=submit]').prop('disabled', true);
                            }
                        },
                        error: function() {
                            // Handle the error case
                            $('#errMessage').text('Error occurred while checking the schedule.');
                            $('input[type=submit]').prop('disabled', true);
                        }
                    });
                } else {
                    // $('#errMessage').attr('hidden', true);
                    $('#errMessage').text('');
                }
            });

        });
    </script>
</body>

</html>