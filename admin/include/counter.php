<?php
// Count pending transactions and reservations
$countPendingTransactions = "SELECT COUNT(*) AS pendingTransactionsCount  FROM transactions WHERE status = 'pending'";
$countPendingTransactionsResult = mysqli_query($conn, $countPendingTransactions);
$countPendingTransactionsRow = mysqli_fetch_assoc($countPendingTransactionsResult);
$pendingTransactionsCount = $countPendingTransactionsRow['pendingTransactionsCount'];

$countPendingReservations = "SELECT COUNT(*) AS pendingReservationsCount  FROM reservations WHERE status = 'pending'";
$countPendingReservationsResult = mysqli_query($conn, $countPendingReservations);
$countPendingReservationsRow = mysqli_fetch_assoc($countPendingReservationsResult);
$pendingReservationsCount = $countPendingReservationsRow['pendingReservationsCount'];

$totalPending = $pendingTransactionsCount + $pendingReservationsCount;

// Count approved transactions and reservations
$countApprovedTransactions = "SELECT COUNT(*) AS approvedTransactionsCount  FROM transactions WHERE status = 'approved'";
$countApprovedTransactionsResult = mysqli_query($conn, $countApprovedTransactions);
$countApprovedTransactionsRow = mysqli_fetch_assoc($countApprovedTransactionsResult);
$approvedTransactionsCount = $countApprovedTransactionsRow['approvedTransactionsCount'];

$countApprovedReservations = "SELECT COUNT(*) AS approvedReservationsCount  FROM reservations WHERE status = 'approved'";
$countApprovedReservationsResult = mysqli_query($conn, $countApprovedReservations);
$countApprovedReservationsRow = mysqli_fetch_assoc($countApprovedReservationsResult);
$approvedReservationsCount = $countApprovedReservationsRow['approvedReservationsCount'];

$totalApproved = $approvedTransactionsCount + $approvedReservationsCount;

// Count verified transactions and reservations
$countVerifiedTransactions = "SELECT COUNT(*) AS verifiedTransactionsCount  FROM transactions WHERE status = 'verified'";
$countVerifiedTransactionsResult = mysqli_query($conn, $countVerifiedTransactions);
$countVerifiedTransactionsRow = mysqli_fetch_assoc($countVerifiedTransactionsResult);
$verifiedTransactionsCount = $countVerifiedTransactionsRow['verifiedTransactionsCount'];

$countVerifiedReservations = "SELECT COUNT(*) AS verifiedReservationsCount  FROM reservations WHERE status = 'verified'";
$countVerifiedReservationsResult = mysqli_query($conn, $countVerifiedReservations);
$countVerifiedReservationsRow = mysqli_fetch_assoc($countVerifiedReservationsResult);
$verifiedReservationsCount = $countVerifiedReservationsRow['verifiedReservationsCount'];

$totalVerified = $verifiedTransactionsCount + $verifiedReservationsCount;

// Count done transactions and reservations
$countDoneTransactions = "SELECT COUNT(*) AS doneTransactionsCount  FROM transactions WHERE status = 'done'";
$countDoneTransactionsResult = mysqli_query($conn, $countDoneTransactions);
$countDoneTransactionsRow = mysqli_fetch_assoc($countDoneTransactionsResult);
$doneTransactionsCount = $countDoneTransactionsRow['doneTransactionsCount'];

$countDoneReservations = "SELECT COUNT(*) AS doneReservationsCount  FROM reservations WHERE status = 'done'";
$countDoneReservationsResult = mysqli_query($conn, $countDoneReservations);
$countDoneReservationsRow = mysqli_fetch_assoc($countDoneReservationsResult);
$doneReservationsCount = $countDoneReservationsRow['doneReservationsCount'];

$totalDone = $doneTransactionsCount + $doneReservationsCount;

// Count cancelled transactions and reservations
$countCancelledTransactions = "SELECT COUNT(*) AS cancelledTransactionsCount  FROM transactions WHERE status = 'cancelled'";
$countCancelledTransactionsResult = mysqli_query($conn, $countCancelledTransactions);
$countCancelledTransactionsRow = mysqli_fetch_assoc($countCancelledTransactionsResult);
$cancelledTransactionsCount = $countCancelledTransactionsRow['cancelledTransactionsCount'];

$countCancelledReservations = "SELECT COUNT(*) AS cancelledReservationsCount  FROM reservations WHERE status = 'cancelled'";
$countCancelledReservationsResult = mysqli_query($conn, $countCancelledReservations);
$countCancelledReservationsRow = mysqli_fetch_assoc($countCancelledReservationsResult);
$cancelledReservationsCount = $countCancelledReservationsRow['cancelledReservationsCount'];

$totalCancelled = $cancelledTransactionsCount + $cancelledReservationsCount;

// Count cancellationRequest transactions and reservations
$countCancellationRequestTransactions = "SELECT COUNT(*) AS cancellationRequestTransactionsCount  FROM transactions WHERE cancel_status = 1";
$countCancellationRequestTransactionsResult = mysqli_query($conn, $countCancellationRequestTransactions);
$countCancellationRequestTransactionsRow = mysqli_fetch_assoc($countCancellationRequestTransactionsResult);
$cancellationRequestTransactionsCount = $countCancellationRequestTransactionsRow['cancellationRequestTransactionsCount'];

$countCancellationRequestReservations = "SELECT COUNT(*) AS cancellationRequestReservationsCount  FROM reservations WHERE cancel_status = 1";
$countCancellationRequestReservationsResult = mysqli_query($conn, $countCancellationRequestReservations);
$countCancellationRequestReservationsRow = mysqli_fetch_assoc($countCancellationRequestReservationsResult);
$cancellationRequestReservationsCount = $countCancellationRequestReservationsRow['cancellationRequestReservationsCount'];

$totalCancellationRequest = $cancellationRequestTransactionsCount + $cancellationRequestReservationsCount;
