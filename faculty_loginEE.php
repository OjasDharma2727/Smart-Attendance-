<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "abvgiet_portal";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form input
$email = $_POST['email'];
$password_input = $_POST['password'];

// Check if email exists in faculty_ee
$stmt = $conn->prepare("SELECT id, name, password FROM faculty_ee WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 1) {
    $stmt->bind_result($id, $name, $hashed_password);
    $stmt->fetch();

    if (password_verify($password_input, $hashed_password)) {
        $_SESSION['faculty_name'] = $name;
        $_SESSION['faculty_id'] = $id;
        header("Location: faculty_dashboardEE.html"); // redirect to EE faculty dashboard
        exit();
    } else {
        echo "<script>alert('❌ Incorrect Password'); window.location.href='faculty_login_ee.html';</script>";
    }
} else {
    echo "<script>alert('❌ Email not found'); window.location.href='faculty_login_ee.html';</script>";
}

$stmt->close();
$conn->close();
?>
