<?php
$roll = $_GET['roll'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #e3f0ff 0%, #f9f9f9 100%);
      font-family: 'Segoe UI', 'Arial', sans-serif;
      margin: 0;
      padding: 0;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #222;
    }
    .container {
      background: #fff;
      padding: 48px 36px 38px 36px;
      border-radius: 28px;
      box-shadow: 0 8px 32px rgba(25,118,210,0.13), 0 1.5px 8px #90caf9;
      text-align: center;
      width: 420px;
      color: #1976d2;
      position: relative;
      overflow: hidden;
      border: 1.5px solid #e3f2fd;
    }
    h2 {
      color: #1976d2;
      margin-bottom: 30px;
      font-size: 2.1rem;
      letter-spacing: 1px;
      font-weight: 700;
      text-shadow: 0 2px 8px #bbdefb33;
    }
    .dashboard-links {
      display: flex;
      flex-direction: column;
      gap: 14px;
      margin-bottom: 18px;
    }
    .dashboard-links a {
      display: flex;
      align-items: center;
      justify-content: flex-start;
      gap: 12px;
      padding: 13px 18px;
      border-radius: 12px;
      background: linear-gradient(90deg, #e3f2fd 60%, #bbdefb 100%);
      color: #1976d2;
      text-decoration: none;
      font-weight: 600;
      font-size: 1.08rem;
      box-shadow: 0 2px 8px 0 rgba(25,118,210,0.06);
      transition: background 0.18s, color 0.18s, transform 0.15s;
      border: 1px solid #bbdefb;
      position: relative;
      z-index: 1;
    }
    .dashboard-links a i {
      font-size: 1.2em;
      min-width: 22px;
      text-align: center;
    }
    .dashboard-links a:hover {
      background: linear-gradient(90deg, #1976d2 60%, #42a5f5 100%);
      color: #fff;
      transform: translateY(-2px) scale(1.03);
      border: 1px solid #1976d2;
    }
    .footer {
      margin-top: 36px;
      font-size: 14px;
      color: #90a4ae;
      letter-spacing: 0.5px;
    }
    @media (max-width: 600px) {
      .container {
        width: 98vw;
        padding: 24px 4vw 24px 4vw;
      }
      h2 {
        font-size: 1.3rem;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Welcome Engineer 👨‍💻<br> Roll No: <?php echo htmlspecialchars($roll); ?></h2>
    <div class="dashboard-links">
      <a href="view_attendancestd.php?roll=<?php echo $roll; ?>"><i class="fas fa-check-circle"></i>View Attendance</a>
      <a href="view_mst.php?roll=<?php echo $roll; ?>"><i class="fas fa-chart-line"></i>View MST Marks</a>
      <a href="view_assignments.php?roll=<?php echo $roll; ?>"><i class="fas fa-book"></i>View Assignments</a>
      <a href="view_timetable.php?roll=<?php echo $roll; ?>"><i class="fas fa-calendar-alt"></i>View Time Table</a>
      <a href="lab_records.php?roll=<?php echo $roll; ?>"><i class="fas fa-flask"></i>Lab Records</a>
      <a href="notes_repository.php?roll=<?php echo $roll; ?>"><i class="fas fa-file-alt"></i>Notes Repository</a>
      <a href="semester_report.php?roll=<?php echo $roll; ?>"><i class="fas fa-table"></i>Monthly Attendance Report</a>
      <a href="feedbackstudent.php?roll=<?php echo $roll; ?>"><i class="fas fa-comment-dots"></i>Give Feedback</a>
      <a href="attendance_request.php?roll=<?php echo $roll; ?>"><i class="fas fa-user-clock"></i>Attendance Change Request</a>
      <a href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a>
    </div>
    <div class="footer">
      <p>ABVGIET ECE Student Panel</p>
    </div>
  </div>
</body>
</html>
