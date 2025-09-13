<?php
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$selected_semester = $_POST['semester'] ?? '';

// Fetch MST records with student names for the selected semester
$mst_records = [];
if (!empty($selected_semester)) {
    $stmt = $conn->prepare("
        SELECT m.roll_number, s.name, m.subject, m.marks, m.semester
        FROM mst_marks m
        LEFT JOIN students s ON m.roll_number = s.roll_number
        WHERE m.semester = ?
        ORDER BY m.roll_number ASC
    ");
    $stmt->bind_param("s", $selected_semester);
    $stmt->execute();
    $mst_records = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View MST Marks</title>
    <style>
        body { font-family: Arial; padding: 30px; background-color: #f9f9f9; }
        h2, h3 { margin-bottom: 10px; }
        form, table { background: white; padding: 20px; border-radius: 10px; margin-top: 15px; box-shadow: 0px 2px 6px rgba(0,0,0,0.1); }
        select, button { padding: 10px; margin: 8px 0; font-size: 16px; width: 100%; }
        button { background: #3498db; color: white; border: none; border-radius: 6px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { padding: 12px; border: 1px solid #ccc; text-align: center; }
        th { background-color: #3498db; color: white; }
        .download-btn { display: inline-block; padding: 10px 20px; background-color: #2ecc71; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; margin-bottom: 15px; }
    </style>
</head>
<body>

<h2>📖 View MST Marks</h2>

<form method="post">
    <label>Semester:</label>
    <select name="semester" onchange="this.form.submit()">
        <option value="">-- Select Semester --</option>
        <?php
        $sems = ["1st","2nd","3rd","4th","5th","6th","7th","8th"];
        foreach ($sems as $sem) {
            echo "<option value='$sem'" . ($selected_semester == $sem ? " selected" : "") . ">$sem</option>";
        }
        ?>
    </select>
</form>

<?php if (!empty($selected_semester) && $mst_records->num_rows > 0): ?>
    <h3>📋 MST Marks - <?= htmlspecialchars($selected_semester) ?> Semester</h3>

    <?php
    // Get unique subjects for the download buttons
    $subjects = [];
    $mst_records->data_seek(0); // Reset pointer
    while ($row = $mst_records->fetch_assoc()) {
        $subjects[] = $row['subject'];
    }
    $subjects = array_unique($subjects);
    ?>

    <?php foreach ($subjects as $subject): ?>
        <a href="download_mst_excel.php?semester=<?= urlencode($selected_semester) ?>&subject=<?= urlencode($subject) ?>" class="download-btn">
            ⬇ Download <?= htmlspecialchars($subject) ?> Marks
        </a>
    <?php endforeach; ?>

    <table>
        <tr>
            <th>#</th>
            <th>Roll Number</th>
            <th>Name</th>
            <th>Subject</th>
            <th>Marks</th>
        </tr>
        <?php
        $sr = 1;
        $mst_records->data_seek(0); // Reset pointer again for table
        while ($row = $mst_records->fetch_assoc()):
        ?>
            <tr>
                <td><?= $sr++ ?></td>
                <td><?= htmlspecialchars($row["roll_number"]) ?></td>
                <td><?= htmlspecialchars($row["name"]) ?></td>
                <td><?= htmlspecialchars($row["subject"]) ?></td>
                <td><?= htmlspecialchars($row["marks"]) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php elseif (!empty($selected_semester)): ?>
    <p>No MST marks found for <?= htmlspecialchars($selected_semester) ?> semester.</p>
<?php endif; ?>

</body>
</html>
