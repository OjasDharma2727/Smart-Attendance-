<?php
session_start();
if (!isset($_SESSION['faculty_name'])) {
  header("Location: faculty_login.html");
  exit();
}
$name = $_SESSION['faculty_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Welcome Faculty</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="form-container">
    <h2>Welcome, <?php echo htmlspecialchars($name); ?> 👋</h2>
    <p>You have successfully logged in.</p>
    <a href="logout.php" class="btn">Logout</a>
  </div>
</body>
</html>
