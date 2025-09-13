<?php
// MySQL connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "abvgiet_portal";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT); // encrypt password
$faculty_code = $_POST['faculty_code'];

// EE Department Faculty Code
$expected_code = "EEFACULTY2025";

$header = '<!DOCTYPE html>
<html>
<head>
  <title>Faculty Registration - EE</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@500;700&display=swap" rel="stylesheet">
</head>
<body style="margin:0;background:linear-gradient(135deg,#e0e7ff 0%,#f4f8fb 100%);font-family:\'Roboto\',Arial,sans-serif;">
  <div style="text-align:center;margin-top:4vh;">
    <img src="abv logo transparent.png" alt="ABVGIET Logo" style="width:60px;margin-bottom:0.5rem;">
    <div style="font-size:1.3rem;font-weight:700;color:#2d3a4a;margin-bottom:2vh;">ABVGIET EE Department</div>
  </div>';

$footer = '</body></html>';

// Check faculty code
if ($faculty_code !== $expected_code) {
  echo $header .
    '<div style="margin:3vh auto;max-width:400px;padding:1.5rem;background:#ffeaea;color:#b10000;border-radius:8px;text-align:center;font-size:1.1rem;box-shadow:0 2px 16px rgba(0,0,0,0.07);">
      ❌ Invalid Faculty Code. You are not allowed to register.<br>
      <a href="faculty_register_ee.html" style="color:#007bff;text-decoration:underline;">Go Back</a>
    </div>' .
    $footer;
  exit();
}

// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM faculty_ee WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
  echo $header .
    '<div style="margin:3vh auto;max-width:400px;padding:1.5rem;background:#fff3cd;color:#856404;border-radius:8px;text-align:center;font-size:1.1rem;box-shadow:0 2px 16px rgba(0,0,0,0.07);">
      ❌ Email already registered.<br>
      <a href="faculty_loginEE.html" style="color:#007bff;text-decoration:underline;">Login</a> or 
      <a href="faculty_registerEE.html" style="color:#007bff;text-decoration:underline;">Try Again</a>
    </div>' .
    $footer;
  $stmt->close();
  $conn->close();
  exit();
}
$stmt->close();

// Insert into database securely
$stmt = $conn->prepare("INSERT INTO faculty_ee (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $password);

if ($stmt->execute()) {
  echo $header .
    '<div style="margin:3vh auto;max-width:400px;padding:1.5rem;background:#eaffea;color:#207520;border-radius:8px;text-align:center;font-size:1.1rem;box-shadow:0 2px 16px rgba(0,0,0,0.07);">
      ✅ Registration successful!<br>
      <a href="faculty_loginEE.html" style="color:#007bff;text-decoration:underline;">Go to Login</a>
    </div>' .
    $footer;
} else {
  echo $header .
    '<div style="margin:3vh auto;max-width:400px;padding:1.5rem;background:#ffeaea;color:#b10000;border-radius:8px;text-align:center;font-size:1.1rem;box-shadow:0 2px 16px rgba(0,0,0,0.07);">
      ❌ Error: ' . htmlspecialchars($stmt->error) . '<br>
      <a href="faculty_registerEE.html" style="color:#007bff;text-decoration:underline;">Try Again</a>
    </div>' .
    $footer;
}

$stmt->close();
$conn->close();
?>
