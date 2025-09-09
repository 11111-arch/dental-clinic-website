<?php
session_start();
require 'db.php';

$name = $_POST['staffName'];
$staffId = $_POST['staffId']; // This is both login ID and password

$sql = "SELECT * FROM staff WHERE name = ? AND staff_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $name, $staffId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($staffId, $user['password_hash'])) {
    $_SESSION['staff_name'] = $user['name'];
    echo "success";
} else {
    echo "error";
}
?>
