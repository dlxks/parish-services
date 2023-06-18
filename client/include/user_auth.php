<?php
require_once('../config.php');

//verify session status
if (!isset($_SESSION['user_id'])) { //if no session..
    header("Location: ../login/index.php"); //redirect to login page
    exit; //end of instruction
}

$user_id = $_SESSION['user_id'];
$check_stmt = "SELECT * FROM users WHERE id = '$user_id'";
$check_qry = mysqli_query($conn, $check_stmt) or die(mysqli_error($conn));
$check_res = mysqli_fetch_assoc($check_qry);

if ($check_res['role'] != "admin" || $check_res['role'] != "staff") {
    header("Location: ../access/denied_access.php"); //redirect to denied access
    exit; //end of instruction
}
