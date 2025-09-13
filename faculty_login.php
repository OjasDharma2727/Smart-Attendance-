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

// Check if email exists
$stmt = $conn->prepare("SELECT id, name, password FROM faculty WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 1) {
    $stmt->bind_result($id, $name, $hashed_password);
    $stmt->fetch();

    if (password_verify($password_input, $hashed_password)) {
        $_SESSION['faculty_name'] = $name;
        header("Location: faculty_dashboard.html");
        exit();
    } else {
        echo "❌ Incorrect password";
    }
} else {
    echo "❌ Email not found";
}

$stmt->close();
$conn->close();
?>
