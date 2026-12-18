<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect_message('Invalid request');
$vehicle = clean_vehicle_number($_POST['vehicle'] ?? '');
$hours = filter_var($_POST['hours'] ?? null, FILTER_VALIDATE_INT);
if ($vehicle === '' || !$hours || $hours < 1 || $hours > 720) redirect_message('Enter a valid vehicle and parking duration');
$total = $hours * 25; $slot = 'P-' . strtoupper(bin2hex(random_bytes(3)));
mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, "SELECT balance FROM vehicles WHERE vehicle_number=? FOR UPDATE");
    mysqli_stmt_bind_param($stmt, 's', $vehicle); mysqli_stmt_execute($stmt);
    $v = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$v) throw new Exception('Vehicle is not registered. Please register it first.');
    if ((float)$v['balance'] < $total) throw new Exception('Insufficient balance. Please recharge your account first. Parking reservation blocked.');
    $stmt = mysqli_prepare($conn, "UPDATE vehicles SET balance=balance-? WHERE vehicle_number=?");
    mysqli_stmt_bind_param($stmt, 'ds', $total, $vehicle); mysqli_stmt_execute($stmt);
    $stmt = mysqli_prepare($conn, "INSERT INTO parking_transactions(vehicle_number,parking_hours,slot_number,amount) VALUES(?,?,?,?)");
    mysqli_stmt_bind_param($stmt, 'sisd', $vehicle, $hours, $slot, $total); mysqli_stmt_execute($stmt);
    $stmt = mysqli_prepare($conn, "INSERT INTO transactions(transaction_type,vehicle_number,amount,reference_id,payment_status) VALUES('Parking',?,?,?,'Paid')");
    mysqli_stmt_bind_param($stmt, 'sds', $vehicle, $total, $slot); mysqli_stmt_execute($stmt);
    mysqli_commit($conn); redirect_message('Parking reserved and paid. Slot: ' . $slot);
} catch (Throwable $e) { mysqli_rollback($conn); redirect_message($e->getMessage()); }
?>
