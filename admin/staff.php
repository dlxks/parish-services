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
            <h3 class="fw-bolder py-2">Staff</h3>
        </div>
        <!-- End Page Header -->

        <!-- Div Starter -->
        <?php include("include/divider.php"); ?>
        <!-- End Div Starter -->

        <!-- Alert Banner -->
        <?php include("include/alert_banner.php"); ?>

        <div>
            <div class="p-3 my-3 container table-responsive shadow">
                <div class="p-3 d-flex justify-content-end">
                    <button type="button" class="btn btn-success rounded-pill" data-bs-toggle="modal" data-bs-target="#addStaff">
                        Add Staff
                    </button>
                </div>

                <table class="table table-striped my-3" id="dataTableHover">
                    <thead>
                        <tr>
                            <th class="text-center">Staff ID</th>
                            <th>Name</th>
                            <th>Phone Number</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = "SELECT * FROM staffs";
                        $result = mysqli_query($conn, $stmt);

                        // Display the records 
                        while ($row = mysqli_fetch_assoc($result)) {
                            // display table row
                            $id = $row['id'];
                        ?>
                            <tr>
                                <td><?= $row['id']; ?></td>
                                <td><?= $row['name']; ?></td>
                                <td><?= $row['phone_number']; ?></td>
                                <td><?= $row['email']; ?></td>
                                <td><?= $row['role']; ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#editStaff<?= $id; ?>"><i class="bi bi-eye-fill"></i></button>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#removeStaff<?= $id; ?>"><i class="bi bi-trash3-fill"></i></button>
                                    <?php include("modals/modify_staff_modal.php"); ?>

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

    <!-- JS Imports -->
    <?php include("modals/add_staff_modal.php"); ?>
    <?php include("include/foot.php"); ?>

    <!-- Live Search -->
    <script>
        $(document).ready(function() {
            // disable submit button until all required fields are filled
            $('#addStaffForm input[type="submit"]').prop("disabled", true);
            $("#addStaffForm input[required]").keyup(function() {
                var empty = false;
                $("form input[required]").each(function() {
                    if ($(this).val() == "") {
                        empty = true;
                    }
                });
                if (empty) {
                    $('#addStaffForm input[type="submit"]').prop("disabled", true);
                } else {
                    $('#addStaffForm input[type="submit"]').prop("disabled", false);
                }
            });

            // assign automatic password
            $("#staff_id, #staff_phone").on("input", function() {
                var value1 = $('#staff_id').val();
                var value2 = $('#staff_phone').val();
                $('#staff_password').val(value1 + value2);
                $('#password_message').html('Password is automatically generated. The password is Staff ID + PhoneNumber}').css('color', 'green');
            });
        });
    </script>
</body>

</html>