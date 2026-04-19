<?php
session_start();
$error = "";
$authenticated = isset($_SESSION["portal_authenticated"]) && $_SESSION["portal_authenticated"] === true;
if (isset($_GET["logout"])) { session_destroy(); header("Location: index.html"); exit(); }
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    include "db_connect.php";
    $email = trim($_POST["email"]); $password = trim($_POST["password"]);
    $result = $conn->query("SELECT config_value FROM system_config WHERE config_key = 'gate_email' LIMIT 1");
    $gate_email = ($result && $row = $result->fetch_assoc()) ? $row["config_value"] : "";
    $result2 = $conn->query("SELECT config_value FROM system_config WHERE config_key = 'gate_password' LIMIT 1");
    $gate_hash = ($result2 && $row2 = $result2->fetch_assoc()) ? $row2["config_value"] : "";
    if ($email === $gate_email && password_verify($password, $gate_hash)) { $_SESSION["portal_authenticated"] = true; $authenticated = true; } 
    else { $error = "Invalid hospital credentials. Access denied."; }
    $conn->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Staff Portal - KACES HOSPITAL</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css?v=1.6">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        body { margin:0; font-family: "Open Sans", sans-serif; }
        .portal-bg { min-height: 100vh; display: flex; flex-direction: column; background: linear-gradient(135deg, #003366 0%, #1a1a2e 100%); }
        .portal-topbar { padding: 15px 5%; display: flex; align-items: center; gap: 10px; background: rgba(255,255,255,0.08); }
        .portal-topbar img { height: 45px; background: rgba(255,255,255,0.9); padding: 5px; border-radius: 8px; }
        .portal-topbar span { color: #fff; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; }
        .portal-body { display: flex; align-items: center; justify-content: center; flex: 1; padding: 40px 20px; }
        .portal-card { background: #fff; padding: 50px 45px; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.35); width: 100%; max-width: 440px; text-align: center; }
        .portal-card .icon { font-size: 3rem; margin-bottom: 10px; }
        .portal-card h2 { color: #003366; font-size: 1.6rem; margin-bottom: 5px; }
        .portal-card h2::after { display: none; }
        .portal-card .subtitle { color: #666; font-size: 0.9rem; margin-bottom: 28px; line-height: 1.6; }
        .portal-card label { display: block; text-align: left; font-size: 0.8rem; font-weight: 700; color: #003366; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; }
        .portal-card input[type=email], .portal-card input[type=password] { width: 100%; padding: 12px 14px; border: 2px solid #dee2e6; border-radius: 6px; font-size: 1rem; margin-bottom: 18px; box-sizing: border-box; transition: border-color 0.2s; }
        .portal-card input:focus { outline: none; border-color: #003366; }
        .portal-card button { width: 100%; padding: 14px; background: #003366; color: #fff; border: none; border-radius: 6px; font-size: 1rem; font-weight: 700; text-transform: uppercase; cursor: pointer; transition: background 0.2s; letter-spacing: 0.5px; }
        .portal-card button:hover { background: #002244; }
        .error-msg { background: #fff0f0; border-left: 4px solid #A31E22; color: #A31E22; padding: 12px 16px; border-radius: 4px; font-size: 0.88rem; margin-bottom: 18px; font-weight: 600; text-align: left; }
        .back-link { display: inline-block; margin-top: 16px; color: #888; font-size: 0.85rem; text-decoration: none; }
        .back-link:hover { color: #003366; }
        .portal-btn-group { display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; margin-top: 10px; }
        .portal-btn { padding: 16px 28px; border-radius: 8px; font-size: 1rem; font-weight: 700; text-decoration: none; text-transform: uppercase; letter-spacing: 0.5px; transition: all 0.25s; display: inline-block; }
        .portal-btn-blue { background: #003366; color: #fff; }
        .portal-btn-blue:hover { background: #002244; transform: translateY(-2px); }
        .portal-btn-red { background: #A31E22; color: #fff; }
        .portal-btn-red:hover { background: #8A171B; transform: translateY(-2px); }
        .portal-util { margin-top: 22px; }
        .portal-util a { color: #888; font-size: 0.85rem; text-decoration: none; margin: 0 8px; }
        .portal-util a:hover { color: #003366; }
    </style>
</head>
<body>
<?php if ($authenticated): ?>
<div class="portal-bg">
    <div class="portal-topbar"><a href="index.html" class="logo-container"><img src="images/kaces_logo.svg?v=1.6" alt="KACES Logo" class="logo"></a><span>Staff Portal - Access Granted</span></div>
    <div class="portal-body"><div class="portal-card"><div class="icon"></div><h2>Access Granted</h2><p class="subtitle">You have been verified as authorized hospital staff.<br>Please select an option below.</p><div class="portal-btn-group"><a href="login_staff.php" class="portal-btn portal-btn-blue">Staff Login</a><a href="register_staff.php" class="portal-btn portal-btn-red">Doctor Registration</a></div><div class="portal-util"><a href="?logout=1">Lock Portal</a><a href="index.html">Home</a></div></div></div>
</div>
<?php else: ?>
<div class="portal-bg">
    <div class="portal-topbar"><a href="index.html" class="logo-container"><img src="images/kaces_logo.svg?v=1.6" alt="KACES Logo" class="logo"></a><span>Staff Portal</span></div>
    <div class="portal-body"><div class="portal-card"><div class="icon"></div><h2>Staff Portal</h2><p class="subtitle">This area is restricted to authorized hospital personnel only. Enter the hospital credentials to proceed.</p><?php if ($error): ?><div class="error-msg"><?= htmlspecialchars($error) ?></div><?php endif; ?><form method="POST"><label>Hospital Email</label><input type="email" name="email" placeholder="enter with hospital mail ID" required><label>Portal Password</label><input type="password" name="password" placeholder="Enter portal password" required><button type="submit">Verify &amp; Enter Portal</button></form><a href="index.html" class="back-link">Back to Home</a></div></div>
</div>
<?php endif; ?>
</body>
</html>
