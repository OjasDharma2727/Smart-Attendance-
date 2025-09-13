<?php
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT student_roll, parent_name, message, date 
        FROM parent_feedback ORDER BY date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Parent Feedback</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #e3f0ff 0%, #f9f9f9 100%);
      font-family: 'Segoe UI', 'Arial', sans-serif;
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
    .card {
      border-radius: 18px;
      box-shadow: none;
      border: none;
      background: transparent;
      padding: 0;
    }
    h3 {
      text-align: center;
      color: #1976d2;
      margin-bottom: 28px;
      font-size: 2.1rem;
      letter-spacing: 1px;
      font-weight: 700;
      text-shadow: 0 2px 8px #bbdefb33;
    }
    .table {
      background: #f8fbff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 2px 8px 0 #e3f2fd;
      margin-top: 18px;
    }
    .table thead th {
      background: linear-gradient(90deg, #1976d2 60%, #42a5f5 100%) !important;
      color: #fff;
      font-weight: 700;
      font-size: 1.08rem;
      letter-spacing: 0.5px;
      border: none;
    }
    .table-striped > tbody > tr:nth-of-type(even) {
      background: #e3f2fd;
    }
    .table-striped > tbody > tr:nth-of-type(odd) {
      background: #fff;
    }
    .table td, .table th {
      vertical-align: middle;
      font-size: 1.05rem;
      text-align: center;
    }
    .table td {
      border-bottom: 1px solid #bbdefb;
    }
    .table td:last-child {
      font-size: 0.98rem;
      color: #607d8b;
    }
    @media (max-width: 800px) {
      .container {
        padding: 10px 2vw 10px 2vw;
      }
      .table, thead, tbody, th, td, tr {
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
      td:nth-child(1):before { content: "Student Roll"; }
      td:nth-child(2):before { content: "Parent Name"; }
      td:nth-child(3):before { content: "Message"; }
      td:nth-child(4):before { content: "Submitted At"; }
    }
  </style>
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card p-4">
    <h3 class="mb-3">📬 Parent Feedback Records</h3>
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>Student Roll</th>
          <th>Parent Name</th>
          <th>Message</th>
          <th>Submitted At</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($row['student_roll']); ?></td>
              <td><?php echo htmlspecialchars($row['parent_name']); ?></td>
              <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
              <td><?php echo $row['date']; ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="4" class="text-center">No feedback yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
<?php $conn->close(); ?>
