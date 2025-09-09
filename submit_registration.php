<?php
require 'db.php';

$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$city = $_POST['city'];
$region = $_POST['region'];
$dental_history = $_POST['dental-history'];
$medical = $_POST['medical'];
$medical_details = $_POST['medical-details'];
$terms = isset($_POST['terms']) ? 1 : 0;

$sql = "INSERT INTO patients (firstname, lastname, dob, gender, email, phone, address, city, region, dental_history, medical_condition, medical_details, agreed_terms)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssssssi", $firstname, $lastname, $dob, $gender, $email, $phone, $address, $city, $region, $dental_history, $medical, $medical_details, $terms);

if ($stmt->execute()) {
    echo "Registration completed successfully.";
} else {
    echo "Error: " . $stmt->error;
}

$conn->close();
?>