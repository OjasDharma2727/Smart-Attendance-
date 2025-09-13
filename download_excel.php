<?php
if (!isset($_GET['date']) || !isset($_GET['semester']) || !isset($_GET['subject'])) {
    die("Required parameters not provided.");
}

$date = $_GET['date'];
$semester = $_GET['semester'];
$subject = $_GET['subject'];

$conn = new mysqli("localhost", "root", "", "abvgiet_portal");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Excel headers
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Attendance_{$date}_{$subject}_Sem{$semester}.xls");
header("Pragma: no-cache");
header("Expires: 0");

// HTML table starts
echo "<table border='1' style='border-collapse: collapse; text-align: center;'>";

// College Header
echo "<tr><th colspan='7' style='font-size: 18px;'>Atal Bihari Vajpayee Government Institute of Engineering and Technology, Pragatinagar, Shimla</th></tr>";
echo "<tr><th colspan='7' style='font-size: 16px;'>ECE Department</th></tr>";
echo "<tr><th colspan='7'></th></tr>"; // spacer

// Attendance Info
echo "<tr><th colspan='7'>Date: $date | Semester: $semester | Subject: $subject</th></tr>";
echo "<tr><th>Sr. No</th><th>Roll Number</th><th>Name</th><th>Status</th><th>Date</th><th>Subject</th><th>Semester</th></tr>";

// Fetch data (UPDATED TABLE NAME → attendances)
$stmt = $conn->prepare("SELECT roll_number, name, status, date, subject, semester 
                        FROM attendances 
                        WHERE date = ? AND semester = ? AND subject = ?");
$stmt->bind_param("sss", $date, $semester, $subject);
$stmt->execute();
$result = $stmt->get_result();

$sr = 1;
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>$sr</td>";
        echo "<td>" . htmlspecialchars($row['roll_number']) . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['status']) . "</td>";
        echo "<td>" . htmlspecialchars($row['date']) . "</td>";
        echo "<td>" . htmlspecialchars($row['subject']) . "</td>";
        echo "<td>" . htmlspecialchars($row['semester']) . "</td>";
        echo "</tr>";
        $sr++;
    }
} else {
    echo "<tr><td colspan='7'>No records found.</td></tr>";
}

// OIC Signature Line
echo "<tr><td colspan='7'><br><br><strong>Signature (OIC): ____________________________</strong></td></tr>";

echo "</table>";
$conn->close();
?>
