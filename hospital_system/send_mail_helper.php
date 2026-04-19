<?php
// send_mail_helper.php

function sendAppointmentEmail($patient_id, $doctor_name, $date, $status, $prescription = '')
{
    global $conn;

    
    $sql = "SELECT email, name FROM users WHERE id='$patient_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $to = $user['email'];
        $subject = "Appointment Update - KACES HOSPITAL";
        $headers = "From: kaceshospital@gmail.com\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

        $prescription_html = !empty($prescription) ? "<div style='background: #fdf2f2; padding: 15px; border-left: 5px solid #A31E22; margin: 20px 0;'><strong>Doctor's Prescription/Message:</strong><br>$prescription</div>" : "";

        $message = "
        <html>
        <head>
            <title>Appointment Update</title>
        </head>
        <body>
            <h2>Hello, {$user['name']}</h2>
            <p>Your appointment with <strong>$doctor_name</strong> on <strong>$date</strong> has been updated.</p>
            <h3>Status: <span style='color: " . ($status == 'Approved' ? 'green' : 'red') . ";'>$status</span></h3>
            $prescription_html
            <p>Thank you for choosing KACES HOSPITAL.</p>
            <br>
            <p>Regards,<br>KACES Hospital Team</p>
        </body>
        </html>
        ";

        // Send Email
        // Note: This requires SMTP configuration in php.ini and sendmail.ini
        if (mail($to, $subject, $message, $headers)) {
            return true;
        }
        else {
            return false;
        }
    }
    return false;
}
?>
