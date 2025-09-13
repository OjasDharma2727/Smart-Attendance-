<?php
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get semester and subject from URL (GET)
$semester = $_GET['semester'] ?? '';
$subject = $_GET['subject'] ?? '';

if (empty($semester) || empty($subject)) {
    die("Semester or Subject not specified.");
}

// Set headers for Excel download
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=mst_marks_{$semester}_{$subject}.xls");

// Column headers
echo "Roll Number\tName\tMarks\tSemester\n";

// Fetch MST marks with student names
$stmt = $conn->prepare("
    SELECT m.roll_number, s.name, m.marks, m.semester
    FROM mst_marks m
    LEFT JOIN students s ON m.roll_number = s.roll_number
    WHERE m.semester = ? AND m.subject = ?
    ORDER BY m.roll_number ASC
");
$stmt->bind_param("ss", $semester, $subject);
$stmt->execute();
$result = $stmt->get_result();

// Output data to Excel
while ($row = $result->fetch_assoc()) {
    echo "{$row['roll_number']}\t{$row['name']}\t{$row['marks']}\t{$row['semester']}\n";
}
exit;
?>
