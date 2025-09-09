<?php
$host = "sql304.infinityfree.com";
$username = "if0_39320794"; 
$password = "Kl7wxqIWocuJaK";     
$database = "if0_39320794_healthy_smile";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// CSV download
if (isset($_GET['download']) && $_GET['download'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename=clinic_report.csv');
    $output = fopen("php://output", "w");

    // Patient List
    fputcsv($output, ["--- Patient List ---"]);
    fputcsv($output, ["ID", "Firstname", "Lastname", "Email", "Phone"]);
    $result = $conn->query("SELECT id, firstname, lastname, email, phone FROM patients");
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }

    // Past Appointments
    fputcsv($output, []);
    fputcsv($output, ["--- Past Appointments ---"]);
    fputcsv($output, ["ID", "Full Name", "Phone", "Email", "Service", "Date", "Time"]);
    $result = $conn->query("SELECT id, full_name, phone, email, service_required, preferred_date, preferred_time FROM appointments WHERE preferred_date < CURDATE()");
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }

    // Future Appointments
    fputcsv($output, []);
    fputcsv($output, ["--- Future Appointments ---"]);
    fputcsv($output, ["ID", "Full Name", "Phone", "Email", "Service", "Date", "Time"]);
    $result = $conn->query("SELECT id, full_name, phone, email, service_required, preferred_date, preferred_time FROM appointments WHERE preferred_date >= CURDATE()");
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }

    fclose($output);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Healthy Smile - Reports</title>
    <style>
        table {
            border-collapse: collapse;
            width: 95%;
            margin: 20px auto;
            font-family: Arial;
        }
        th, td {
            padding: 8px 12px;
            border: 1px solid #888;
            text-align: center;
        }
        th {
            background-color: #0a6ebd;
            color: white;
        }
        h2 {
            text-align: center;
            font-family: Arial;
        }
        .download-link {
            text-align: center;
            margin-top: 30px;
        }
        .download-link a {
            padding: 10px 20px;
            background-color: #2ecc71;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<a href="staff.html" class="back-link">Back to Dashboard</a>
<h2>Patient List</h2>
<table>
    <tr><th>ID</th><th>Firstname</th><th>Lastname</th><th>Email</th><th>Phone</th></tr>
    <?php
    $result = $conn->query("SELECT id, firstname, lastname, email, phone FROM patients");
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['firstname']}</td>
                    <td>{$row['lastname']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No patients found.</td></tr>";
    }
    ?>
</table>

<h2>Past Appointments</h2>
<table>
    <tr><th>ID</th><th>Full Name</th><th>Phone</th><th>Email</th><th>Service</th><th>Date</th><th>Time</th></tr>
    <?php
    $result = $conn->query("SELECT id, full_name, phone, email, service_required, preferred_date, preferred_time FROM appointments WHERE preferred_date < CURDATE()");
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['full_name']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['service_required']}</td>
                    <td>{$row['preferred_date']}</td>
                    <td>{$row['preferred_time']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No past appointments found.</td></tr>";
    }
    ?>
</table>

<h2>Future Appointments</h2>
<table>
    <tr><th>ID</th><th>Full Name</th><th>Phone</th><th>Email</th><th>Service</th><th>Date</th><th>Time</th></tr>
    <?php
    $result = $conn->query("SELECT id, full_name, phone, email, service_required, preferred_date, preferred_time FROM appointments WHERE preferred_date >= CURDATE()");
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['full_name']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['service_required']}</td>
                    <td>{$row['preferred_date']}</td>
                    <td>{$row['preferred_time']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No future appointments found.</td></tr>";
    }
    ?>
</table>

<div class="download-link">
    <a href="generate_report.php?download=csv">Download All Reports as CSV</a>
</div>

</body>
</html>

<?php $conn->close(); ?>
