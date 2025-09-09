<?php
require 'db.php';

$today = date('Y-m-d');
$sql = "SELECT * FROM appointments ORDER BY preferred_date DESC";
$result = $conn->query($sql);

$future = [];
$past = [];

while ($row = $result->fetch_assoc()) {
    if ($row['preferred_date'] >= $today) {
        $future[] = $row;
    } else {
        $past[] = $row;
    }
}

echo json_encode([
    "future" => $future,
    "past" => $past
]);
?>
