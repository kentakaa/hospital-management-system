<?php
// Database configuration - change these values per environment (dev/staging/prod)
$dbConfig = [
    'host'     => 'localhost',
    'user'     => 'root',
    'password' => '',
    'dbname'   => 'blood_recovery',
    'charset'  => 'utf8mb4',
];

$conn = mysqli_connect($dbConfig['host'], $dbConfig['user'], $dbConfig['password'], $dbConfig['dbname']);
if (!$conn) {
    // Log detailed error server-side; never expose raw database errors to the page
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Database connection failed");
}
mysqli_set_charset($conn, $dbConfig['charset']);
?>
