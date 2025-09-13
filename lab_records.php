<?php
$roll = isset($_GET['roll']) ? $_GET['roll'] : null;

if (!$roll) {
    echo "Roll number not provided.";
    exit;
}

// Connect to DB
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch lab records
$sql = "SELECT * FROM lab_records WHERE roll = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $roll);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Lab Records</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #6dd5ed, #2193b0);
      color: #fff;
      text-align: center;
    }
    table {
      width: 90%;
      margin: 30px auto;
      border-collapse: collapse;
      background-color: #fff;
      color: #000;
      border-radius: 10px;
      overflow: hidden;
    }
    th, td {
      padding: 12px;
      border: 1px solid #ccc;
    }
    th {
      background-color: #2193b0;
      color: white;
    }
    h2 {
      margin-top: 30px;
    }
  </style>
</head>
<body>

<h2>Lab Records for Roll No: <?php echo htmlspecialchars($roll); ?></h2>

<?php if ($result->num_rows > 0): ?>
<table>
  <tr>
    <th>Subject</th>
    <th>Experiment</th>
    <th>Date</th>
    <th>Marks</th>
    <th>Remarks</th>
  </tr>
  <?php while ($row = $result->fetch_assoc()): ?>
  <tr>
    <td><?php echo htmlspecialchars($row['subject']); ?></td>
    <td><?php echo htmlspecialchars($row['experiment']); ?></td>
    <td><?php echo htmlspecialchars($row['date']); ?></td>
    <td><?php echo htmlspecialchars($row['marks']); ?></td>
    <td><?php echo htmlspecialchars($row['remarks']); ?></td>
  </tr>
  <?php endwhile; ?>
</table>
<?php else: ?>
<p>No lab records found.</p>
<?php endif; ?>

</body>
</html>
