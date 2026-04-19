<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.html");
    exit();
}

// Handle Add Admin
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_admin'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'Admin';

    // Handle File Upload
    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $filename = time() . "_" . basename($_FILES["photo"]["name"]);
        $target_file = $target_dir . $filename;
        if (getimagesize($_FILES["photo"]["tmp_name"]) !== false) {
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $photo = $target_file;
            }
        }
    }

    // Simple duplicate check
    $check = $conn->query("SELECT * FROM users WHERE email='$email' OR phone='$phone'");
    if ($check->num_rows > 0) {
        echo "<script>alert('Admin with this Email or Phone already exists!');</script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, phone, gender, password, role, photo) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $name, $email, $phone, $gender, $password, $role, $photo);

        if ($stmt->execute()) {
            echo "<script>alert('Admin Added Successfully!'); window.location.href='admin_admins.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

// Handle Delete Admin
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Prevent self-deletion
    if ($id == $_SESSION['user_id']) {
        echo "<script>alert('You cannot delete yourself!'); window.location.href='admin_admins.php';</script>";
    } else {
        $conn->query("DELETE FROM users WHERE id=$id AND role='Admin'");
        header("Location: admin_admins.php");
    }
    exit();
}
?>

    <!DOCTYPE html>
    <html>

    <head>
        <title>Manage Admins - KACES HOSPITAL</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="css/style.css?v=1.6">
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700;800&display=swap" rel="stylesheet">
    </head>

    <body>

        <div class="top-bar">
            <div class="contact-info">
                <span>Administration Console - KACES HOSPITAL</span>
            </div>
        </div>

        <header>
            <div class="logo-wrapper">
                <a href="index.html" class="logo-container">
                    <img src="images/kaces_logo.svg?v=1.6" alt="KACES Logo" class="logo">
                </a>
                <div class="tagline"><span class="blue">Care</span> <span class="black">You Can Trust</span></div>
            </div>
            <h1>Manage Admins</h1>
            <nav>
                <a href="admin_dashboard.php">Dashboard</a>
                <a href="admin_doctors.php">Doctors</a>
                <a href="admin_admins.php" class="active">Admins</a>
                <a href="admin_patients.php">Patients</a>
                <a href="admin_appointments.php">Appointments</a>
                <a href="admin_reports.php">Reports</a>
                <a href="logout.php">Logout</a>
            </nav>
        </header>

        <div class="container">
            <section>
                <div id="add-admin" style="margin-top: 30px;">
                    <h3 style="color: var(--secondary-navy);">Add New Admin</h3>
                    <form method="POST" enctype="multipart/form-data"
                        style="box-shadow: var(--shadow-sm); padding: 30px; background: var(--white);">
                        <input type="hidden" name="add_admin" value="1">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <input type="text" name="name" placeholder="Full Name" required style="margin-bottom: 0;">
                            <input type="email" name="email" placeholder="Email" required style="margin-bottom: 0;">
                            <input type="text" name="phone" placeholder="Phone" required style="margin-bottom: 0;">
                            <select name="gender" required style="margin-bottom: 0;">
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                            <input type="password" name="password" placeholder="Password" required
                                style="margin-bottom: 0;">
                            <div style="grid-column: span 1;">
                                <label
                                    style="display: block; margin-bottom: 5px; font-size: 0.9rem; color: var(--text-muted);">Admin
                                    Photo:</label>
                                <input type="file" name="photo" accept="image/*"
                                    style="margin-bottom: 0; padding: 8px;">
                            </div>
                        </div>
                        <button type="submit" style="width: 100%; margin-top: 20px;">Add Admin</button>
                    </form>
                </div>

                <h3 style="color: var(--secondary-navy); margin-top: 50px;">Existing Admins</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Sl. No.</th>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM users WHERE role='Admin'");
                        $sno = 1;
                        while ($row = $result->fetch_assoc()) {
                            $photo_src = !empty($row['photo']) ? $row['photo'] : 'https://via.placeholder.com/150?text=No+Photo';
                            echo "<tr>
                            <td>{$sno}</td>
                            <td><img src='{$photo_src}' alt='Photo' style='width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 1px solid #ddd;'></td>
                            <td>{$row['name']}</td>
                            <td>{$row['gender']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['phone']}</td>
                            <td>";
                            if ($row['id'] != $_SESSION['user_id']) {
                                echo "<a href='admin_admins.php?delete={$row['id']}' style='color: #e74c3c; font-weight: bold; text-decoration: none;' onclick='return confirm(\"Delete this Admin?\")'>Delete</a>";
                            } else {
                                echo "<span style='color: #ccc;'>Current Admin</span>";
                            }
                            echo "</td>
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