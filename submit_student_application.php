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
$institution = $_POST['institution'];
$study_year = $_POST['study-year'];
$field = $_POST['field'];
$other_field = $_POST['other-field'];
$course = $_POST['course'];
$session = $_POST['session'];
$statement = $_POST['statement'];
$experience = $_POST['experience'];
$ref_name = $_POST['ref-name'];
$ref_position = $_POST['ref-position'];
$ref_email = $_POST['ref-email'];
$ref_phone = $_POST['ref-phone'];
$terms = isset($_POST['terms']) ? 1 : 0;

// Handle file upload
$target_dir = "uploads/";
if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
$transcript_path = $target_dir . basename($_FILES["transcript"]["name"]);

if (move_uploaded_file($_FILES["transcript"]["tmp_name"], $transcript_path)) {
    $sql = "INSERT INTO student_applications (firstname, lastname, dob, gender, email, phone, address, city, region, institution, study_year, field_of_study, other_field, transcript_file, preferred_course, preferred_session, statement, experience, ref_name, ref_position, ref_email, ref_phone, agreed_terms)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssssssssssssssssss", $firstname, $lastname, $dob, $gender, $email, $phone, $address, $city, $region, $institution, $study_year, $field, $other_field, $transcript_path, $course, $session, $statement, $experience, $ref_name, $ref_position, $ref_email, $ref_phone, $terms);

    if ($stmt->execute()) {
        echo "Application submitted successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }
} else {
    echo "Error uploading transcript file.";
}

$conn->close();
?>