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
    <title>Login</title>
    <meta charset="UTF-8">
    <title>Login - KACES HOSPITAL</title>
    <link rel="stylesheet" href="css/style.css?v=1.6">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <div class="top-bar">
        <div class="contact-info">
            <span>EMERGENCY: +91 824 222 5533</span>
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
    </header>

    <h2>Staff Login</h2>

    <form action="login.php" method="POST">
        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Password:</label>
        <input type="password" name="password" required><br><br>

        <label>Select Role:</label>
        <select name="role" required>
            <option value="">-- Select Role --</option>
            <option value="Admin">Admin</option>
            <option value="Doctor">Doctor</option>
        </select><br><br>



        <button type="submit">Login</button>
    </form>

    <div style="text-align:center; margin-top:20px;">
        <a href="staff_portal.php" style="color:#666; font-size:0.85rem;">←  Back to Staff Portal</a>
    </div>

    <footer>
        <div class="footer-bottom">
            <p>&copy; 2026 KACES Hospital Management System. All Rights Reserved.</p>
        </div>
    </footer>
</body>

</html>
