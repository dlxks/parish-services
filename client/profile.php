<!DOCTYPE html>
<html lang="en">
<?php
include('../config.php');

// Check session
include('include/session_check.php');
include('include/fetch.php');

// Get active user
$id = $_SESSION['user_id'];
$stmt = mysqli_query($conn, "SELECT * FROM users WHERE id = $id LIMIT 1");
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
            <h3 class="fw-bolder py-2">Profile Information</h3>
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
                    <div class="d-flex justify-content-end">
                        <a href="index.php" class="rounded-pill link-secondary"><i class="bi bi-x-lg"></i></a>
                    </div>
                    <div class="header-content">
                        <div class="container grid-2">
                            <div class="column-1">
                                <h1 class="header-title">
                                    <!-- <img src="../images/graduating-student.png" alt="" class="profile-pic"> -->
                                </h1>
                            </div>

                            <div class="column-2">
                                <h4>Details</h4>
                                <hr>
                                <table class="table table-borderless table-hover">
                                    <tr class="for-hover">
                                        <td>Full Name: </td>
                                        <td class="full_name"><?php echo $fetch['last_name'] . ', ' . $fetch['first_name'] . ' ' . $fetch['middle_name']; ?></td>
                                    </tr>
                                    <tr class="for-hover">
                                        <td>Contact Number: </td>
                                        <td><?php echo $fetch['phone_number']; ?></td>
                                    </tr>
                                    <tr class="for-hover">
                                        <td>Email: </td>
                                        <td><?php echo $fetch['email']; ?></td>
                                    </tr>
                                    <tr class="for-hover">
                                        <td>Current Address: </td>
                                        <td><?php echo $fetch['address']; ?></td>
                                    </tr>
                                </table>
                                <h4>Credentials</h4><span class="text-secondary font-xs">(Both email and phone-number can be used for login.)</span>
                                <hr>
                                <table class="table table-borderless">
                                    <tr class="for-hover">
                                        <td>Contact Number: </td>
                                        <td><?php echo $fetch['phone_number']; ?></td>
                                    </tr>
                                    <tr class="for-hover">
                                        <td>Email: </td>
                                        <td><?php echo $fetch['email']; ?></td>
                                    </tr>
                                    <tr class="for-hover">
                                        <td>Password:</td>
                                        <td>
                                            Contact the administrator if you forgot your password.
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" align="right">
                                            <a href="index.php" class="btn btn-secondary rounded-pill"> <i class="bi bi-caret-left me-1"></i>Return to Dashboard</a>
                                            <!-- Button trigger modal -->
                                            <button type="button" class="btn btn-success rounded-pill" data-bs-toggle="modal" data-bs-target="#updateProfile<?= $fetch['id']; ?>">
                                                Update Profile
                                            </button>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Modal Import -->
    <?php include("modals/profile_modal.php"); ?>
    <!-- Footer Import -->
    <?php include("include/footer.php"); ?>
    <!-- JS Imports -->
    <?php include("include/foot.php"); ?>

    <script>
        $(document).ready(function() {

            // check password length and confirmation
            $('#userPassword, #confirmPassword').on('keyup', function() {
                if ($('#userPassword').val() == "" && $('#confirmPassword').val() == "") {
                    $('form input[type="submit"]').prop('disabled', false);
                    $('#message').html('Passwords match.').css('display', 'none');
                } else if ($('#userPassword').val().length >= 8 || $('#confirmPassword').val().length >= 8) {
                    if ($('#userPassword').val() == $('#confirmPassword').val()) {
                        $('#message').html('Passwords match.').css('color', 'green');
                        $('form input[type="submit"]').prop('disabled', false);
                    } else {
                        $('#message').html('Passwords do not match.').css('color', 'red');
                        $('form input[type="submit"]').prop('disabled', true);
                    }
                } else {
                    $('#message').html('Password must be at least 8 characters long.').css('color', 'red');
                    $('form input[type="submit"]').prop('disabled', true);
                }
            });
        });
    </script>


</body>

</html>