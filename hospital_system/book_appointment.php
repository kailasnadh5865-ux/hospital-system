<?php
session_start();
include 'db_connect.php';

// Session check removed to allow Guest Booking
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Book Appointment - KACES HOSPITAL</title>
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
    
    <section>
        <div>
        </div>

        <form action="appointment.php" method="POST" onsubmit="return checkAppointment()">
            <h3>Patient Details</h3>
            <input type="text" name="name" placeholder="Full Name" required><br><br>
            <input type="email" name="email" placeholder="Email Address" required><br><br>
            <input type="text" name="phone" placeholder="Phone Number" required pattern="\d{10,15}"><br><br>
            <input type="number" name="age" placeholder="Age" required><br><br>
            <select name="gender" required>
                <option value="">-- Select Gender --</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select><br><br>
            
            <h3>Appointment Details</h3>
            <?php
$preselected_doctor = isset($_GET['doctor']) ? htmlspecialchars($_GET['doctor']) : '';
?>
            <label>Select Doctor:</label>
            <div>
                <select name="doctor_name" required <?php echo !empty($preselected_doctor) ? 'disabled' : ''; ?>>
                    <option value="">-- Select Doctor --</option>
                    <?php
$sql = "SELECT name, department, availability FROM users WHERE role='Doctor'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $doc_val = "Dr. " . $row['name'];
        $is_available = $row['availability'] == 1;
        $selected = ($doc_val === $preselected_doctor) ? 'selected' : '';
        $disabled = !$is_available ? 'disabled' : '';
        $display_name = $doc_val . " (" . $row['department'] . ")" . (!$is_available ? " - Not Available" : "");
        echo "<option value='$doc_val' $selected $disabled>$display_name</option>";
    }
}
?>
                </select>
                <?php if (!empty($preselected_doctor)): ?>
                    <input type="hidden" name="doctor_name" value="<?php echo $preselected_doctor; ?>">
                    <a href="find_doctor.php">Change Doctor</a>
                <?php endif; ?>
            </div>

            <label>Appointment Date:</label>
            <input type="date" name="appointment_date" id="appDate" required><br><br>

            <label>Appointment Time:</label>
            <select name="appointment_time" required>
                <option value="">-- Select Time Slot --</option>
                <option value="09:00:00">09:00 AM</option>
                <option value="09:30:00">09:30 AM</option>
                <option value="10:00:00">10:00 AM</option>
                <option value="10:30:00">10:30 AM</option>
                <option value="11:00:00">11:00 AM</option>
                <option value="11:30:00">11:30 AM</option>
                <option value="12:00:00">12:00 PM</option>
                <option value="12:30:00">12:30 PM</option>
                <option value="14:00:00">02:00 PM</option>
                <option value="14:30:00">02:30 PM</option>
                <option value="15:00:00">03:00 PM</option>
                <option value="15:30:00">03:30 PM</option>
                <option value="16:00:00">04:00 PM</option>
                <option value="16:30:00">04:30 PM</option>
            </select><br><br>

            <label>Reason for Appointment:</label>
            <textarea name="reason" placeholder="Briefly describe your symptoms or reason for visit" required></textarea><br><br>

            <button type="submit">Book Appointment</button>
        </form>
    </section>

    <script>
        function checkAppointment() {
            let email = document.getElementsByName("email")[0].value;
            let phone = document.getElementsByName("phone")[0].value;
            let date = document.getElementById("appDate").value;

            // Check Gmail
            if (!validateEmail(email)) {
                alert("Invalid Email! Use @gmail.com");
                return false;
            }

            // Check phone
            if (!validatePhone(phone)) {
                alert("Invalid Phone Number! Enter 10-15 digits");
                return false;
            }
            
            // Check for past dates
            if (!validateDate(date)) {
                alert("Invalid Date! Please select today or a future date.");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
