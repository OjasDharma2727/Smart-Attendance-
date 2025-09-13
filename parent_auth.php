<?php
session_start();
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Sanitize inputs
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$student_roll = $_POST['student_roll'] ?? '';
$action = $_POST['action'] ?? '';

if ($action == "register") {
    // Hash password
    $hash = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO parents (name, email, password, student_roll) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $hash, $student_roll);

    if ($stmt->execute()) {
        $_SESSION['email'] = $email;
        $_SESSION['name'] = $name;
        $_SESSION['student_roll'] = $student_roll;
        header("Location: parent_dashboard.php");
        exit();
    } else {
        echo "Error: Email already exists or database error.";
    }

} elseif ($action == "login") {
    $stmt = $conn->prepare("SELECT id, name, password, student_roll FROM parents WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $db_name, $hashed, $db_roll);
        $stmt->fetch();

        if (password_verify($password, $hashed)) {
            $_SESSION['email'] = $email;
            $_SESSION['parent_id'] = $id;
            $_SESSION['name'] = $db_name;
            $_SESSION['student_roll'] = $db_roll;
            header("Location: parent_dashboard.php");
            exit();
        } else {
            echo "❌ Incorrect password.";
        }
    } else {
        echo "❌ Parent not found.";
    }
}
?>
