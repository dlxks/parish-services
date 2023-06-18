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
            <h3 class="fw-bolder py-2">Announcements</h3>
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
                    <a href="create_announcement.php" class="btn btn-success rounded-pill">Create Announcement</a>
                </div>

                <table class="table table-striped my-3" id="announcementTable">
                    <thead>
                        <tr>
                            <th class="text-center">ID</th>
                            <th>Title</th>
                            <th>Details</th>
                            <th>Status</th>
                            <th>Expiry Time</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = "SELECT * FROM announcements ORDER BY end_time";
                        $result = mysqli_query($conn, $stmt);

                        // Display the records 
                        while ($row = mysqli_fetch_assoc($result)) {
                            // display table row
                            $id = $row['id'];
                        ?>
                            <tr>
                                <td><?= $row['id']; ?></td>
                                <td><?= $row['title']; ?></td>
                                <td><?= $row['description']; ?></td>
                                <td><?= $row['status']; ?></td>
                                <td><?= $row['end_time']; ?></td>
                                <td>
                                    <a href="view_announcement.php?announcement_id=<?= $row['id']; ?>" class="btn btn-success btn-sm"><i class="bi bi-eye-fill"></i></a>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#removeAnnouncement<?= $id; ?>"><i class="bi bi-trash3-fill"></i></button>
                                    <?php include("modals/announcement_modal.php"); ?>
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
    <?php include("include/foot.php"); ?>
</body>

</html>