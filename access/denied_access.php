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
$row = mysqli_fetch_assoc($stmt);

?>

<!-- HTML Head -->
<?php include("include/head.php"); ?>

<body>
    sample

    <!-- JS Imports -->
    <?php include("include/foot.php"); ?>
</body>

</html>