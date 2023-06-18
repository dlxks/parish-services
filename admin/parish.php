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

// Get parish info
$parish_stmt = mysqli_query($conn, "SELECT * FROM parish_info LIMIT 1");
$parish_fetch = mysqli_fetch_assoc($parish_stmt);

if (mysqli_num_rows($parish_stmt) > 0) {
    // Get profile picture
    $parishLogo = $parish_fetch['logo'];
    $logoPathInfo = pathinfo($parishLogo);
    $logoDipslayName = $logoPathInfo['basename'];

    // Prepare the data for display
    $content = $parish_fetch['description'];
    $formattedContent = htmlspecialchars_decode($content); // Convert HTML entities back to their original form
}

if (isset($_POST["update_information"])) {

    ob_start();

    // Data from POST
    $data_id = mysqli_real_escape_string($conn, $_POST['data_id']);
    $name = mysqli_real_escape_string($conn, $_POST['parish_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $email = mysqli_real_escape_string($conn, $_POST['parish_email']);
    $phone_number = mysqli_real_escape_string($conn, $_POST['parish_contact']);
    $address = mysqli_real_escape_string($conn, $_POST['parish_address']);

    // Fetch image upload
    $file = $_FILES["image_file"];
    $fileName = $file["name"];

    // Get parish
    $parish_stmt = "SELECT * FROM parish_info WHERE id = '$data_id' LIMIT 1";
    $parish_qry = mysqli_query($conn, $parish_stmt);
    $parish_res = mysqli_fetch_assoc($parish_qry);

    if (!empty($fileName) && $file["error"] === UPLOAD_ERR_OK) {
        $profileTmp = $file['tmp_name'];
        $profileExt = pathinfo($fileName, PATHINFO_EXTENSION);
        $allowedExtensions = array("jpg", "jpeg", "png", "gif");

        // Check if the uploaded file has a valid extension
        if (in_array(strtolower($profileExt), $allowedExtensions)) {
            $profilePath = 'uploads/profile/' . $fileName;
            $new_path = "uploads/profile/" . $fileName;

            if (!is_dir("uploads/profile/")) {
                mkdir("uploads/profile/");
            } else {
                $path = "uploads/profile/" . $fileName;
            }

            move_uploaded_file($profileTmp, $profilePath);

            $updateQuery = "UPDATE parish_info SET name = '$name', description = '$description', email = '$email', contact_no = '$phone_number', address = '$address', logo = '$new_path' WHERE id = $data_id";

            mysqli_query($conn, $updateQuery) or die(mysqli_error($conn));

            // Set message
            $message = "Information updated.";
            setcookie('data_err_message', $message, time() + 15, '/');
            setcookie('data_message_class', 'alert-success', time() + 15, '/');

            // Redirect to the profile page after successful update
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        } else {
            $message = 'Invalid file extension. Only JPG, JPEG, PNG, and GIF files are allowed.';
            setcookie('data_err_message', $message, time() + 15, '/');
            setcookie('data_message_class', 'alert-danger', time() + 15, '/');
        }
    } else {
        // Handle other cases or validations if needed

        $updateQuery = "UPDATE parish_info SET name = '$name', description = '$description', email = '$email', contact_no = '$phone_number', address = '$address', logo = '$new_path' WHERE id = $data_id";

        mysqli_query($conn, $updateQuery) or die(mysqli_error($conn));

        // Set message
        $message = "Information updated.";
        setcookie('data_err_message', $message, time() + 15, '/');
        setcookie('data_message_class', 'alert-success', time() + 15, '/');
    }

    // Redirect to the profile page after update or error
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;

    ob_end_flush();
}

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
            <h3 class="fw-bolder py-2">Parish Information</h3>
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
                        <h5>Parish Information</h5>
                        <a href="index.php" class="rounded-pill link-secondary"><i class="bi bi-x-lg"></i></a>
                    </div>
                    <div class="d-flex justify-content-center pb-3"><!-- Image Display -->
                        <?php
                        if (($parish_fetch['logo'] != NULL) || ($parish_fetch['logo'] != "")) {
                        ?>
                            <a href="<?= $parish_fetch['logo']; ?>" class="img-thumbnail w-25">
                                <img src="<?= $parish_fetch['logo']; ?>" alt="Logo" id="temporaryImageDisplay" class="me-1 mb-1 w-100">
                            </a>
                        <?php
                        }
                        ?>
                    </div>
                    <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data">
                        <div>
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <!-- Data ID -->
                                    <input type="hidden" id="data_id" name="data_id" class="form-control form-control" value="<?= $parish_fetch['id']; ?>" required />

                                    <!-- Staff ID -->
                                    <label for="parish_name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="parish_name" name="parish_name" value="<?= $parish_fetch['name']; ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="profileFileName" class="form-label">Logo</label>
                                    <div class="input-group">
                                        <label class="input-group-text" for="inputGroupFileAddon">
                                            Browse
                                            <input type="file" id="inputGroupFileAddon" name="image_file" class="d-none" onchange="updateFileName(this)">
                                        </label>
                                        <input type="text" class="form-control" id="logoName" value="<?= $logoDipslayName; ?>" readonly>
                                    </div>
                                    <span class="text-secondary">(You can only attach one file (JPG, PNG, GIF))</span>
                                </div>

                                <div class="col-md-12">
                                    <label for="descEditor" class="form-label">Description</label>
                                    <textarea name="description" id="descEditor" class="form-control" required><?php echo $parish_fetch['description']; ?></textarea>
                                </div>

                                <div class="col-md-12">
                                    <label for="parish_email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="parish_email" name="parish_email" value="<?= $parish_fetch['email']; ?>" required>
                                </div>

                                <div class="col-md-12">
                                    <label for="parish_contact" class="form-label">Contact Number</label>
                                    <input type="text" class="form-control" id="parish_contact" name="parish_contact" value="<?= $parish_fetch['contact_no']; ?>" required>
                                </div>

                                <div class="col-md-12">
                                    <label for="parish_address" class="form-label">Address</label>
                                    <textarea name="parish_address" id="parish_address" rows="5" class="form-control" required><?php echo $parish_fetch['address']; ?></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 pt-2 d-flex justify-content-end">
                            <a href="index.php" class="btn btn-secondary rounded-pill "> <i class="bi bi-caret-left me-1"></i>Return to Dashboard</a>
                            <input type="submit" class="btn btn-success rounded-pill ms-1" name="update_information" value="Update">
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
            document.getElementById('logoName').value = fileName;
            document.getElementById('temporaryImageDisplay').src = URL.createObjectURL(input.files[0]);
        }

        ClassicEditor
            .create(document.querySelector('#descEditor'), {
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