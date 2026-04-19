<?php
session_start();
include 'db_connect.php';

include 'send_mail_helper.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Doctor') {
    header("Location: login.html");
    exit();
}

// Fetch Doctor Details
$doctor_id = $_SESSION['user_id'];
$doctor_sql = "SELECT * FROM users WHERE id='$doctor_id'";
$doctor_result = $conn->query($doctor_sql);
$doctor_data = $doctor_result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['prescription'])) {
        $appoint_id = $_POST['appoint_id'];
        $prescription = $_POST['prescription'];
        $conn->query("UPDATE appointments SET prescription='$prescription', status='Completed' WHERE id=$appoint_id");
        echo "<script>alert('Prescription Updated!'); window.location.href='doctor_dashboard.php';</script>";
    }

    if (isset($_POST['confirm_appoint'])) {
        $appoint_id = $_POST['appoint_id'];
        $prescription = $_POST['prescription'] ?? '';

        // Update both status and prescription
        $conn->query("UPDATE appointments SET status='Approved', prescription='$prescription' WHERE id=$appoint_id");

        // Send Email with Prescription
        $appt = $conn->query("SELECT * FROM appointments WHERE id=$appoint_id")->fetch_assoc();
        sendAppointmentEmail($appt['patient_id'], $appt['doctor_name'], $appt['appointment_date'], 'Approved', $prescription);

        echo "<script>alert('Appointment Confirmed & Email Sent with Prescription!'); window.location.href='doctor_dashboard.php';</script>";
    }

    if (isset($_POST['reject_appoint'])) {
        $appoint_id = $_POST['appoint_id'];
        $prescription = $_POST['prescription'] ?? '';

        // Update status to Rejected
        $conn->query("UPDATE appointments SET status='Rejected', prescription='$prescription' WHERE id=$appoint_id");

        // Send Email
        $appt = $conn->query("SELECT * FROM appointments WHERE id=$appoint_id")->fetch_assoc();
        sendAppointmentEmail($appt['patient_id'], $appt['doctor_name'], $appt['appointment_date'], 'Rejected', $prescription);

        echo "<script>alert('Appointment Rejected & Patient Notified!'); window.location.href='doctor_dashboard.php';</script>";
    }

    if (isset($_POST['toggle_availability'])) {
        $new_status = $_POST['status'];
        $conn->query("UPDATE users SET availability=$new_status WHERE id=$doctor_id");
        header("Location: doctor_dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Doctor Dashboard - KACES HOSPITAL</title>
    <link rel="stylesheet" href="css/style.css?v=1.6">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <div class="top-bar">
        <div class="contact-info">
            <span>Doctor Portal - KACES HOSPITAL</span>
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
        <h1>Doctor Dashboard</h1>
        <nav>
            <a href="doctor_dashboard.php" class="active">Dashboard</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    
    <div class="container">
        <!-- Doctor Profile Section -->
        <div style="display: flex; align-items: center; gap: 20px; background: var(--white); padding: 30px; border-radius: 8px; box-shadow: var(--shadow-sm); margin: 30px 0;">
            <div style="flex-shrink: 0;">
                <?php if (!empty($doctor_data['photo'])): ?>
                    <img src="<?php echo $doctor_data['photo']; ?>" alt="Doctor Photo" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-maroon);">
                <?php
else: ?>
                    <img src="https://via.placeholder.com/150?text=Doctor" alt="No Photo" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-maroon);">
                <?php
