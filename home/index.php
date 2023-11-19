<?php
require_once('../config.php');
include("../include/fetch.php");

// Fetch announcements from the database
$stmt = "SELECT * FROM announcements WHERE status = 'active' ORDER BY created_at DESC";
$qry = mysqli_query($conn, $stmt) or die(mysqli_error($conn));
?>

<!DOCTYPE html>
<html lang="en">

<?php include('../include/head.php'); ?>

<body>

    <?php include('../include/header.php'); ?>
    <?php include('../include/navbar.php'); ?>

    <section class="about-section section-padding" id="section_2">
        <div class="container">
            <div class="row">

                <div class="col-lg-6 col-12 mb-4 mb-lg-0 d-flex align-items-center">
                    <div class="services-info">
                        <h2 class="mb-4">Announcements</h2>

                        <?php
                        while ($row = mysqli_fetch_assoc($qry)) {
                            // HTML Description
                            $content = $row['description'];
                            $formattedContent = htmlspecialchars_decode($content);

                            // Image path
                            $image_path = "../admin/" . $row['file_path'];
                        ?>
                            <hr>
                            <div>
                                <!-- Title -->
                                <h6><a href="announcement.php?id=<?= $row['id']; ?>" class="announcement-link"><?= htmlspecialchars($row['title']); ?> <small><span class="text-danger fw-light">view this post...</span></small></a>
                                </h6>
                            </div>

                        <?php } ?>

                    </div>
                </div>

                <div class=" col-lg-6 col-12">
                    <div class="about-text-wrap">
                        <img src="../assets/images/bg_img2.jpg" class="img-fluid img-thumbnail" style="display: block; height: 500px; max-width: 100%;" alt="Parish">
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