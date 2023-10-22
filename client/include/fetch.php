<?php
// Parish Information fetch
$parish_stmt = "SELECT * FROM parish_info LIMIT 1";
$parish_qry = mysqli_query($conn, $parish_stmt) or die(mysqli_error($conn));
$fetch_info = mysqli_fetch_assoc($parish_qry);


// Prepare the data for display
$content = $fetch_info['description'];
$formattedContent = htmlspecialchars_decode($content); // Convert HTML entities back to their original form

// New image path
$logo_path = "../" . $fetch_info["logo"];


//Current date
$currentDate = date("Y-m-d");
