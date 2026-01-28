<?php
$servername = "localhost"; // or "127.0.0.1"
$username = "root";        // default for XAMPP
$password = "";            // default is empty for XAMPP
$database = "uninest";     // your database name

$conn = new mysqli("localhost","root","", "uninest", 3307);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// echo "Connected successfully"; // Optional: to test connection
?>