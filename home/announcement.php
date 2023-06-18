<?php
require_once('../config.php');
include("../include/fetch.php");

// Fetch announcements from the database
$data_id = $_GET["id"];
$stmt = "SELECT * FROM announcements WHERE id = '$data_id'";
$qry = mysqli_query($conn, $stmt) or die(mysqli_error($conn));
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
                    <div class="services-info">

                        <?php
                        $row = mysqli_fetch_assoc($qry);
                        // HTML Description
                        $content = $row['description'];
                        $formattedContent = htmlspecialchars_decode($content);

                        // Image path
                        $image_path = "../admin/" . $row['file_path'];
                        ?>
                        <hr>
                        <div>
                            <!-- Title -->
                            <h2><?= htmlspecialchars($row['title']); ?></h2>
                            <!-- Image Display -->
                            <?php
                            if (($row['file_path'] != NULL) || ($row['file_path'] != "")) {
                            ?>
                                <a href="<?php echo $image_path; ?>"><img src="<?php echo $image_path; ?>" alt="Post image" class="img-thumbnail w-50 float-left me-1 mb-1"></a>
                            <?php
                            }
                            ?>
                            <!-- Contents -->
                            <p><?= $formattedContent; ?></p>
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