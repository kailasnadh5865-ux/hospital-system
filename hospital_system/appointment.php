<?php
session_start();
include 'db_connect.php';

// Session Check Removed for Guest Booking

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $age = $conn->real_escape_string($_POST['age']);
    $gender = $conn->real_escape_string($_POST['gender']);

    $doctor_name = isset($_POST['doctor_name']) ? $conn->real_escape_string($_POST['doctor_name']) : '';
    $appointment_date = isset($_POST['appointment_date']) ? $conn->real_escape_string($_POST['appointment_date']) : '';
    $appointment_time = isset($_POST['appointment_time']) ? $conn->real_escape_string($_POST['appointment_time']) : '';
    $reason = isset($_POST['reason']) ? $conn->real_escape_string($_POST['reason']) : '';

    if (empty($doctor_name) || empty($appointment_date) || empty($appointment_time)) {
        die("Error: Please select a doctor, date, and time.");
    }

    // Server-side Date Validation
    $today = date("Y-m-d");
    if ($appointment_date < $today) {
        die("Error: Appointment date cannot be in the past.");
    }

    // Check for existing booking (Conflict Validation)
    $check_sql = "SELECT id FROM appointments 
                  WHERE doctor_name = '$doctor_name' 
                  AND appointment_date = '$appointment_date' 
                  AND appointment_time = '$appointment_time' 
                  AND status != 'cancelled'";
    $check_res = $conn->query($check_sql);

    if ($check_res && $check_res->num_rows > 0) {
        die("<div style='text-align:center; margin-top:50px; font-family:Open Sans, sans-serif;'>
                <h2 style='color:red;'>Booking Conflict</h2>
                <p>This date and time ($appointment_date at " . date("h:i A", strtotime($appointment_time)) . ") for $doctor_name has been already booked. <br>Please change the date or time.</p>
                <a href='book_appointment.php' style='text-decoration:none; color:blue;'>Go Back</a>
             </div>");
    }

    // SILENT REGISTRATION / MATCHING
    // Check if user exists by email
    $check_user = $conn->query("SELECT id FROM users WHERE email='$email'");

    if ($check_user->num_rows > 0) {
        // User exists, use their ID
        $user_row = $check_user->fetch_assoc();
        $patient_id = $user_row['id'];
    }
    else {
        // Create new Silent User
        // Using phone as temporary password (hashed)
        $password = password_hash($phone, PASSWORD_DEFAULT);
        $insert_user = "INSERT INTO users (name, email, password, phone, age, gender, role) 
                        VALUES ('$name', '$email', '$password', '$phone', '$age', '$gender', 'Patient')";

        if ($conn->query($insert_user) === TRUE) {
            $patient_id = $conn->insert_id;
        }
        else {
            die("Error creating patient record: " . $conn->error);
        }
    }

    // Insert Appointment
    $sql = "INSERT INTO appointments (patient_id, doctor_name, appointment_date, appointment_time, reason) 
            VALUES ('$patient_id', '$doctor_name', '$appointment_date', '$appointment_time', '$reason')";

    if ($conn->query($sql) === TRUE) {
        echo "
        <html>
        <head>
            <title>Appointment Confirmed</title>
            <meta charset='UTF-8'>
            <title>Appointment Confirmation</title>
            <link rel='stylesheet' href='css/style.css?v=1.6'>
            <link href='https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700;800&display=swap' rel='stylesheet'>
        </head>
        <body>
            <div class='top-bar'>
                <div class='contact-info'>
                    <span>Appointment Confirmation - KACES HOSPITAL</span>
                </div>
                <div class='top-links'>

                </div>
            </div>

            <header>
                <div class='logo-wrapper'>
                    <a href='index.html' class='logo-container'>
                        <img src='images/kaces_logo.svg?v=1.6' alt='KACES Logo' class='logo'>
                    </a>
                    <div class='tagline'><span class='blue'>Care</span> <span class='black'>You Can Trust</span></div>
                </div>
            </header>
            <section style='text-align: center;'>
                <h2>Appointment Booked Successfully!</h2>
                <p>Your appointment request has been sent to Dr. $doctor_name.</p>
                <p>You will receive an email confirmation once approved.</p>
                <br>

            </section>
        </body>
        </html>";
    }
    else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>
