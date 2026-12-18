<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect_message('Invalid request');
$vehicle = clean_vehicle_number($_POST['vehicle'] ?? '');
$price = (float)($_POST['fuelType'] ?? 0); 
$qty = (float)($_POST['quantity'] ?? 0);
if ($vehicle === '' || !in_array($price, [1.4,1.1,0.9], true) || $qty <= 0 || $qty > 10000) redirect_message('Please enter valid fuel details');
$check = mysqli_prepare($conn, "SELECT id FROM vehicles WHERE vehicle_number=?");
mysqli_stmt_bind_param($check, 's', $vehicle); mysqli_stmt_execute($check);
if (!mysqli_fetch_assoc(mysqli_stmt_get_result($check))) redirect_message('Vehicle is not registered. Please register it first.');
$fuelName = ($price == 1.4) ? 'Petrol' : (($price == 1.1) ? 'Diesel' : 'Electric Charge');
$total = round($price * $qty, 2); $ref = 'FUEL' . strtoupper(bin2hex(random_bytes(3)));
mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, "INSERT INTO fuel_transactions(vehicle_number,fuel_type,quantity,total_cost) VALUES(?,?,?,?)");
    mysqli_stmt_bind_param($stmt, 'ssdd', $vehicle, $fuelName, $qty, $total); mysqli_stmt_execute($stmt);
    $stmt = mysqli_prepare($conn, "INSERT INTO transactions(transaction_type,vehicle_number,amount,reference_id,payment_status) VALUES('Fuel',?,?,?,'Unpaid')");
    mysqli_stmt_bind_param($stmt, 'sds', $vehicle, $total, $ref); mysqli_stmt_execute($stmt);
    mysqli_commit($conn); redirect_message('Fuel bill generated as UNPAID. Pay it from Vehicle Payment Details.');
} catch (Throwable $e) { mysqli_rollback($conn); redirect_message('Could not generate fuel bill: ' . $e->getMessage()); }
?>
