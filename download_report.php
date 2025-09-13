<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "abvgiet_portal";

// Connect to DB
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$semester = isset($_GET['semester']) ? $_GET['semester'] : '';

// Map numeric to text semester
$semester_map = [
  "1" => "1st", "2" => "2nd", "3" => "3rd", "4" => "4th",
  "5" => "5th", "6" => "6th", "7" => "7th", "8" => "8th"
];
$semester_name = isset($semester_map[$semester]) ? $semester_map[$semester] : '';

if (empty($semester_name)) {
  die("Semester not specified.");
}

// Current month for header only
$month_name = date("F");
$year = date('Y');

// Excel download headers
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Attendance_Report_{$month_name}_Semester_{$semester_name}.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Start of table
echo "<table border='1' style='border-collapse: collapse; text-align: center; font-size:12px;'>";

// Header Info
echo "<tr><th colspan='20' style='font-size:18px; text-align:center;'><strong>Atal Bihari Vajpayee Government Institute of Engineering & Technology, Pragatinagar (Shimla)</strong></th></tr>";
echo "<tr><th colspan='20' style='font-size:16px; text-align:center;'><strong>Department of Electronics and Communication Engineering</strong></th></tr>";
echo "<tr><th colspan='20' style='font-size:15px; text-align:center;'><strong>Attendance Report till date (Current Month: $month_name $year) | Semester: $semester_name</strong></th></tr>";
echo "<tr><td colspan='20'>&nbsp;</td></tr>";

// Get distinct subjects for the semester (cumulative)
$sql_subjects = "SELECT DISTINCT subject FROM attendances WHERE semester = '$semester_name' LIMIT 8";
$result_subjects = $conn->query($sql_subjects);

$subjects = [];
if ($result_subjects->num_rows > 0) {
  while ($row = $result_subjects->fetch_assoc()) {
    $subjects[] = $row['subject'];
  }
} else {
  echo "<tr><td colspan='30'>No attendance data found for semester $semester_name.</td></tr>";
  echo "</table>";
  exit();
}

// Table headers
echo "<tr>
        <th rowspan='2'>Sr. No.</th>
        <th rowspan='2'>Roll Number</th>
        <th rowspan='2'>Name</th>";
foreach ($subjects as $subject) {
  echo "<th colspan='3'>$subject</th>";
}
echo "</tr><tr>";
foreach ($subjects as $subject) {
  echo "<th>Total</th><th>Present</th><th>%</th>";
}
echo "</tr>";

// Student rows (cumulative attendance)
$sql_students = "SELECT DISTINCT roll_number, name FROM attendances 
                 WHERE semester = '$semester_name'
                 ORDER BY roll_number";
$result_students = $conn->query($sql_students);

$sr_no = 1;

if ($result_students->num_rows > 0) {
  while ($student = $result_students->fetch_assoc()) {
    $roll = $student['roll_number'];
    $name = $student['name'];

    echo "<tr>";
    echo "<td>$sr_no</td>";
    echo "<td style='mso-number-format:\"\\@\";'>$roll</td>";
    echo "<td>$name</td>";

    foreach ($subjects as $subject) {
      $sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN LOWER(status) = 'present' THEN 1 ELSE 0 END) as present 
              FROM attendances 
              WHERE roll_number = '$roll' 
                AND semester = '$semester_name' 
                AND subject = '$subject'";
      $res = $conn->query($sql);
      $data = $res->fetch_assoc();

      $total = $data['total'];
      $present = $data['present'];
      $percent = ($total > 0) ? round(($present / $total) * 100, 2) : 0;
      $style = ($percent < 75) ? "style='background-color: #f8d7da; font-weight: bold;'" : "";

      echo "<td>$total</td><td>$present</td><td $style>{$percent}%</td>";
    }
    echo "</tr>";
    $sr_no++;
  }

  // Subject teacher signatures
  echo "<tr><td colspan='3'><strong>Subject Teacher Signatures</strong></td>";
  foreach ($subjects as $subject) {
    echo "<td colspan='3' style='text-align: center; height: 50px; vertical-align: bottom;'>
            <strong>$subject</strong><br><br>_______________________
          </td>";
  }
  echo "</tr>";

  // OIC Signature
  echo "<tr><td colspan='20' style='text-align:right; padding-top:20px;'><strong>Signature of OIC: _______________________</strong></td></tr>";
}

echo "</table>";
$conn->close();
?>
