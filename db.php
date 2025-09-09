<?php
$host = "sql304.infinityfree.com";
$username = "if0_39320794"; 
$password = "Kl7wxqIWocuJaK";     
$database = "if0_39320794_healthy_smile";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>