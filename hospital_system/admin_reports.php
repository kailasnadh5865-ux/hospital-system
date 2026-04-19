<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.html");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reports - Admin</title>
    <link rel="stylesheet" href="css/style.css?v=1.6">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        @media print {
            .no-print, header, nav, .top-bar, footer { display: none !important; }
            .container { width: 100%; margin: 0; padding: 0; }
            table { box-shadow: none; border: 1px solid #ddd; }
        }
    </style>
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
        <h1>Reports</h1>
        <nav>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_doctors.php">Doctors</a>
            <a href="admin_patients.php">Patients</a>
            <a href="admin_appointments.php">Appointments</a>
            <a href="admin_reports.php" class="active">Reports</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    
    <div class="container">
        <section>
            <div style="margin: 25px 0;" class="no-print">
                <button onclick="window.print()" class="button-link secondary">Print Report</button>
            </div>

            <h3 style="color: var(--secondary-navy);">Doctor Workload Report</h3>
            <table>
                <thead>
                    <tr>
                        <th>Sl. No.</th>
                        <th>Doctor Name</th>
                        <th>Total Appointments</th>
                        <th>Completed</th>
                        <th>Pending</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
$sql = "SELECT doctor_name, 
                                                    COUNT(*) as total, 
                                                    SUM(CASE WHEN status='Completed' THEN 1 ELSE 0 END) as completed,
                                                    SUM(CASE WHEN status='Pending' THEN 1 ELSE 0 END) as pending
                                                FROM appointments 
                                                GROUP BY doctor_name";
$result = $conn->query($sql);
$sno = 1;
while ($row = $result->fetch_assoc()) {
    echo "<tr>
                                                <td>{$sno}</td>
                                                <td>{$row['doctor_name']}</td>
                                                <td>{$row['total']}</td>
                                                <td>{$row['completed']}</td>
                                                <td>{$row['pending']}</td>
                                            </tr>";
    $sno++;
}
?>
                </tbody>
            </table>

            <h3 style="color: var(--secondary-navy); margin-top: 40px;">Appointments Summary</h3>
            <table>
                <thead>
                    <tr>
                        <th>Total Appointments</th>
                        <th>Approved</th>
                        <th>Rejected</th>
                        <th>Pending</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
$sql = "SELECT 
                                COUNT(*) as total,
                                SUM(CASE WHEN status='Approved' THEN 1 ELSE 0 END) as approved,
                                SUM(CASE WHEN status='Rejected' THEN 1 ELSE 0 END) as rejected,
                                SUM(CASE WHEN status='Pending' THEN 1 ELSE 0 END) as pending
                            FROM appointments";
$row = $conn->query($sql)->fetch_assoc();
echo "<tr>
                        <td>{$row['total']}</td>
                        <td>{$row['approved']}</td>
                        <td>{$row['rejected']}</td>
                        <td>{$row['pending']}</td>
                    </tr>";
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
