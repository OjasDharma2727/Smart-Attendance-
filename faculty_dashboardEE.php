<?php
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$database = "abvgiet_portal";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Fetch all students
$sql = "SELECT * FROM students";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Faculty Dashboard</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <h2>Faculty Dashboard - Mark Attendance</h2>

  <form action="save_attendance.php" method="POST">
    <table border="1" cellpadding="10" cellspacing="0">
      <tr>
        <th>Sr. No</th>
        <th>Roll Number</th>
        <th>Name</th>
        <th>Status</th>
      </tr>

      <?php
      if ($result->num_rows > 0) {
        $sr = 1;
        while ($row = $result->fetch_assoc()) {
          echo "<tr>";
          echo "<td>" . $sr++ . "</td>";
          echo "<td><input type='hidden' name='roll_number[]' value='{$row['roll_number']}' />" . $row['roll_number'] . "</td>";
          echo "<td><input type='hidden' name='name[]' value='{$row['name']}' />" . $row['name'] . "</td>";
          echo "<td>
                  <select name='status[]' required>
                    <option value='Present'>Present</option>
                    <option value='Absent'>Absent</option>
                  </select>
                </td>";
          echo "</tr>";
        }
      } else {
        echo "<tr><td colspan='4'>No students found.</td></tr>";
      }
      ?>

    </table>
    <br />
    <button type="submit">Submit Attendance</button>
  </form>
</body>
</html>

<?php
$conn->close();
?>
