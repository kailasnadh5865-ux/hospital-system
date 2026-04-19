<?php
include 'db_connect.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT * FROM users WHERE role='Doctor'";
if (!empty($search)) {
    $sql .= " AND (name LIKE '%$search%' OR department LIKE '%$search%')";
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Find a Doctor - KACES HOSPITAL</title>
    <meta charset="UTF-8">
    <title>Find a Doctor - KACES HOSPITAL</title>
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

    <div class="container">
        <h2>Find a Doctor</h2>
        <h3 style="text-align: center; color: var(--primary-maroon); margin-top: -30px; margin-bottom: 20px; font-size: 1.2rem; text-transform: uppercase; letter-spacing: 2px;">Available Doctors</h3>
        <p style="text-align: center;">Browse our team of specialists</p>

        <div class="search-container">
            <form method="GET">
                <input type="text" name="search" placeholder="Search by name or specialty..." value="<?php echo htmlspecialchars($search); ?>">
            </form>
        </div>

        <div class="doctor-grid">
            <?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $photo = !empty($row['photo']) ? $row['photo'] : 'https://via.placeholder.com/300x250?text=No+Photo';
        $is_available = $row['availability'] == 1;

        echo "<div class='doctor-card'>
                            <img src='{$photo}' alt='{$row['name']}'>
                            <div class='doctor-card-content'>
                                <div style='display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;'>
                                    <h4 style='margin: 0;'>Dr. {$row['name']}</h4>
                                    <span style='font-size: 0.7rem; font-weight: bold; padding: 2px 8px; border-radius: 10px; background: " . ($is_available ? "#e8f5e9; color: #2e7d32;" : "#fbe9e7; color: #d32f2f;") . ";'>
                                        " . ($is_available ? "Available" : "Not Available") . "
                                    </span>
                                </div>
                                <p class='designation'>{$row['department']}</p>";

        if ($is_available) {
            echo "<a href='book_appointment.php?doctor=" . urlencode("Dr. " . $row['name']) . "' class='btn-book'>Book Appointment</a>";
        }
        else {
            echo "<button class='btn-book' style='background-color: #ccc; cursor: not-allowed; opacity: 0.7;' disabled>Not Available</button>";
        }

        echo "</div>
              </div>";
    }
}
else {
    echo "<p style='grid-column: 1/-1; text-align: center; padding: 40px; color: #64748b;'>No doctors found matching your search.</p>";
}
?>
        </div>
    </div>

    <footer>
        <div class="footer-content">
            <div class="footer-col">
                <h4>KACES Hospital</h4>
                <p>Leading the way in medical excellence and compassionate patient care since 1990.</p>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>

                    <li><a href="find_doctor.php" style="color: #ccc;">Find a Doctor</a></li>
                    <li><a href="book_appointment.php" style="color: #ccc;">Book Appointment</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact Us</h4>
                <p>NH-66, Kuntikan,<br>Mangaluru, Karnataka - 575004</p>
                <p>Phone: +91 824 222 5533</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 KACES Hospital Management System. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>
