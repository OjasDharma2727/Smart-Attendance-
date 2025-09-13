<?php
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");
$result = $conn->query("SELECT * FROM feedbackstudent ORDER BY submitted_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Feedback</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      background: linear-gradient(135deg, #e3f0ff 0%, #f9f9f9 100%);
      font-family: 'Segoe UI', 'Arial', sans-serif;
      margin: 0;
      padding: 0;
      color: #222;
    }
    .container {
      max-width: 950px;
      margin: 40px auto;
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 8px 32px rgba(25,118,210,0.13), 0 1.5px 8px #90caf9;
      padding: 36px 28px 28px 28px;
    }
    h2 {
      text-align: center;
      color: #1976d2;
      margin-bottom: 28px;
      font-size: 2.1rem;
      letter-spacing: 1px;
      font-weight: 700;
      text-shadow: 0 2px 8px #bbdefb33;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #f8fbff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 2px 8px 0 #e3f2fd;
      margin-top: 18px;
    }
    th, td {
      padding: 14px 10px;
      text-align: center;
      font-size: 1.05rem;
    }
    th {
      background: linear-gradient(90deg, #1976d2 60%, #42a5f5 100%);
      color: #fff;
      font-weight: 700;
      font-size: 1.08rem;
      letter-spacing: 0.5px;
      border: none;
    }
    tr:nth-child(even) {
      background: #e3f2fd;
    }
    tr:nth-child(odd) {
      background: #fff;
    }
    td {
      border-bottom: 1px solid #bbdefb;
    }
    td:last-child {
      font-size: 0.98rem;
      color: #607d8b;
    }
    @media (max-width: 800px) {
      .container {
        padding: 10px 2vw 10px 2vw;
      }
      table, thead, tbody, th, td, tr {
        display: block;
        width: 100%;
      }
      thead {
        display: none;
      }
      tr {
        margin-bottom: 18px;
        background: #f4f8fb;
        border-radius: 10px;
        box-shadow: 0 1px 4px #e3f2fd;
        padding: 10px 0;
      }
      td {
        border: none;
        position: relative;
        padding-left: 48%;
        text-align: left;
        font-size: 1.05rem;
        min-height: 36px;
      }
      td:before {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        width: 44%;
        white-space: nowrap;
        font-weight: bold;
        color: #1976d2;
        font-size: 0.98rem;
      }
      td:nth-child(1):before { content: "Roll No"; }
      td:nth-child(2):before { content: "Name"; }
      td:nth-child(3):before { content: "Semester"; }
      td:nth-child(4):before { content: "Feedback"; }
      td:nth-child(5):before { content: "Submitted At"; }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Student Feedback</h2>
    <table>
      <thead>
        <tr>
          <th>Roll No</th>
          <th>Name</th>
          <th>Semester</th>
          <th>Feedback</th>
          <th>Submitted At</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['roll_number']) ?></td>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td><?= htmlspecialchars($row['semester']) ?></td>
          <td><?= htmlspecialchars($row['feedback']) ?></td>
          <td><?= htmlspecialchars($row['submitted_at']) ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
