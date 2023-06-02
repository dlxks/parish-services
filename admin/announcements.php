<!DOCTYPE html>
<html lang="en">
<?php
include('../config.php');

// Check session
include('include/session_check.php');

// Get active user
$id = $_SESSION['staff_id'];
$stmt = mysqli_query($conn, "SELECT * FROM staffs WHERE id = $id");
$row = mysqli_fetch_assoc($stmt);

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

        <div class="p-3 my-5 container table-responsive shadow">
            <div class="p-3 d-flex justify-content-end">
                <button type="button" class="btn btn-success rounded-pill" data-bs-toggle="modal" data-bs-target="#createAnnouncement">
                    Create Announcement
                </button>
                <!-- Staff Modal -->
                <?php include("modals/announcements_modal.php"); ?>
            </div>

            <table class="table table-striped my-3" id="dataTableHover">
                <thead>
                    <tr>
                        <th class="text-center">ID</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Expire Date</th>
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
                            <td><?= $row['status']; ?></td>
                            <td><?= $row['end_time']; ?></td>
                            <td>
                                <a href="view_annoucement.php" class="btn  btn-sm btn-success"><span class="fa-solid fa-eye"></span></a>
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#removeAnnouncement<?= $id; ?>"><span class="fa fa-trash"></span></button>
                                <?php include("modals/announcements_modal.php"); ?>

                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- JS Imports -->
    <?php include("include/foot.php"); ?>

    <script>
        ClassicEditor
            .create(document.querySelector('#editor'), {
                toolbar: [
                    'undo', 'redo', '|',
                    'heading', '|',
                    'bold', 'italic', 'underline', 'strikethrough', 'highlight', '|',
                    'alignment', '|',
                    'numberedList', 'bulletedList', '|',
                    'outdent', 'indent', '|',
                    'link', 'blockQuote', '|',
                    'imageUpload', 'insertTable', '|',
                    'removeFormat', 'sourceEditing'
                ],
                autoGrow_minHeight: 200
            })
            .catch(error => {
                console.error(error);
            });
    </script>
</body>

</html>