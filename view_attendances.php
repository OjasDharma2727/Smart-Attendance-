<?php
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch dropdown options
$dates = [];
$semesters = [];
$subjects = [];

$date_result = $conn->query("SELECT DISTINCT date FROM attendances ORDER BY date DESC");
while ($row = $date_result->fetch_assoc()) {
    $dates[] = $row['date'];
}

$sem_result = $conn->query("SELECT DISTINCT semester FROM attendances ORDER BY semester ASC");
while ($row = $sem_result->fetch_assoc()) {
    $semesters[] = $row['semester'];
}

$sub_result = $conn->query("SELECT DISTINCT subject FROM attendances ORDER BY subject ASC");
while ($row = $sub_result->fetch_assoc()) {
    $subjects[] = $row['subject'];
}

$date_selected = $_GET['date'] ?? ($dates[0] ?? '');
$semester_selected = $_GET['semester'] ?? ($semesters[0] ?? '');
$subject_selected = $_GET['subject'] ?? ($subjects[0] ?? '');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>📋 View Attendance</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f4f4f4; }
        header { text-align: center; margin-bottom: 30px; }
        header h1 { margin: 0; font-size: 22px; }
        header h2 { margin: 5px 0; font-size: 18px; }
        .top-controls { margin-bottom: 20px; }
        select, button { padding: 8px 12px; font-size: 16px; margin: 5px; }
        .back-btn { float: right; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; background-color: white; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background-color: #3498db; color: white; }
        .edit-btn { background-color: #f39c12; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; }
        footer { margin-top: 50px; text-align: right; font-size: 16px; font-style: italic; }
        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr { display: block; }
            th { text-align: left; }
            tr { margin-bottom: 20px; }
            td { text-align: left; padding-left: 50%; position: relative; }
            td::before { position: absolute; left: 10px; width: 45%; padding-right: 10px; white-space: nowrap; font-weight: bold; }
            td:nth-of-type(1)::before { content: "Sr. No"; }
            td:nth-of-type(2)::before { content: "Roll Number"; }
            td:nth-of-type(3)::before { content: "Name"; }
            td:nth-of-type(4)::before { content: "Status"; }
            td:nth-of-type(5)::before { content: "Date"; }
            td:nth-of-type(6)::before { content: "Time Slot"; }
            td:nth-of-type(7)::before { content: "Actions"; }
        }
    </style>
</head>
<body>

<header>
    <h1>Atal Bihari Vajpayee Government Institute of Engineering & Technology, Pragatinagar (Shimla)</h1>
    <h2>Department of Electronics and Communication Engineering</h2>
</header>

<a href="faculty_dashboard.html" class="back-btn">
    <button>⬅️ Back to Dashboard</button>
</a>

<h3>📋 View Attendance</h3>

<form method="GET" action="" class="top-controls">
    <label for="date">Select Date:</label>
    <select name="date" id="date" onchange="this.form.submit()">
        <?php foreach ($dates as $date): ?>
            <option value="<?= $date ?>" <?= $date === $date_selected ? 'selected' : '' ?>><?= $date ?></option>
        <?php endforeach; ?>
    </select>

    <label for="semester">Semester:</label>
    <select name="semester" id="semester" onchange="this.form.submit()">
        <?php foreach ($semesters as $sem): ?>
            <option value="<?= $sem ?>" <?= $sem === $semester_selected ? 'selected' : '' ?>><?= $sem ?></option>
        <?php endforeach; ?>
    </select>

    <label for="subject">Subject:</label>
    <select name="subject" id="subject" onchange="this.form.submit()">
        <?php foreach ($subjects as $sub): ?>
            <option value="<?= $sub ?>" <?= $sub === $subject_selected ? 'selected' : '' ?>><?= $sub ?></option>
        <?php endforeach; ?>
    </select>
</form>

<?php if ($date_selected && $semester_selected && $subject_selected): ?>
    <h3>Showing Attendance for: <?= $date_selected ?> | Semester: <?= $semester_selected ?> | Subject: <?= $subject_selected ?></h3>

    <a href="download_excel.php?date=<?= urlencode($date_selected) ?>&semester=<?= urlencode($semester_selected) ?>&subject=<?= urlencode($subject_selected) ?>">
        <button type="button">📥 Download as Excel</button>
    </a>

    <table>
        <tr>
            <th>Sr. No</th>
            <th>Roll Number</th>
            <th>Name</th>
            <th>Status</th>
            <th>Date</th>
            <th>Time Slot</th>
            <th>Actions</th>
        </tr>
        <?php
        $stmt = $conn->prepare("SELECT roll_number, name, status, date, time_slot FROM attendances WHERE date = ? AND semester = ? AND subject = ?");
        $stmt->bind_param("sss", $date_selected, $semester_selected, $subject_selected);
        $stmt->execute();
        $result = $stmt->get_result();

        $sr = 1;
        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
                // Calculate if editable (within 24 hours)
                $attendance_datetime = strtotime($row['date']);
                $now = time();
                $editable = ($now - $attendance_datetime) <= 86400; // 86400 seconds = 24 hours
        ?>
            <tr>
                <td><?= $sr++ ?></td>
                <td><?= htmlspecialchars($row['roll_number']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><?= htmlspecialchars($row['date']) ?></td>
                <td><?= htmlspecialchars($row['time_slot']) ?></td>
                <td>
                    <?php if ($editable): ?>
                        <a class="edit-btn" href="edit_manual_attendance.php?roll=<?= urlencode($row['roll_number']) ?>&date=<?= urlencode($row['date']) ?>&semester=<?= urlencode($semester_selected) ?>&subject=<?= urlencode($subject_selected) ?>">✏️ Edit</a>
                    <?php else: ?>
                        <span style="color: #888;">Edit Expired</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php
            endwhile;
        else:
        ?>
            <tr><td colspan="7">No attendance records found.</td></tr>
        <?php endif; ?>
    </table>
<?php else: ?>
    <p>Please select a date, semester, and subject.</p>
<?php endif; ?>

<footer>
    <p><strong>Signature of OIC: ______________________</strong></p>
</footer>

</body>
</html>
