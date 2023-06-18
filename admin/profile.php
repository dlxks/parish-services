<!DOCTYPE html>
<html lang="en">
<?php
include('../config.php');

// Check session
include('include/session_check.php');
include('include/admin_auth.php');

// Get active user
$id = $_SESSION['staff_id'];
$stmt = mysqli_query($conn, "SELECT * FROM staffs WHERE id = $id LIMIT 1");
$fetch = mysqli_fetch_assoc($stmt);

// Get profile picture
$filename = $fetch['img_path'];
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
            <h3 class="fw-bolder py-2">Profile Information</h3>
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
                        <h5>Profile Information</h5>
                        <a href="index.php" class="rounded-pill link-secondary"><i class="bi bi-x-lg"></i></a>
                    </div>
                    <div class="row d-flex justify-content-center pb-3"><!-- Image Display -->
                        <?php
                        if (($fetch['img_path'] != NULL) || ($fetch['img_path'] != "")) {
                        ?>
                            <div class="col-6 col-md-4 col-lg-2 d-flex justify-content-center">
                                <a href="<?= $fetch['img_path']; ?>" class="img-thumbnail ratio ratio-1x1 rounded-circle">
                                    <img src="<?= $fetch['img_path']; ?>" alt="Profile image" id="temporaryImageDisplay" class="img-fluid img-thumbnail rounded-circle me-1 mb-1">
                                </a>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                    <form method="POST" action="actions/profile_actions.php" enctype="multipart/form-data">
                        <div>
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <!-- Data ID -->
                                    <input type="hidden" id="data_id" name="data_id" class="form-control form-control" value="<?= $fetch['id']; ?>" required />

                                    <!-- Staff ID -->
                                    <label for="edit_staff_id" class="form-label">Staff ID</label>
                                    <input type="text" class="form-control" id="edit_staff_id" name="edit_staff_id" value="<?= $fetch['staff_id']; ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="profileFileName" class="form-label">Profile Picture <span class="text-secondary">(optional)</span></label>
                                    <div class="input-group">
                                        <label class="input-group-text" for="inputGroupFileAddon">
                                            Browse
                                            <input type="file" id="inputGroupFileAddon" name="image_file" class="d-none" onchange="updateFileName(this)">
                                        </label>
                                        <input type="text" class="form-control" id="profileFileName" value="<?= $displayFilename; ?>" readonly>
                                    </div>
                                    <span class="text-secondary">(You can only attach one file (JPG, PNG, GIF))</span>
                                </div>

                                <div class="col-md-12">
                                    <label for="edit_staff_name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="edit_staff_name" name="edit_staff_name" value="<?= $fetch['name']; ?>" required>
                                </div>

                                <div class="col-md-12">
                                    <label for="edit_staff_email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="edit_staff_email" name="edit_staff_email" value="<?= $fetch['email']; ?>" required>
                                </div>

                                <div class="col-md-12">
                                    <label for="edit_staff_phone" class="form-label">Phone Number</label>
                                    <input type="text" class="form-control" id="edit_staff_phone" name="edit_staff_phone" placeholder="639123456789" pattern="[6]{1}[3]{1}[0-9]{10}" value="<?= $fetch['phone_number']; ?>" required>
                                </div>

                                <div class="col-md-12">
                                    <label for="edit_staff_password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="edit_staff_password" name="edit_staff_password">
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 pt-2 d-flex justify-content-end">
                            <a href="index.php" class="btn btn-secondary rounded-pill "> <i class="bi bi-caret-left me-1"></i>Return to Dashboard</a>
                            <input type="submit" class="btn btn-success rounded-pill ms-1" name="update_profile" value="Update">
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
            var newProfile = input.files[0].name;
            document.getElementById('profileFileName').value = fileName;
            document.getElementById('temporaryImageDisplay').src = URL.createObjectURL(input.files[0]);
        }
    </script>
</body>

</html>