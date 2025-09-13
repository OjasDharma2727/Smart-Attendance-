<?php
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roll = $_POST['roll'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $semester = $_POST['semester'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT * FROM studentsre WHERE roll = ?");
    $check->bind_param("s", $roll);
    $check->execute();
    $check_result = $check->get_result();

    if ($check_result->num_rows > 0) {
        $message = "⚠️ Roll number already registered.";
    } else {
        $stmt = $conn->prepare("INSERT INTO studentsre (roll, name, email, semester, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $roll, $name, $email, $semester, $password);
        if ($stmt->execute()) {
            $message = "✅ Registration successful. <a href='student_login.html'>Login here</a>";
        } else {
            $message = "❌ Error: " . $stmt->error;
        }
        $stmt->close();
    }
    $check->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Student Registration - ABVGIET ECE</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #8e44ad, #9b59b6);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .form-box {
      background: white;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0,0,0,0.1);
      width: 300px;
      text-align: center;
    }
    h2 {
      margin-bottom: 20px;
      color: #4b0082;
    }
    input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 14px;
    }
    button {
      width: 100%;
      padding: 12px;
      background-color: #4CAF50;
      border: none;
      border-radius: 8px;
      color: white;
      font-size: 16px;
      cursor: pointer;
    }
    button:hover {
      background-color: #45a049;
    }
    .message {
      margin-top: 15px;
      color: #e74c3c;
    }
    .message a {
      color: #2c3e50;
      font-weight: bold;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="form-box">
    <h2>Student Registration</h2>

    <?php if (!empty($message)) echo "<div class='message'>$message</div>"; ?>

    <form method="POST">
      <input type="text" name="roll" placeholder="Roll Number" required>
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="semester" placeholder="Semester" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Register</button>
    </form>
  </div>
</body>
</html>
