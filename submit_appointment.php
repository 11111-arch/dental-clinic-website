<?php
require 'db.php';

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$service = $_POST['service'];
$date = $_POST['date'];
$time = $_POST['time'];
$notes = $_POST['notes'];

$sql = "INSERT INTO appointments (full_name, phone, email, service_required, preferred_date, preferred_time, notes)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $name, $phone, $email, $service, $date, $time, $notes);

if ($stmt->execute()) {
    echo "Appointment request submitted successfully.";
} else {
    echo "Error: " . $stmt->error;
}

$conn->close();
?>