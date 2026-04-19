<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Handle Department
    $department = isset($_POST['department']) ? $_POST['department'] : NULL;

    // Handle File Upload
    $photo = NULL;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($_FILES["photo"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Simple check for image
        $check = getimagesize($_FILES["photo"]["tmp_name"]);
        if ($check !== false) {
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $photo = $target_file;
            }
            else {
                echo "Sorry, there was an error uploading your file.";
            }
        }
        else {
            echo "File is not an image.";
        }
    }

    // Server-side Validation
    if (!preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/", $email)) {
        die("Error: Only @gmail.com addresses are allowed.");
    }

    if (!preg_match("/^\d{10}$/", $phone)) {
        die("Error: Phone number must be exactly 10 digits.");
    }

    // Check if email or phone already exists
    $checkQuery = "SELECT * FROM users WHERE email='$email' OR phone='$phone'";
    $result = $conn->query($checkQuery);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row['email'] == $email) {
            echo "<script>alert('ALREADY REGISTERED with this Email!'); window.location.href='register_staff.php';</script>";
        }
        else {
            echo "<script>alert('ALREADY REGISTERED with this Phone Number!'); window.location.href='register_staff.php';</script>";
        }
    }
    else {
        $sql = "INSERT INTO users (name, age, gender, phone, email, password, role, department, photo) VALUES ('$name', '$age', '$gender', '$phone', '$email', '$password', '$role', '$department', '$photo')";

        if ($conn->query($sql) === TRUE) {
            echo "Registration Successful! <a href='login_staff.php'>Login here</a>";
        }
        else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}
$conn->close();
?>
