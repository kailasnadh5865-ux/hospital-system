<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Verify Password
        if (password_verify($password, $row['password'])) {

            // STRICT ROLE CHECK
            $selected_role = $_POST['role'];
            $db_role = $row['role'];

            if ($selected_role != $db_role) {
                echo "<script>alert('Error: Incorrect Role selected! You are registered as $db_role.'); window.location.href='login.html';</script>";
                exit();
            }

            // If Role Matches, Create Session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] == "Admin") {
                header("Location: admin_dashboard.php");
            }
            elseif ($row['role'] == "Doctor") {
                header("Location: doctor_dashboard.php");
            }
            else {
                header("Location: patient_dashboard.php");
            }
            exit();
        }
        else {
            echo "<script>alert('Invalid Password!'); window.location.href='login.html';</script>";
        }
    }
    else {
        echo "<script>alert('Error: No user found with this email!'); window.location.href='login.html';</script>";
    }
}
$conn->close();
?>
