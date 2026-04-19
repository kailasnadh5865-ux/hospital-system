<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.html");
    exit();
}

// Handle Add Doctor
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_doctor'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $department = $_POST['department'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'Doctor';

    // Handle File Upload
    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $filename = time() . "_" . basename($_FILES["photo"]["name"]);
        $target_file = $target_dir . $filename;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Simple check for image
        $check = getimagesize($_FILES["photo"]["tmp_name"]);
        if ($check !== false) {
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $photo = $target_file;
            }
        }
    }

    // Simple duplicate check
    $check = $conn->query("SELECT * FROM users WHERE email='$email' OR phone='$phone'");
    if ($check->num_rows > 0) {
        echo "<script>alert('Doctor with this Email or Phone already exists!');</script>";
    }
    else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, phone, gender, department, password, role, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $name, $email, $phone, $gender, $department, $password, $role, $photo);

        if ($stmt->execute()) {
            echo "<script>alert('Doctor Added Successfully!'); window.location.href='admin_doctors.php';</script>";
        }
        else {
            echo "Error: " . $conn->error;
        }
    }
}

// Handle Edit Doctor (UPDATE)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_doctor'])) {
    $id         = intval($_POST['doctor_id']);
    $name       = $conn->real_escape_string($_POST['name']);
    $email      = $conn->real_escape_string($_POST['email']);
    $phone      = $conn->real_escape_string($_POST['phone']);
    $gender     = $conn->real_escape_string($_POST['gender']);
    $department = $conn->real_escape_string($_POST['department']);
    $age        = intval($_POST['age']);

    // Handle optional new photo
    $photo_sql = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $filename    = time() . "_" . basename($_FILES["photo"]["name"]);
        $target_file = $target_dir . $filename;
        if (getimagesize($_FILES["photo"]["tmp_name"]) !== false) {
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $photo_sql = ", photo='$target_file'";
            }
        }
    }

    // Optional password update
    $pass_sql = '';
    if (!empty($_POST['password'])) {
        $new_pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $pass_sql = ", password='$new_pass'";
    }

    $sql = "UPDATE users SET name='$name', email='$email', phone='$phone', gender='$gender', department='$department', age='$age'$photo_sql$pass_sql WHERE id=$id";
    if ($conn->query($sql)) {
        echo "<script>alert('Doctor updated successfully!'); window.location.href='admin_doctors.php';</script>";
    } else {
        echo "<script>alert('Error updating: " . $conn->error . "');</script>";
    }
}

// Handle Delete Doctor
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: admin_doctors.php");
    exit();
}

