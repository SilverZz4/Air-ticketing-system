<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'air_ticketing';

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }
} catch (Exception $e) {
    die("Error connecting to database: " . $e->getMessage());
}
?>
