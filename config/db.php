<?php
$host = "localhost";
$user = "root";
$password = ""; // your MySQL password
$dbname = "art_portfolio";

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4 for better international support
$conn->set_charset("utf8mb4");
?>
