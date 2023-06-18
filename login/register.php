<!DOCTYPE html>
<html lang="en">

<!-- Head Import -->
<?php

require_once('../include/head.php');
require_once('../config.php');
include("../include/fetch.php");

?>

<body>
    <?php require_once('../include/header.php') ?>
    <section>
        <div class="container">
            <div class="d-flex justify-content-center align-items-center py-5">
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow-2-strong card-registration">
                            <div class="card-body p-4 p-md-5">
                                <h3 class="">Register</h3>
                                <p>Please register/create account to make transactions. If you already have an account, go to <a href="index.php" class="link-primary">Sign In</a></p>

                                <!-- Alert Banner -->
                                <?php if (isset($_COOKIE['err_message'])) {
                                ?>
                                    <div class="alert <?= $_COOKIE['message_class']; ?> alert-dismissible fade show" role="alert">
                                        <?= htmlspecialchars($_COOKIE['err_message']); ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                        </button>
                                    </div>
                                <?php
                                }
                                ?>
                                <!-- End Alert Banner -->

                                <form method="POST" action="actions.php">

                                    <div class="row">
                                        <div class="col-md-4 mb-3">

                                            <div class="form-outline">
                                                <input type="text" id="firstname" name="firstname" class="form-control" value="<?php if (isset($_POST['firstname'])) echo $_POST['firstname']; ?>" required />
                                                <label class="form-label" for="firstname">First Name</label>
                                            </div>

                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="form-outline">
                                                <input type="text" id="middlename" name="middlename" class="form-control" value="<?php if (isset($_POST['middlename'])) echo $_POST['middlename']; ?>" />
                                                <label class="form-label" for="middlename">Middle Name <span class="text-secondary">(optional)</span></label>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="form-outline">
                                                <input type="text" id="lastname" name="lastname" class="form-control" value="<?php if (isset($_POST['lastname'])) echo $_POST['lastname']; ?>" required />
                                                <label class="form-label" for="lastname">Last Name</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">

                                            <div class="form-outline">
                                                <input type="email" id="email" name="email" class="form-control" value="<?php if (isset($_POST['email'])) echo $_POST['email']; ?>" />
                                                <label class="form-label" for="email">Email</label>
                                            </div>

                                        </div>
                                        <div class="col-md-6 mb-3">

                                            <div class="form-outline">
                                                <input type="tel" id="phonenumber" name="phonenumber" placeholder="639123456789" pattern="[6]{1}[3]{1}[0-9]{10}" class="form-control" value="<?php if (isset($_POST['phonenumber'])) echo $_POST['phonenumber']; ?>" required />
                                                <label class="form-label" for="phonenumber">Phone Number</label>
                                            </div>

                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="col-md-12 mb-3">

                                            <textarea id="address" name="address" class="form-control" value="<?php if (isset($_POST['address'])) echo $_POST['address']; ?>" required></textarea>
                                            <label class="form-label" for="address">Current Address</label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">

                                            <div class="form-outline">
                                                <input type="password" id="password" name="password" class="form-control" required />
                                                <label class="form-label" for="password">Password</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">

                                            <div class="form-outline">
                                                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required />
                                                <label class="form-label" for="confirm_password">Confirm Password</label>
                                                <span id='message'></span>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="mt-4 pt-2">
                                        <a href="../index.php" class="btn btn-danger">Back to Home</a>
                                        <input class="btn btn-primary" type="submit" value="Submit" name="register" />
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>


    <?php require_once('../include/footer.php') ?>


    <!-- Foot Imports -->
    <?php require_once('../include/foot.php') ?>

    <script>
        $(document).ready(function() {
            // disable submit button until all required fields are filled
            $('form input[type="submit"]').prop('disabled', true);
            $('form input[required]').keyup(function() {
                var empty = false;
                $('form input[required]').each(function() {
                    if ($(this).val() == '') {
                        empty = true;
                    }
                });
                if (empty) {
                    $('form input[type="submit"]').prop('disabled', true);
                } else {
                    $('form input[type="submit"]').prop('disabled', false);
                }
            });

            // check password length and confirmation
            $('#password, #confirm_password').on('keyup', function() {
                if ($('#password').val().length >= 8 && $('#confirm_password').val().length >= 8) {
                    if ($('#password').val() == $('#confirm_password').val()) {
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