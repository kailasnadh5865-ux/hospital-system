<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.html");
    exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: admin_patients.php");
}

// Search Logic
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT * FROM users WHERE role='Patient' AND (name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%')";
}
else {
    $sql = "SELECT * FROM users WHERE role='Patient'";
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Patients - Admin</title>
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
        <h1>Manage Patients</h1>
        <nav>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_doctors.php">Doctors</a>
            <a href="admin_patients.php" class="active">Patients</a>
            <a href="admin_appointments.php">Appointments</a>
            <a href="admin_reports.php">Reports</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    
    <div class="container">
        <section>
            <div style="max-width: 600px; margin: 20px auto;">
                <form method="GET" style="box-shadow: none; padding: 0; background: none;">
                    <div style="display: flex; gap: 10px;">
                        <input type="text" name="search" placeholder="Search by Name, Email or Phone" value="<?php echo htmlspecialchars($search); ?>" style="margin-bottom: 0;">
                        <button type="submit" style="white-space: nowrap; padding: 10px 20px;">Search</button>
                    </div>
                </form>
            </div>

            <h3 style="color: var(--secondary-navy); margin-top: 30px;">Registered Patients</h3>
            <table>
                <thead>
                    <tr>
                        <th>Sl. No.</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
if ($result->num_rows > 0) {
    $sno = 1;
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                                <td>{$sno}</td>
                                <td>{$row['name']}</td>
                                <td>{$row['age']}</td>
                                <td>{$row['gender']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['phone']}</td>
                                <td>
                                    <a href='admin_patients.php?delete={$row['id']}' style='color: #e74c3c; font-weight: bold; text-decoration: none;' onclick='return confirm(\"Delete this Patient?\")'>Delete</a>
                                </td>
                            </tr>";
        $sno++;
    }
}
else {
    echo "<tr><td colspan='7' style='text-align: center;'>No patients found.</td></tr>";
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
