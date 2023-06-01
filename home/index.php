<?php
require_once('../config.php');
?>

<?php require_once('../include/head.php') ?>

<body>

    <main>
        <!-- Design Header -->
        <?php require_once('../include/header.php') ?>

        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href=".">
                    <img src="../assets/images/parish-logo.jpg" class="w-25" alt="Parish Logo">
                </a>

                <a href="admission.php" class="btn btn-primary d-lg-none ms-auto me-4">Start Transaction</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav align-items-lg-center ms-auto me-lg-5">
                        <li class="nav-item">
                            <a class="nav-link click-scroll" href="../login">Sign In</a>
                        </li>
                    </ul>

                    <a href="../login/register.php" class="btn btn-primary d-lg-block d-none">Start Transaction</a>
                </div>
            </div>
        </nav>

        <section class="py-5" id="section_2">
            <div class="container">
                <div class="row">

                    <div class="col-lg-6 col-12 mb-4 mb-lg-0 d-flex align-items-center">
                        <div class="services-info">
                            <h2 class="mb-4">Announcements</h2>

                            <h6 class="mt-4">Title</h6>

                            <p class="">Content</p>
                        </div>
                    </div>

                    <div class="col-lg-6 col-12">
                        <div class="about-text-wrap">
                            <img src="../assets/images/bg_img.JPG" class="img-fluid" alt="Parish Logo">
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <?php require_once('../include/footer.php') ?>

    </main>
    <!-- JS Footer -->
    <?php include('../include/foot.php'); ?>
</body>

</html>