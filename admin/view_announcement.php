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

// Get announcement id
$data_id = $_GET['announcement_id'];
$data_stmt = mysqli_query($conn, "SELECT * FROM announcements WHERE id = $data_id LIMIT 1") or die(mysqli_error($conn));
$data_fetch = mysqli_fetch_assoc($data_stmt);

// Prepare the data for display
$content = $data_fetch['description'];
$formattedContent = htmlspecialchars_decode($content); // Convert HTML entities back to their original form

// Extract the relevant information
$filename = $data_fetch['file_path'];
$fileInfo = pathinfo($filename);
$displayFilename = $fileInfo['basename'];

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
            <h3 class="fw-bolder py-2">Announcement</h3>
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
                    <div class="d-flex justify-content-between">
                        <h5>Create Announcement</h5>
                        <a href="announcements.php" class="rounded-pill link-secondary"><i class="bi bi-x-lg"></i></a>
                    </div>
                    <form method="POST" action="actions/announcements_actions.php" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="announcement_title" class="form-label">Title</label>
                                <input type="text" class="form-control d-none" id="data_id" name="data_id" value="<?= $data_id; ?>" required>
                                <input type="text" class="form-control" id="announcement_title" name="announcement_title" value="<?= $data_fetch['title']; ?>" required>
                            </div>

                            <div class="col-md-12">
                                <label for="details" class="form-label">Details</label>
                                <div id="container">
                                    <textarea name="details" id="view_editor" class="form-control"><?= $formattedContent; ?></textarea>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label for="announcement_file_name" class="form-label">Attachment <span class="text-secondary">(optional)</span></label>
                                <div class="input-group">
                                    <label class="input-group-text" for="inputGroupFileAddon">
                                        Browse
                                        <input type="file" id="inputGroupFileAddon" name="announcement_file" class="d-none" onchange="updateFileName(this)">
                                    </label>
                                    <input type="text" class="form-control" id="announcement_file_name" value="<?= $displayFilename; ?>" readonly>
                                </div>
                                <span class="text-secondary">(You can only attach one file (JPG, PNG, GIF))</span>
                            </div>

                            <div class="col-md-6">
                                <label for="a_date" class="form-label">Expire Date and Time<span class="text-secondary"> (optional)</span></label>
                                <input type="datetime-local" class="form-control" id="a_date" name="a_date" value="<?= $data_fetch['end_time']; ?>">
                            </div>

                            <div class="col-md-6">
                                <label for="announcement_status" class="form-label">Status</label>
                                <select id="announcement_status" class="form-select" name="announcement_status">
                                    <option disabled>Choose status...</option>
                                    <?php
                                    $sts_stmt = "SELECT * FROM status WHERE status_for = 'announcements'";
                                    $sts_qry = mysqli_query($conn, $sts_stmt) or die(mysqli_error($conn));

                                    while ($sts_row = mysqli_fetch_assoc($sts_qry)) {
                                    ?>
                                        <option value="<?= $sts_row['status'] ?>" <?php if ($data_fetch['status'] === $sts_row['status']) echo "selected"; ?>><?= $sts_row['status'] ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mt-4 pt-2 d-flex justify-content-end">
                                <a href="announcements.php" class="btn btn-secondary rounded-pill "> <i class="bi bi-caret-left me-1"></i>Return to Announcements</a>
                                <input type="submit" class="btn btn-success rounded-pill ms-1" name="update_announcement_post" value="Update">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Imports -->
    <?php include("include/foot.php"); ?>

    <script>
        function updateFileName(input) {
            var fileName = input.files[0].name;
            document.getElementById('announcement_file_name').value = fileName;
        }

        ClassicEditor
            .create(document.querySelector('#view_editor'), {
                toolbar: {
                    items: [
                        'undo',
                        'redo',
                        '|',
                        'heading',
                        '|',
                        'bold',
                        'italic',
                        'link',
                        'bulletedList',
                        'numberedList',
                        '|',
                        'indent',
                        'outdent',
                        '|',
                        'blockQuote',
                        'insertTable',
                    ]
                },
                sidebar: {
                    container: document.querySelector('#sidebar')
                }
            })
            .then(editor => {
                editor.setData('<?= $formattedContent; ?>');
            })
            .catch(error => {
                console.error(error);
            });
    </script>
</body>

</html>