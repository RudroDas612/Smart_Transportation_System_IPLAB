<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect_message('Invalid request');
$vehicle = clean_vehicle_number($_POST['vehicle'] ?? '');
$amount = (float)($_POST['vehicleType'] ?? 0);
$rates = [80, 150, 220];
if ($vehicle === '' || !in_array((int)$amount, $rates, true) || (float)(int)$amount !== $amount) redirect_message('Invalid vehicle or toll amount');
$type = ($amount == 80) ? 'Car' : (($amount == 150) ? 'Bus' : 'Truck');
$txn = 'TXN' . strtoupper(bin2hex(random_bytes(4)));

mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, "SELECT vehicle_type, balance FROM vehicles WHERE vehicle_number=? FOR UPDATE");
    mysqli_stmt_bind_param($stmt, 's', $vehicle); mysqli_stmt_execute($stmt);
    $v = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$v) throw new Exception('Vehicle is not registered. Please register it first.');
    if ($v['vehicle_type'] !== $type) throw new Exception('Vehicle type mismatch. Registered type: ' . $v['vehicle_type'] . '. Toll payment blocked.');
    if ((float)$v['balance'] < $amount) throw new Exception('Insufficient balance. Please recharge your account first. Vehicle blocked at toll plaza.');

    $stmt = mysqli_prepare($conn, "UPDATE vehicles SET balance=balance-?, route_crossings=route_crossings+1 WHERE vehicle_number=?");
    mysqli_stmt_bind_param($stmt, 'ds', $amount, $vehicle); 
    mysqli_stmt_execute($stmt);
    $stmt = mysqli_prepare($conn, "INSERT INTO toll_transactions(vehicle_number,vehicle_type,amount,transaction_id) VALUES(?,?,?,?)");
    mysqli_stmt_bind_param($stmt, 'ssds', $vehicle, $type, $amount, $txn); 
    mysqli_stmt_execute($stmt);
    $stmt = mysqli_prepare($conn, "INSERT INTO transactions(transaction_type,vehicle_number,amount,reference_id,payment_status) VALUES('Toll',?,?,?,'Paid')");
    mysqli_stmt_bind_param($stmt, 'sds', $vehicle, $amount, $txn); 
    mysqli_stmt_execute($stmt);
    mysqli_commit($conn);
    redirect_message('Toll paid successfully. Route crossing count increased.', 'index.html');
} catch (Throwable $e) { mysqli_rollback($conn); redirect_message($e->getMessage(), 'index.html'); }
?>
