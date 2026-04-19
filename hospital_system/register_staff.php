<?php
session_start();
// Portal Guard: redirect if not authenticated through staff portal
if (!isset($_SESSION['portal_authenticated']) || $_SESSION['portal_authenticated'] !== true) {
    header("Location: staff_portal.php");
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Doctor Registration</title>
    <meta charset="UTF-8">
    <title>Doctor Registration - KACES HOSPITAL</title>
    <link rel="stylesheet" href="css/style.css?v=1.6">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700;800&display=swap" rel="stylesheet">

    <script src="js/script.js"></script>
</head>

<body>

    <div class="top-bar">
        <div class="contact-info">
            <span>EMERGENCY: +91 824 222 5533</span>
        </div>
        <div class="top-links">
            <a href="login_staff.php" style="color: white; text-decoration: none; margin-left: 20px;">Staff Login</a>
        </div>
    </div>

    <header>
        <div class="logo-wrapper">
            <a href="index.html" class="logo-container">
                <img src="images/kaces_logo.svg?v=1.6" alt="KACES Logo" class="logo">
            </a>
            <div class="tagline"><span class="blue">Care</span> <span class="black">You Can Trust</span></div>
        </div>
        <nav>
            <a href="login_staff.php">Back to Login</a>
            <a href="staff_portal.php">←  Staff Portal</a>
        </nav>
    </header>

    <h2>Doctor Registration</h2>

    <form action="register.php" method="POST" enctype="multipart/form-data" onsubmit="return checkRegister()">

        <input type="text" name="name" id="name" placeholder="Full Name" required><br><br>
        <input type="number" name="age" placeholder="Age" required><br><br>

        <label>Select Role:</label>
        <select name="role" id="role" onchange="toggleDepartment()" required>
            <option value="">-- Select Role --</option>
            <option value="Doctor" selected>Doctor</option>
        </select><br><br>

        <div id="deptDiv" style="display:none;">
            <label>Department / Specialization:</label>
            <select name="department">
                <option value="">-- Select Specialization --</option>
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
        </div><br>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select><br><br>


        <label>Profile Photo:</label>
        <input type="file" name="photo" accept="image/*"><br><br>

        <input type="text" name="phone" id="phone" placeholder="Phone Number (10 digits)" maxlength="10" required><br><br>
        <input type="email" name="email" id="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>

        <button type="submit">Register</button>
    </form>



    <script>
        function toggleDepartment() {
            var role = document.getElementById("role").value;
            var deptDiv = document.getElementById("deptDiv");
            if (role === "Doctor") {
                deptDiv.style.display = "block";
            } else {
                deptDiv.style.display = "none";
            }
        }
    </script>

    <script>
        function checkRegister() {
            let email = document.getElementById("email").value;
            let phone = document.getElementById("phone").value;

            // Check Gmail
            if (!validateEmail(email)) {
                alert("Invalid Email! Use @gmail.com");
                return false;
            }

            // Check phone
            if (!validatePhone(phone)) {
                alert("Invalid Phone Number! Enter 10 digits");
                return false;
            }

            return true; // Form submission proceeds to PHP if validation passes
        }
    </script>

    <footer>
        <div class="footer-bottom">
            <p>&copy; 2026 KACES Hospital Management System. All Rights Reserved.</p>
        </div>
    </footer>
</body>

</html>