// Fetch doctor for editing (if edit param is set)
$edit_doctor = null;
if (isset($_GET['edit'])) {
    $eid = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM users WHERE id=$eid AND role='Doctor' LIMIT 1");
    if ($res && $res->num_rows > 0) {
        $edit_doctor = $res->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Doctors - Admin</title>
    <meta charset="UTF-8">
    <title>Manage Doctors - Admin</title>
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
        <h1>Manage Doctors</h1>
        <nav>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_doctors.php" class="active">Doctors</a>
            <a href="admin_patients.php">Patients</a>
            <a href="admin_appointments.php">Appointments</a>
            <a href="admin_reports.php">Reports</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    
    <div class="container">
        <section>
            <div id="add-doctor" style="margin-top: 30px;">
                <h3 style="color: var(--secondary-navy);">Add New Doctor</h3>
                <form method="POST" enctype="multipart/form-data" style="box-shadow: var(--shadow-sm); padding: 30px; background: var(--white);">
                    <input type="hidden" name="add_doctor" value="1">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <input type="text" name="name" placeholder="Name" required style="margin-bottom: 0;">
                        <input type="email" name="email" placeholder="Email" required style="margin-bottom: 0;">
                        <input type="text" name="phone" placeholder="Phone" required style="margin-bottom: 0;">
                        <select name="gender" required style="margin-bottom: 0;">
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                        <select name="department" required style="margin-bottom: 0;">
                            <option value="">Select Specialization</option>
                            <option value="General Physician (MBBS, MD)">General Physician (MBBS, MD)</option>
                            <option value="Cardiologist (DM Cardiology) - Heart Specialist">Cardiologist (DM Cardiology) - Heart Specialist</option>
                            <option value="Neurologist (DM Neurology) - Brain & Nerve Specialist">Neurologist (DM Neurology) - Brain & Nerve Specialist</option>
                            <option value="Orthopedic Surgeon (MS Orthopedics) - Bone & Joint Specialist">Orthopedic Surgeon (MS Orthopedics) - Bone & Joint Specialist</option>
                            <option value="Pediatrician (MD Pediatrics) - Child Specialist">Pediatrician (MD Pediatrics) - Child Specialist</option>
                            <option value="Gynecologist & Obstetrician (MS OBG) - Women & Pregnancy Specialist">Gynecologist & Obstetrician (MS OBG) - Women & Pregnancy Specialist</option>
                            <option value="Dermatologist (MD Dermatology) - Skin Specialist">Dermatologist (MD Dermatology) - Skin Specialist</option>
                            <option value="ENT Specialist (MS ENT) - Ear, Nose & Throat">ENT Specialist (MS ENT) - Ear, Nose & Throat</option>
                            <option value="General Surgeon (MS General Surgery)">General Surgeon (MS General Surgery)</option>
                            <option value="Psychiatrist (MD Psychiatry) - Mental Health Specialist">Psychiatrist (MD Psychiatry) - Mental Health Specialist</option>
                        </select>
                        <input type="password" name="password" placeholder="Password" required style="margin-bottom: 0;">
                        <div style="grid-column: span 1;">
                            <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; color: var(--text-muted);">Doctor Photo:</label>
                            <input type="file" name="photo" accept="image/*" style="margin-bottom: 0; padding: 8px;">
                        </div>
                    </div>
                    <button type="submit" style="width: 100%; margin-top: 20px;">Add Doctor</button>
                </form>
            </div>

            <?php if ($edit_doctor): ?>
            <!-- ===== EDIT DOCTOR FORM ===== -->
            <div id="edit-doctor" style="margin-top: 40px; border: 2px solid var(--secondary-navy); border-radius: 8px; padding: 30px; background: #f0f4ff;">
                <h3 style="color: var(--secondary-navy); margin-bottom: 20px;">Edit Doctor — <?= htmlspecialchars($edit_doctor['name']) ?></h3>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="edit_doctor" value="1">
                    <input type="hidden" name="doctor_id" value="<?= $edit_doctor['id'] ?>">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <label style="font-size:0.85rem; color:#555; display:block; margin-bottom:4px;">Full Name</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($edit_doctor['name']) ?>" required style="margin-bottom:0; width:100%; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-size:0.85rem; color:#555; display:block; margin-bottom:4px;">Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($edit_doctor['email']) ?>" required style="margin-bottom:0; width:100%; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-size:0.85rem; color:#555; display:block; margin-bottom:4px;">Phone</label>
                            <input type="text" name="phone" value="<?= htmlspecialchars($edit_doctor['phone']) ?>" required style="margin-bottom:0; width:100%; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-size:0.85rem; color:#555; display:block; margin-bottom:4px;">Age</label>
                            <input type="number" name="age" value="<?= htmlspecialchars($edit_doctor['age']) ?>" required style="margin-bottom:0; width:100%; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-size:0.85rem; color:#555; display:block; margin-bottom:4px;">Gender</label>
                            <select name="gender" required style="margin-bottom:0; width:100%; box-sizing:border-box;">
                                <option value="Male" <?= $edit_doctor['gender']=='Male'?'selected':'' ?>>Male</option>
                                <option value="Female" <?= $edit_doctor['gender']=='Female'?'selected':'' ?>>Female</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-size:0.85rem; color:#555; display:block; margin-bottom:4px;">Department</label>
                            <select name="department" required style="margin-bottom:0; width:100%; box-sizing:border-box;">
                                <?php
                                $depts = [
                                    "General Physician (MBBS, MD)",
                                    "Cardiologist (DM Cardiology) - Heart Specialist",
                                    "Neurologist (DM Neurology) - Brain & Nerve Specialist",
                                    "Orthopedic Surgeon (MS Orthopedics) - Bone & Joint Specialist",
                                    "Pediatrician (MD Pediatrics) - Child Specialist",
                                    "Gynecologist & Obstetrician (MS OBG) - Women & Pregnancy Specialist",
                                    "Dermatologist (MD Dermatology) - Skin Specialist",
                                    "ENT Specialist (MS ENT) - Ear, Nose & Throat",
                                    "General Surgeon (MS General Surgery)",
                                    "Psychiatrist (MD Psychiatry) - Mental Health Specialist"
                                ];
                                foreach ($depts as $d) {
                                    $sel = ($edit_doctor['department'] === $d) ? 'selected' : '';
                                    echo "<option value=\"$d\" $sel>$d</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div>
                            <label style="font-size:0.85rem; color:#555; display:block; margin-bottom:4px;">New Password <span style='color:#aaa;'>(leave blank to keep current)</span></label>
                            <input type="password" name="password" placeholder="New password (optional)" style="margin-bottom:0; width:100%; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-size:0.85rem; color:#555; display:block; margin-bottom:4px;">Replace Photo <span style='color:#aaa;'>(optional)</span></label>
                            <input type="file" name="photo" accept="image/*" style="margin-bottom:0; padding:8px;">
                        </div>
                    </div>
                    <div style="display:flex; gap:15px; margin-top:22px;">
                        <button type="submit" style="background: var(--secondary-navy); flex:1;">Save Changes</button>
                        <a href="admin_doctors.php" style="flex:1; display:block; text-align:center; padding:12px; background:#ccc; color:#333; text-decoration:none; border-radius:6px; font-weight:700;">Cancel</a>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <h3 style="color: var(--secondary-navy); margin-top: 50px;">Current Specialists</h3>
            <table>
                <thead>
                    <tr>
                        <th>Sl. No.</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Department</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
$result = $conn->query("SELECT * FROM users WHERE role='Doctor'");
$sno = 1;
while ($row = $result->fetch_assoc()) {
    $photo_src = !empty($row['photo']) ? $row['photo'] : 'https://via.placeholder.com/150?text=No+Photo';
    echo "<tr>
                            <td>{$sno}</td>
                            <td><img src='{$photo_src}' alt='Photo' style='width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 1px solid #ddd;'></td>
                            <td>{$row['name']}</td>
                            <td>{$row['gender']}</td>
                            <td>{$row['department']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['phone']}</td>
                            <td>
                                <a href='admin_doctors.php?edit={$row['id']}' style='color: #003366; font-weight: bold; text-decoration: none; margin-right: 12px;'>Edit</a>
                                <a href='admin_doctors.php?delete={$row['id']}' style='color: #e74c3c; font-weight: bold; text-decoration: none;' onclick='return confirm(\"Delete this Doctor?\")'>Delete</a>
                            </td>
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
