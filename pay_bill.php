<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect_message('Invalid request', 'vehicle_reports.php');
$id = filter_var($_POST['transaction_id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) redirect_message('Invalid bill', 'vehicle_reports.php');
mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, "SELECT vehicle_number,amount,payment_status FROM transactions WHERE id=? AND transaction_type='Fuel' FOR UPDATE");
    mysqli_stmt_bind_param($stmt, 'i', $id); mysqli_stmt_execute($stmt); $bill = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$bill) throw new Exception('Fuel bill not found.');
    if ($bill['payment_status'] === 'Paid') throw new Exception('This bill has already been paid.');
    $stmt = mysqli_prepare($conn, "SELECT balance FROM vehicles WHERE vehicle_number=? FOR UPDATE");
    mysqli_stmt_bind_param($stmt, 's', $bill['vehicle_number']); mysqli_stmt_execute($stmt); $vehicle = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$vehicle || (float)$vehicle['balance'] < (float)$bill['amount']) throw new Exception('Insufficient balance. Please recharge your account first.');
    $stmt = mysqli_prepare($conn, "UPDATE vehicles SET balance=balance-? WHERE vehicle_number=?");
    mysqli_stmt_bind_param($stmt, 'ds', $bill['amount'], $bill['vehicle_number']); mysqli_stmt_execute($stmt);
    $stmt = mysqli_prepare($conn, "UPDATE transactions SET payment_status='Paid' WHERE id=? AND payment_status='Unpaid'");
    mysqli_stmt_bind_param($stmt, 'i', $id); mysqli_stmt_execute($stmt);
    if (mysqli_stmt_affected_rows($stmt) !== 1) throw new Exception('Bill status changed. Please refresh and try again.');
    mysqli_commit($conn); redirect_message('Fuel bill paid successfully.', 'vehicle_reports.php');
} catch (Throwable $e) { mysqli_rollback($conn); redirect_message($e->getMessage(), 'vehicle_reports.php'); }
?>
