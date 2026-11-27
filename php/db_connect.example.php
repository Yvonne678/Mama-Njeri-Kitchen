<?php
$host = "localhost";
$username = "your_database_username";
$password = "your_database_password";
$database = "mama_njeri_kitchen";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed.");
}
?>
