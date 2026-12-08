<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = getenv('DB_HOST') ?: "mysql-bff3581-fyp-ai-project.d.aivencloud.com";
$port = (int)(getenv('DB_PORT') ?: 20089); // Verify exact port in Aiven Console
$user = getenv('DB_USER') ?: "avnadmin";
$pass = getenv('DB_PASS') ?: "YOUR_NEW_PASSWORD";
$db_name = getenv('DB_NAME') ?: "defaultdb";

$conn = mysqli_init();
$flags = MYSQLI_CLIENT_SSL | MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT;

$success = mysqli_real_connect($conn, $host, $user, $pass, $db_name, $port, NULL, $flags);

if (!$success) {
    die("Connect Error (" . mysqli_connect_errno() . "): " . mysqli_connect_error());
}

$db = $conn;
?>
