<!DOCTYPE html>
<html lang="en">
<?php
require_once('../config.php');

// Check session
require_once('include/session_check.php');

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
            <h3 class="fw-bolder">Overview</h3>
        </div>
        <!-- End Page Header -->

        <!-- Div Starter -->
        <?php include("include/divider.php"); ?>
        <!-- End Div Starter -->


    </div>

    <!-- JS Imports -->
    <?php include("include/foot.php"); ?>
</body>

</html>