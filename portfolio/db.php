<?php
$host = "localhost"; 
$user = "root";       // your MySQL username
$pass = "";           // your MySQL password
$db   = "jahanzeb_college";   // ✅ your existing DB

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