endif; ?>
            </div>
            <div>
                <h2 style="margin: 0; color: var(--secondary-navy); text-align: left; padding-bottom: 5px;">Dr. <?php echo $doctor_data['name']; ?></h2>
                <p style="margin: 5px 0; color: var(--text-dark);"><strong>Specialization:</strong> <?php echo $doctor_data['department']; ?></p>
                <div style="display: flex; align-items: center; gap: 20px; font-size: 0.9rem; color: var(--text-muted); margin-top: 10px;">
                    <span><strong>Email:</strong> <?php echo $doctor_data['email']; ?></span>
                    <span><strong>Role:</strong> Specialist Resident</span>
                    
                    <!-- Availability Toggle -->
                    <div style="margin-left: auto; display: flex; align-items: center; gap: 10px; background: #f8f9fa; padding: 5px 15px; border-radius: 20px; border: 1px solid var(--border-color);">
                        <span style="font-weight: bold; color: <?php echo $doctor_data['availability'] ? '#27ae60' : '#e74c3c'; ?>;">
                            ●  <?php echo $doctor_data['availability'] ? 'Available' : 'Not Available'; ?>
                        </span>
                        <form method="POST" style="margin: 0; padding: 0; box-shadow: none; background: transparent;">
                            <input type="hidden" name="status" value="<?php echo $doctor_data['availability'] ? '0' : '1'; ?>">
                            <button type="submit" name="toggle_availability" class="button-link" style="padding: 5px 12px; font-size: 0.75rem; margin: 0; text-transform: none; background: var(--secondary-navy);">
                                Set as <?php echo $doctor_data['availability'] ? 'Unavailable' : 'Available'; ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <section class="dashboard-card" style="padding: 0;">
            <h3 style="color: var(--secondary-navy); margin-bottom: 20px;">My Appointments</h3>
            <table>
                <thead>
                    <tr>
                        <th>Sl. No.</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Patient Name</th>
                        <th>Reason</th>
                        <th>Prescription/Message</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
$clean_name = $doctor_data['name'];
$sql = "SELECT appointments.*, users.name as patient_name 
        FROM appointments 
        JOIN users ON appointments.patient_id = users.id 
        WHERE doctor_name LIKE '%$clean_name%' 
        ORDER BY appointment_date DESC";
$result = $conn->query($sql);
$sno = 1;

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $status_color = ($row['status'] == 'Approved' ? 'green' : ($row['status'] == 'Rejected' ? '#e74c3c' : ($row['status'] == 'Pending' ? 'orange' : 'var(--text-muted)')));
        echo "<tr>
                                <td>{$sno}</td>
                                <td>{$row['appointment_date']}</td>
                                <td>" . date("h:i A", strtotime($row['appointment_time'])) . "</td>
                                <td>{$row['patient_name']}</td>
                                <td>{$row['reason']}</td>
                                <td>";

        if ($row['status'] == 'Pending') {
            // For pending, start a form that covers both prescription and confirmation
            echo "<form method='POST' style='box-shadow: none; padding: 0; margin: 0; background: transparent; max-width: none;'>
                                        <input type='hidden' name='appoint_id' value='{$row['id']}'>
                                        <textarea name='prescription' placeholder='Enter medical instructions or message for the patient...' style='margin-bottom: 0; padding: 8px; font-size: 0.9rem; min-height: 50px; height: 50px; width: 100%;'>{$row['prescription']}</textarea>";
        }
        else {
            // For non-pending, just show text
            echo !empty($row['prescription']) ? "<div style='font-size: 0.9rem; color: var(--text-dark); background: #f8f9fa; padding: 10px; border-radius: 4px;'>{$row['prescription']}</div>" : "<span style='color: var(--text-muted); font-style: italic;'>No message</span>";
        }

        echo "</td>
                                <td>
                                    <div style='display: flex; flex-direction: column; gap: 5px; align-items: center;'>
                                        <span style='font-size: 0.85rem; font-weight: bold; color: $status_color;'>{$row['status']}</span>";

        if ($row['status'] == 'Pending') {
            echo "<div style='display: flex; gap: 8px;'>
                                            <button type='submit' name='confirm_appoint' class='button-link' style='padding: 5px 15px; font-size: 0.8rem; margin: 0;'>Confirm</button>
                                            <button type='submit' name='reject_appoint' class='button-link' style='padding: 5px 15px; font-size: 0.8rem; margin: 0; background: #e74c3c;'>Reject</button>
                                          </div>
                                      </form>";
        }
        echo "</div></td></tr>";
        $sno++;
    }
}
else {
    echo "<tr><td colspan='6' style='text-align: center;'>No appointments found.</td></tr>";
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
