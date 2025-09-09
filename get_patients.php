<?php
require 'db.php';

$sql = "SELECT id, firstname, lastname, dob FROM patients ORDER BY id DESC";
$result = $conn->query($sql);

$patients = [];
while ($row = $result->fetch_assoc()) {
    $patients[] = $row;
}

header('Content-Type: application/json');
echo json_encode($patients);
?>
