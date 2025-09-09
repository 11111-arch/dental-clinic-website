<?php
require 'db.php';

// Use this to reset and insert exactly ONE working test staff
$name = "Admin";
$staffId = "admin001";
$password = password_hash($staffId, PASSWORD_DEFAULT); // Password is "admin001"

$sql = "INSERT INTO staff (name, staff_id, password_hash) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $staffId, $password);

if ($stmt->execute()) {
    echo "✅ Staff user added successfully. You can now log in using:<br>Staff Name: Admin<br>Staff ID: admin001";
} else {
    echo "❌ Error: " . $stmt->error;
}
$conn->close();
?>