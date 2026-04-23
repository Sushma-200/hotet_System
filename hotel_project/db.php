<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "hotel_db";

$conn = new mysqli("localhost", "root", "", "hotel_db");


// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
