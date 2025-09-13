<?php
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roll = $_POST['roll'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($roll) || empty($password)) {
        $error = "Please enter both Roll Number and Password.";
    } else {
        // Use updated table and column names
        $stmt = $conn->prepare("SELECT * FROM studentstre WHERE roll_number = ?");
        $stmt->bind_param("s", $roll);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                // Login successful, redirect to dashboard
                header("Location: student_dashboard.php?roll=" . urlencode($roll));
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "Roll number not found.";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Student Login - ABVGIET</title>
  <style>
    body {
      background: linear-gradient(to right, #8e2de2, #4a00e0);
      font-family: sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .login-box {
      background: #fff;
      padding: 30px 40px;
      border-radius: 15px;
      width: 350px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }
    h2 {
      color: #4a00e0;
      margin-bottom: 20px;
    }
    input {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 10px;
      font-size: 16px;
    }
    button {
      width: 100%;
      padding: 12px;
      background: #fdd835;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      font-size: 16px;
      cursor: pointer;
      margin-top: 10px;
    }
    .error {
      color: red;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

  <form class="login-box" method="POST" action="">
    <h2>Student Login</h2>

    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>

    <input type="text" name="roll" placeholder="Roll Number" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>

</body>
</html> 