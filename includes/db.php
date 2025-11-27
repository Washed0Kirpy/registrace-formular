<?php
$host = "localhost";
$user = "root";
$pass = "root";
$dbname = "sygex";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection error: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
