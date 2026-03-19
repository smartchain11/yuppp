<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "contact_app";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set charset for special characters
$conn->set_charset("utf8mb4");
?>