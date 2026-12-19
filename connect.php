<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "web_order";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error . " (Hãy import file database.sql vào phpMyAdmin trước nhé!)");
}
$conn->set_charset("utf8mb4");
?>