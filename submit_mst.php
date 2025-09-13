<?php
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$semester = $_POST['semester'];
$subject = $_POST['subject'];
$marks = $_POST['marks'];

echo "<h2>MST Marks for " . htmlspecialchars($subject) . " ($semester)</h2>";
echo "<table border='1' cellpadding='10' style='border-collapse:collapse; width:50%; text-align:center;'>";
echo "<tr><th>Roll Number</th><th>Name</th><th>Marks</th></tr>";

// Loop through submitted marks
foreach ($marks as $roll_number => $mark) {

    // Get student name from 'students' table
    $stmtStudent = $conn->prepare("SELECT name FROM students WHERE roll_number = ?");
    $stmtStudent->bind_param("s", $roll_number);
    $stmtStudent->execute();
    $resultStudent = $stmtStudent->get_result();

    if ($resultStudent->num_rows == 0) {
        continue; // Skip if student not found
    }

    $student = $resultStudent->fetch_assoc();
    $name = $student['name'];

    // Check if marks already exist for this roll_number, semester, and subject
    $stmtCheck = $conn->prepare("SELECT * FROM mst_marks WHERE roll_number = ? AND semester = ? AND subject = ?");
    $stmtCheck->bind_param("sss", $roll_number, $semester, $subject);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();

    if ($resultCheck->num_rows > 0) {
        // Update existing marks
        $stmtUpdate = $conn->prepare("UPDATE mst_marks SET marks=? WHERE roll_number=? AND semester=? AND subject=?");
        $stmtUpdate->bind_param("isss", $mark, $roll_number, $semester, $subject);
        $stmtUpdate->execute();
    } else {
        // Insert new marks
        $stmtInsert = $conn->prepare("INSERT INTO mst_marks (roll_number, semester, subject, marks) VALUES (?, ?, ?, ?)");
        $stmtInsert->bind_param("sssi", $roll_number, $semester, $subject, $mark);
        $stmtInsert->execute();
    }

    // Display in table
    echo "<tr>
            <td>" . htmlspecialchars($roll_number) . "</td>
            <td>" . htmlspecialchars($name) . "</td>
            <td>" . htmlspecialchars($mark) . "</td>
          </tr>";
}

echo "</table>";
echo "<br><a href='mark_mst.php'>🔙 Back to MST Entry</a>";
?>
