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
            <div class="d-flex justify-content-center align-items-center vh-100">
                <div class="row">
                    <div class="col-md-12 col-lg-6 col-xl-6 ">
                        <img src="../assets/images/parish-logo.png" class="img-fluid w-50 pb-4" alt="Parish Logo">

                        <!-- Alert Banner -->
                        <?php if (isset($_COOKIE['message'])) {
                        ?>
                            <div class="alert <?= $_COOKIE['message_class']; ?> alert-dismissible fade show" role="alert">
                                <?= htmlspecialchars($_COOKIE['message']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                </button>
                            </div>
                        <?php
                        }
                        ?>
                        <!-- End Alert Banner -->
                        <form method="POST" action="actions.php">

                            <!-- Email input -->
                            <div class="form-outline mb-3">
                                <input type="text" id="userinfo" name="userinfo" class="form-control" placeholder="Enter your email address or phone number" />
                            </div>

                            <!-- Password input -->
                            <div class="form-outline mb-3">
                                <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" />
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <!-- Checkbox -->
                                <div class="form-check mb-0">
                                    <input class="form-check-input me-2" type="checkbox" value="" name="remember" id="remember" />
                                    <label class="form-check-label" for="remember">
                                        Remember me
                                    </label>
                                </div>
                            </div>

                            <div class="text-center text-lg-start mt-4 pt-2">
                                <button type="submit" name="login" class="btn btn-primary" style="padding-left: 2.5rem; padding-right: 2.5rem;">Sign In</button>
                                <a href="../index.php" class="btn btn-danger">Back to Home</a>
                                <p class="small fw-bold mt-2 pt-1 mb-0">Create account to make reservation/transaction <a href="register.php" class="link-danger">Create Here!</a></p>
                            </div>

                        </form>
                    </div>

                    <!-- Make Slider here -->
                    <div class="col-md-12 col-lg-4 col-xl-6">
                        <img src="../assets/images/bg_img.jpg" class="img-fluid img-thumbnail" style="display: block; height: 500px; max-width: 100%;" alt="Parish">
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
            // Set Alert Timeout
            setTimeout(function() {
                $('.alert').alert('close');
            }, 7200);
        });
    </script>
</body>

</html>