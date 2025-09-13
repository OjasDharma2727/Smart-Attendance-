<?php
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$roll = $_GET['roll'];
$sql = "SELECT date, subject_code, time_slot, status FROM attendance WHERE roll_number='$roll' ORDER BY date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Student Attendance</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f3f4f6;
      padding: 30px;
    }
    h2 {
      color: #4b0082;
    }
    table {
      border-collapse: collapse;
      width: 100%;
      background: white;
    }
    th, td {
      padding: 10px;
      text-align: center;
      border: 1px solid #ccc;
    }
    th {
      background: #7b2ff7;
      color: white;
    }
  </style>
</head>
<body>
  <h2>Attendance for Roll No: <?php echo htmlspecialchars($roll); ?></h2>
  <table>
    <tr>
      <th>Date</th>
      <th>Subject</th>
      <th>Time Slot</th>
      <th>Status</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['date']; ?></td>
      <td><?php echo $row['subject_code']; ?></td>
      <td><?php echo $row['time_slot']; ?></td>
      <td><?php echo $row['status']; ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
