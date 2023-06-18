<?php
require_once('../config.php');
include("../include/fetch.php");

?>

<!DOCTYPE html>
<html lang="en">

<?php include('../include/head.php'); ?>

<body>

    <?php include('../include/header.php'); ?>
    <?php include('../include/navbar.php'); ?>

    <section class="py-5" id="section_2">
        <div class="container">
            <div class="row">

                <div class="shadow rounded p-5">
                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary rounded-pill "><i class="bi bi-caret-left me-1"></i>Return to Home</a>
                        <a href="index.php" class="rounded-pill link-secondary"><i class="bi bi-x-lg"></i></a>
                    </div>
                    <div class="row pt-3">

                        <div class="col-lg-6 col-12 mb-4 mb-lg-0 d-flex align-items-center">
                            <div class="services-info">
                                <h2 class="mb-4"><?= $fetch["name"]; ?></h2>
                                <div>
                                    <?= $formattedContent; ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 col-12">
                            <div class="about-text-wrap">
                                <img src="<?= $logo_path; ?>" class="img-fluid rounded">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
    </section>

    <!-- Design Footer -->
    <?php include('../include/footer.php'); ?>

    <!-- JS Footer -->
    <?php include('../include/foot.php'); ?>
</body>

</html>