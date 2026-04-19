<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Patient') {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Dashboard - KACES HOSPITAL</title>
    <meta charset="UTF-8">
    <title>Patient Dashboard - KACES HOSPITAL</title>
    <link rel="stylesheet" href="css/style.css?v=1.6">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700;800&display=swap" rel="stylesheet">

</head>
<body>

    <div class="top-bar">
        <div class="contact-info">
            <span>Patient Portal - KACES HOSPITAL</span>
        </div>
        <div class="top-links">

        </div>
    </div>

    <header>
        <div class="logo-wrapper">
            <a href="index.html" class="logo-container">
                <img src="images/kaces_logo.svg?v=1.6" alt="KACES Logo" class="logo">
            </a>
            <div class="tagline"><span class="blue">Care</span> <span class="black">You Can Trust</span></div>
        </div>
        <h1>Patient Dashboard</h1>
        <nav>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    Welcome, <?php echo $_SESSION['name']; ?>
    <a href="logout.php">Logout</a> | <a href="book_appointment.php">Book New Appointment</a>

    <h3>My Appointments</h3>
    <table border="1">
        <tr>
            <th>Doctor</th>
            <th>Date</th>
            <th>Time</th>
            <th>Reason</th>
            <th>Prescription</th>
            <th>Status</th>
        </tr>
        <?php
$patient_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM appointments WHERE patient_id='$patient_id'");

while ($row = $result->fetch_assoc()) {
    echo "<tr>
                <td>{$row['doctor_name']}</td>
                <td>{$row['appointment_date']}</td>
                <td>" . date("h:i A", strtotime($row['appointment_time'])) . "</td>
                <td>{$row['reason']}</td>
                <td>{$row['prescription']}</td>
                <td>{$row['status']}</td>
            </tr>";
}
?>
    </table>
</body>
</html>
