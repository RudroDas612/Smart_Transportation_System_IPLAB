<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect_message('Invalid request');
$vehicle = clean_vehicle_number($_POST['vehicle'] ?? ''); 
$amount = (float)($_POST['amount'] ?? 0);
if ($vehicle === '' || $amount <= 0 || $amount > 1000000) redirect_message('Enter a valid vehicle number and recharge amount');
$ref = 'TOPUP' . strtoupper(bin2hex(random_bytes(3)));
mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, "UPDATE vehicles SET balance=balance+? WHERE vehicle_number=?");
    mysqli_stmt_bind_param($stmt, 'ds', $amount, $vehicle); mysqli_stmt_execute($stmt);
    if (mysqli_stmt_affected_rows($stmt) !== 1) throw new Exception('Vehicle not found. Register it first.');
    $stmt = mysqli_prepare($conn, "INSERT INTO transactions(transaction_type,vehicle_number,amount,reference_id,payment_status) VALUES('Wallet Recharge',?,?,?,'Paid')");
    mysqli_stmt_bind_param($stmt, 'sds', $vehicle, $amount, $ref); mysqli_stmt_execute($stmt);
    mysqli_commit($conn); redirect_message('Wallet recharged successfully.');
} catch (Throwable $e) { mysqli_rollback($conn); redirect_message($e->getMessage()); }
?>
