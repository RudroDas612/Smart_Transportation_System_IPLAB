<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "smart_transport_system_v3";   // <-- changed from _v2

$conn = mysqli_connect($host, $user, $password, $database);
if (!$conn) { die("Database connection failed."); }
mysqli_set_charset($conn, "utf8mb4");

function redirect_message($message, $page = 'index.html') {
    header('Location: ' . $page . '?msg=' . urlencode($message));
    exit();
}
function clean_vehicle_number($value) {
    return strtoupper(trim($value ?? ''));
}
function money($value) { return number_format((float)$value, 2); }
?>