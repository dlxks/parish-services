<?php
require_once('../config.php');

// Check session
require_once('include/session_check.php');

// Get active user
$id = $_SESSION['staff_id'];
$stmt = mysqli_query($conn, "SELECT * FROM staffs WHERE id = $id");
$row = mysqli_fetch_assoc($stmt);

?>

<?php include("include/head.php"); ?>

<body>

    <?php include("include/foot.php"); ?>
</body>

</html>