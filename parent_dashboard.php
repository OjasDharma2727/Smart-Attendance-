<?php
session_start();
if (!isset($_SESSION['email'])) {
  header("Location: parent_login.php");
  exit;
}
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");

// Fetch student roll number (still used internally)
$parent_email = $_SESSION['email'];
$stmt = $conn->prepare("SELECT student_roll FROM parents WHERE email = ?");
$stmt->bind_param("s", $parent_email);
$stmt->execute();
$stmt->bind_result($roll);
$stmt->fetch();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Parent Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #e3f0ff 0%, #f9f9f9 100%);
      font-family: 'Segoe UI', 'Arial', sans-serif;
      min-height: 100vh;
    }
    .header-bar {
      background: linear-gradient(90deg, #1976d2 60%, #42a5f5 100%);
      color: #fff;
      padding: 32px 0 24px 0;
      border-radius: 0 0 32px 32px;
      box-shadow: 0 6px 24px 0 rgba(25, 118, 210, 0.08);
      text-align: center;
      margin-bottom: 40px;
      position: relative;
    }
    .logout-btn {
      position: absolute;
      right: 40px;
      top: 32px;
      background: #fff;
      color: #1976d2;
      border: none;
      font-weight: 600;
      border-radius: 24px;
      padding: 8px 24px;
      transition: background 0.2s, color 0.2s;
      box-shadow: 0 2px 8px 0 rgba(25, 118, 210, 0.08);
    }
    .logout-btn:hover {
      background: #1976d2;
      color: #fff;
    }
    .dashboard-container {
      max-width: 1100px;
      margin: 0 auto 40px auto;
      padding: 0 16px;
    }
    .card-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 32px;
      justify-content: center;
      margin-top: 0;
    }
    .dashboard-card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 4px 24px 0 rgba(25, 118, 210, 0.08);
      flex: 1 1 300px;
      min-width: 300px;
      max-width: 340px;
      padding: 36px 28px 28px 28px;
      text-align: center;
      transition: transform 0.18s, box-shadow 0.18s;
      position: relative;
      overflow: hidden;
    }
    .dashboard-card:hover {
      transform: translateY(-6px) scale(1.03);
      box-shadow: 0 8px 32px 0 rgba(25, 118, 210, 0.16);
    }
    .dashboard-card .icon {
      font-size: 2.8rem;
      margin-bottom: 18px;
      display: block;
    }
    .dashboard-card .card-title {
      font-size: 1.35rem;
      font-weight: 700;
      margin-bottom: 18px;
      color: #1976d2;
    }
    .dashboard-card .btn {
      font-size: 1.1rem;
      padding: 10px 0;
      border-radius: 8px;
      font-weight: 600;
      margin-top: 10px;
    }
    .dashboard-card.feedback {
      background: linear-gradient(120deg, #fffbe7 60%, #fffde7 100%);
      border: 2px solid #ffe082;
    }
    .dashboard-card.feedback .card-title {
      color: #f9a825;
    }
    .dashboard-card.feedback .btn {
      background: #f9a825;
      color: #fff;
      border: none;
    }
    .dashboard-card.feedback .btn:hover {
      background: #ffd54f;
      color: #333;
    }
    textarea {
      resize: none;
      border-radius: 8px;
      border: 1px solid #bdbdbd;
      font-size: 1rem;
      padding: 10px;
      margin-bottom: 10px;
    }
    @media (max-width: 900px) {
      .card-grid {
        flex-direction: column;
        gap: 24px;
        align-items: center;
      }
      .dashboard-card {
        max-width: 95vw;
      }
      .logout-btn {
        right: 16px;
        top: 16px;
      }
    }
  </style>
</head>
<body>
  <div class="header-bar">
    <a href="logout.php" class="logout-btn">Logout</a>
    <h2 class="mb-2" style="font-size:2.2rem;letter-spacing:1px;">👨‍👩‍👧 Parent Dashboard</h2>
    <div style="font-size:1.15rem;font-weight:500;">
      Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!
    </div>
  </div>
  <div class="dashboard-container">
    <div class="card-grid">
      <!-- Attendance Card -->
      <div class="dashboard-card">
        <span class="icon" style="color:#1976d2;">📅</span>
        <div class="card-title">Attendance</div>
        <a href="semester_report.php?semester=<?php echo urlencode($parent['semester'] ?? ''); ?>&roll=<?php echo $roll; ?>" class="btn btn-primary w-100">View Attendance</a>
      </div>
      <!-- Marks Card -->
      <div class="dashboard-card">
        <span class="icon" style="color:#388e3c;">📈</span>
        <div class="card-title" style="color:#388e3c;">MST Marks</div>
        <a href="view_mst.php?roll=<?php echo $roll; ?>" class="btn btn-success w-100">View Marks</a>
      </div>
      <!-- Feedback Card -->
      <div class="dashboard-card feedback">
        <span class="icon">📝</span>
        <div class="card-title">Feedback</div>
        <form method="POST" action="submit_feedback.php" class="mt-2">
          <input type="hidden" name="parent_name" value="<?php echo htmlspecialchars($parent['name'] ?? $_SESSION['name']); ?>">
          <input type="hidden" name="student_roll" value="<?php echo htmlspecialchars($roll); ?>">
          <textarea name="message" class="form-control mb-2" rows="3" placeholder="Enter your feedback" required></textarea>
          <button class="btn w-100" type="submit">Submit Feedback</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
