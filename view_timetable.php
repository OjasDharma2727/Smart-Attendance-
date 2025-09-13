<?php
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch semester options
$semesters = [];
$sem_result = $conn->query("SELECT DISTINCT semester FROM timetable ORDER BY semester ASC");
while ($row = $sem_result->fetch_assoc()) $semesters[] = $row['semester'];

$semester_selected = $_GET['semester'] ?? ($semesters[0] ?? '');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>📅 View Timetable</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body { font-family: 'Segoe UI', sans-serif; padding: 20px; background: #f4f7fa; }
header { text-align: center; margin-bottom: 30px; }
header h1 { margin: 0; font-size: 22px; }
header h2 { margin: 5px 0; font-size: 18px; color: #555; }

.top-controls { margin-bottom: 20px; }
select, button { padding: 8px 12px; font-size: 16px; margin: 5px; border-radius: 6px; border: 1px solid #ccc; }
.back-btn { float: right; margin-bottom: 10px; }

table { width: 100%; border-collapse: collapse; background-color: white; margin-top: 20px; border-radius: 6px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: center; }
th { background-color: #3498db; color: white; }

@media (max-width: 768px) {
    table, thead, tbody, th, td, tr { display: block; }
    th { text-align: left; }
    tr { margin-bottom: 20px; }
    td { text-align: left; padding-left: 50%; position: relative; }
    td::before { position: absolute; left: 10px; width: 45%; padding-right: 10px; white-space: nowrap; font-weight: bold; }
    td:nth-of-type(1)::before { content: "Day"; }
    td:nth-of-type(2)::before { content: "Time Slot"; }
    td:nth-of-type(3)::before { content: "Subject"; }
    td:nth-of-type(4)::before { content: "Room"; }
    td:nth-of-type(5)::before { content: "Faculty"; }
}
</style>
</head>
<body>

<header>
    <h1>Atal Bihari Vajpayee Government Institute of Engineering & Technology, Pragatinagar (Shimla)</h1>
    <h2>Department of Electronics and Communication Engineering</h2>
</header>

<a href="student_dashboard.html" class="back-btn"><button>⬅️ Back to Dashboard</button></a>

<h3>📅 View Timetable</h3>

<form method="GET" class="top-controls">
    <label for="semester">Select Semester:</label>
    <select name="semester" id="semester" onchange="this.form.submit()">
        <?php foreach ($semesters as $sem): ?>
            <option value="<?= $sem ?>" <?= $sem === $semester_selected ? 'selected' : '' ?>><?= $sem ?></option>
        <?php endforeach; ?>
    </select>
</form>

<?php if ($semester_selected): ?>
    <h3>Showing Timetable for Semester <?= htmlspecialchars($semester_selected) ?></h3>

    <table>
        <tr>
            <th>Day</th>
            <th>Time Slot</th>
            <th>Subject</th>
            <th>Room</th>
            <th>Faculty</th>
        </tr>

        <?php
        $stmt = $conn->prepare("SELECT day, time_slot, subject, room, faculty FROM timetable WHERE semester=? ORDER BY FIELD(day, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'), time_slot ASC");
        $stmt->bind_param("s", $semester_selected);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
            <tr>
                <td><?= htmlspecialchars($row['day']) ?></td>
                <td><?= htmlspecialchars($row['time_slot']) ?></td>
                <td><?= htmlspecialchars($row['subject']) ?></td>
                <td><?= htmlspecialchars($row['room']) ?></td>
                <td><?= htmlspecialchars($row['faculty']) ?></td>
            </tr>
        <?php endwhile; else: ?>
            <tr><td colspan="5">No timetable records found for this semester.</td></tr>
        <?php endif; ?>
    </table>
<?php else: ?>
    <p>Please select a semester to view the timetable.</p>
<?php endif; ?>

</body>
</html>
