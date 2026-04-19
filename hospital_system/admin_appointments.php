<?php
session_start();
include 'db_connect.php';
include 'send_mail_helper.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.html");
    exit();
}

// Handle Actions (Approve, Reject, Delete, Re-assign)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['update_status'])) {
        $id = $_POST['appoint_id'];
        $status = $_POST['status'];
        $conn->query("UPDATE appointments SET status='$status' WHERE id=$id");

        // Send Email if Approved or Rejected
        if ($status == 'Approved' || $status == 'Rejected') {
            $appt = $conn->query("SELECT * FROM appointments WHERE id=$id")->fetch_assoc();
            sendAppointmentEmail($appt['patient_id'], $appt['doctor_name'], $appt['appointment_date'], $status, $appt['prescription']);
        }
    }

    if (isset($_POST['assign_doctor'])) {
        $id = $_POST['appoint_id'];
        $doctor_name = $_POST['doctor_name'];
        $conn->query("UPDATE appointments SET doctor_name='$doctor_name' WHERE id=$id");
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM appointments WHERE id=$id");
    header("Location: admin_appointments.php");
}

// Fetch Doctors for Dropdown
$doc_result = $conn->query("SELECT name FROM users WHERE role='Doctor'");
$doctors = [];
while ($d = $doc_result->fetch_assoc()) {
    $doctors[] = "Dr. " . $d['name']; // Match format in DB
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Appointments - Admin</title>
    <link rel="stylesheet" href="css/style.css?v=1.6">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <div class="top-bar">
        <div class="contact-info">
            <span>Administration Console - KACES HOSPITAL</span>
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
        <h1>Manage Appointments</h1>
        <nav>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_doctors.php">Doctors</a>
            <a href="admin_patients.php">Patients</a>
            <a href="admin_appointments.php" class="active">Appointments</a>
            <a href="admin_reports.php">Reports</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    
    <div class="container">
        <section>
            <h3 style="color: var(--secondary-navy); margin-top: 30px;">All Appointments</h3>
            <table>
                <thead>
                    <tr>
                        <th>Sl. No.</th>
                        <th>Patient</th>
                        <th>Assigned Doctor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
$sql = "SELECT appointments.*, users.name as patient_name 
                                        FROM appointments 
                                        JOIN users ON appointments.patient_id = users.id 
                                        ORDER BY appointment_date DESC";
$result = $conn->query($sql);
$sno = 1;

while ($row = $result->fetch_assoc()) {
    $statusColor = ($row['status'] == 'Approved') ? 'green' : (($row['status'] == 'Rejected') ? 'red' : 'orange');

    echo "<tr>
                            <td>{$sno}</td>
                    <td>{$row['patient_name']}</td>
                    
                    <!-- Assign Doctor Form -->
                    <td>
                        <form method='POST'>
                            <input type='hidden' name='appoint_id' value='{$row['id']}'>
                            <input type='hidden' name='assign_doctor' value='1'>
                            <select name='doctor_name' onchange='this.form.submit()'>
                                <option value='{$row['doctor_name']}'>{$row['doctor_name']}</option>";
    foreach ($doctors as $doc) {
        if ($doc != $row['doctor_name']) {
            echo "<option value='$doc'>$doc</option>";
        }
    }
    echo "      </select>
                        </form>
                    </td>

                    <td>{$row['appointment_date']}</td>
                    <td>" . date("h:i A", strtotime($row['appointment_time'])) . "</td>
                    <td>{$row['reason']}</td>
                    
                    <!-- Status Update Form -->
                    <td>
                        <form method='POST'>
                            <input type='hidden' name='appoint_id' value='{$row['id']}'>
                            <input type='hidden' name='update_status' value='1'>
                            <select name='status' onchange='this.form.submit()'>
                                <option value='{$row['status']}'>{$row['status']}</option>
                                <option value='Pending'>Pending</option>
                                <option value='Approved'>Approved</option>
                                <option value='Rejected'>Rejected</option>
                                <option value='Completed'>Completed</option>
                            </select>
                        </form>
                    </td>

                    <td>
                        <a href='admin_appointments.php?delete={$row['id']}' class='btn-delete' onclick='return confirm(\"Delete Appointment?\")'>Delete</a>
                </tr>";
    $sno++;
}
?>
                </tbody>
            </table>
        </section>
    </div>

    <footer>
        <div class="footer-bottom">
            <p>&copy; 2026 KACES Hospital Management System. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>
