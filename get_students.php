<?php
require 'db.php';

$sql = "SELECT firstname, lastname, preferred_course, preferred_session FROM student_applications ORDER BY id DESC";
$result = $conn->query($sql);

$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

header('Content-Type: application/json');
echo json_encode($students);
?>
