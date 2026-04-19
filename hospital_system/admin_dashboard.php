<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.html");
    exit();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: admin_dashboard.php");
}

if (isset($_GET['delete_appoint'])) {
    $id = $_GET['delete_appoint'];
    $conn->query("DELETE FROM appointments WHERE id=$id");
    header("Location: admin_dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - KACES HOSPITAL</title>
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
        <h1>Admin Dashboard</h1>
        <nav>
            <a href="admin_dashboard.php" class="active">Dashboard</a>
            <a href="admin_doctors.php">Doctors</a>
            <a href="admin_admins.php">Admins</a>
            <a href="admin_patients.php">Patients</a>
            <a href="admin_appointments.php">Appointments</a>
            <a href="admin_reports.php">Reports</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="container">
        <!-- Admin Profile Section -->
        <div style="display: flex; align-items: center; gap: 20px; background: var(--white); padding: 30px; border-radius: 8px; box-shadow: var(--shadow-sm); margin-top: 30px;">
            <?php
$admin_id = $_SESSION['user_id'];
$admin_query = $conn->query("SELECT photo FROM users WHERE id='$admin_id'");
$admin_data = $admin_query->fetch_assoc();
$photo_src = !empty($admin_data['photo']) ? $admin_data['photo'] : 'https://via.placeholder.com/150?text=Admin';
?>
            <img src="<?php echo $photo_src; ?>" alt="Admin Profile" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-maroon);">
            <div>
                <h2 style="margin: 0; color: var(--secondary-navy);">Welcome, <?php echo $_SESSION['name']; ?></h2>
                <p style="margin: 5px 0; color: var(--text-muted);">Administrator Console | KACES Hospital</p>
                <div style="display: flex; gap: 10px; margin-top: 10px;">
                    <a href="admin_admins.php" class="button-link" style="padding: 8px 20px; font-size: 0.9rem; background: var(--secondary-navy); color: white; text-decoration: none; border-radius: 4px; font-weight: 700;">ADD ADMINS</a>
                    <a href="logout.php" class="button-link secondary" style="padding: 8px 20px; font-size: 0.9rem; border: 1px solid #ccc; color: #666; text-decoration: none; border-radius: 4px;">Logout</a>
                </div>
            </div>
        </div>

        <section style="margin-top: 50px;">
            <h3 style="color: var(--secondary-navy);">Doctor Management Summary</h3>
            <table>
                <thead>
                    <tr>
                        <th>Sl. No.</th>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
$result = $conn->query("SELECT * FROM users WHERE role='Doctor' LIMIT 5");
$sno = 1;
while ($row = $result->fetch_assoc()) {
    echo "<tr>
                            <td>{$sno}</td>
                            <td>{$row['name']}</td>
                            <td>{$row['department']}</td>
                            <td>{$row['email']}</td>
                            <td><a href='admin_dashboard.php?delete={$row['id']}' style='color: #e74c3c; font-weight: bold; text-decoration: none;' onclick='return confirm(\"Are you sure?\")'>Delete</a></td>
                        </tr>";
    $sno++;
}
?>
                </tbody>
            </table>
            <div style="text-align: right; margin-top: 10px;">
                <a href="admin_doctors.php" style="color: var(--primary-maroon); font-weight: bold; text-decoration: none;">View All Doctors &rarr;</a>
            </div>
        </section>

        <section style="margin-top: 40px;">
            <h3 style="color: var(--secondary-navy);">Recent Patient Registrations</h3>
            <table>
                <thead>
                    <tr>
                        <th>Sl. No.</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
$result = $conn->query("SELECT * FROM users WHERE role='Patient' ORDER BY id DESC LIMIT 5");
$sno = 1;
while ($row = $result->fetch_assoc()) {
    echo "<tr>
                            <td>{$sno}</td>
                            <td>{$row['name']}</td>
                            <td>{$row['age']}</td>
                            <td>{$row['email']}</td>
                            <td><a href='admin_dashboard.php?delete={$row['id']}' style='color: #e74c3c; font-weight: bold; text-decoration: none;' onclick='return confirm(\"Are you sure?\")'>Delete</a></td>
                        </tr>";
    $sno++;
}
?>
                </tbody>
            </table>
            <div style="text-align: right; margin-top: 10px;">
                <a href="admin_patients.php" style="color: var(--primary-maroon); font-weight: bold; text-decoration: none;">Manage All Patients &rarr;</a>
            </div>
        </section>

        <section style="margin-top: 40px; margin-bottom: 50px;">
            <h3 style="color: var(--secondary-navy);">Latest Appointments</h3>
            <table>
                <thead>
                    <tr>
                        <th>Sl. No.</th>
                        <th>Patient Name</th>
                        <th>Doctor Name</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
$sql = "SELECT appointments.*, users.name as patient_name 
                            FROM appointments 
                            JOIN users ON appointments.patient_id = users.id
                            ORDER BY id DESC LIMIT 5";
$result = $conn->query($sql);
$sno = 1;
while ($row = $result->fetch_assoc()) {
    echo "<tr>
                            <td>{$sno}</td>
                            <td>{$row['patient_name']}</td>
                            <td>{$row['doctor_name']}</td>
                            <td>{$row['appointment_date']}</td>
                            <td>{$row['status']}</td>
                            <td>
                                <a href='admin_dashboard.php?delete_appoint={$row['id']}' style='color: #e74c3c; font-weight: bold; text-decoration: none;' onclick='return confirm(\"Delete Appointment?\")'>Delete</a>
                            </td>
                        </tr>";
    $sno++;
}
?>
                </tbody>
            </table>
            <div style="text-align: right; margin-top: 10px;">
                <a href="admin_appointments.php" style="color: var(--primary-maroon); font-weight: bold; text-decoration: none;">Process All Appointments &rarr;</a>
            </div>
        </section>
    </div>

    <footer>
        <div class="footer-bottom">
            <p>&copy; 2026 KACES Hospital Management System. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>
