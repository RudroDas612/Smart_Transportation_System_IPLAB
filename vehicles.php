<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect_message('Invalid request');
$number = clean_vehicle_number($_POST['vehicle_number'] ?? '');
$owner = trim($_POST['owner_name'] ?? ''); $type = $_POST['vehicle_type'] ?? ''; $fuel = $_POST['fuel_type'] ?? '';
if ($number === '' || $owner === '' || !in_array($type,['Car','Bus','Truck','Bike'],true) || !in_array($fuel,['Petrol','Diesel','Electric'],true)) redirect_message('Please complete all valid vehicle details');
mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, "INSERT INTO vehicles(vehicle_number,owner_name,vehicle_type,fuel_type,balance) VALUES(?,?,?,?,0.00)");
    mysqli_stmt_bind_param($stmt, 'ssss', $number, $owner, $type, $fuel); mysqli_stmt_execute($stmt);
    $stmt = mysqli_prepare($conn, "INSERT INTO transactions(transaction_type,vehicle_number,amount,reference_id,payment_status) VALUES('Vehicle Registration',?,0,'Registered','Paid')");
    mysqli_stmt_bind_param($stmt, 's', $number); mysqli_stmt_execute($stmt);
    mysqli_commit($conn); redirect_message('Vehicle registered. Please recharge its wallet before using toll or parking.');
} catch (Throwable $e) { mysqli_rollback($conn); redirect_message('Registration failed. Vehicle number may already exist.'); }
?>
