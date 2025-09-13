<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "abvgiet_portal");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$roll = $_GET['roll'] ?? '';
$date = $_GET['date'] ?? '';
$semester = $_GET['semester'] ?? '';
$subject = $_GET['subject'] ?? '';

if (!$roll || !$date || !$semester || !$subject) die("Invalid parameters.");

// Restrict editing to within 24 hours of the attendance date
$can_edit = true;
$attendance_time = strtotime($date);
$current_time = time();
if ($attendance_time === false || ($current_time - $attendance_time) > 86400) {
    $can_edit = false;
    $error = "❌ Editing is only allowed within 24 hours of the attendance date.";
}

// Fetch current attendance
$stmt = $conn->prepare("SELECT status FROM attendances WHERE roll_number=? AND date=? AND semester=? AND subject=?");
$stmt->bind_param("ssss", $roll, $date, $semester, $subject);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) die("Record not found.");
$row = $result->fetch_assoc();

// Handle update
$success = '';
$error = $error ?? '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $can_edit) {
    $status = $_POST['status'];
    if ($status === 'Present' || $status === 'Absent') {
        $stmt = $conn->prepare("UPDATE attendances SET status=? WHERE roll_number=? AND date=? AND semester=? AND subject=?");
        $stmt->bind_param("sssss", $status, $roll, $date, $semester, $subject);
        if ($stmt->execute()) {
            $success = "✅ Attendance updated successfully!";
            $row['status'] = $status; // Update current value

            // Redirect back to attendance page after update
            header("refresh:2;url=view_attendances.php?date=" . urlencode($date) . "&semester=" . urlencode($semester) . "&subject=" . urlencode($subject));
        } else {
            $error = "❌ Failed to update attendance. Please try again.";
        }
    } else {
        $error = "❌ Invalid status selected.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Attendance - <?= htmlspecialchars($roll) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: #eef2f7;
        margin: 0;
        padding: 20px;
    }
    .container {
        max-width: 500px;
        margin: auto;
        background: #fff;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    h2 {
        margin-top: 0;
        text-align: center;
        color: #2c3e50;
    }
    label {
        display: block;
        margin: 15px 0 5px;
        font-weight: bold;
    }
    select, button, input {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 16px;
    }
    button {
        background-color: #3498db;
        color: #fff;
        border: none;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }
    button:hover {
        background-color: #2980b9;
    }
    .success { color: green; text-align: center; margin-bottom: 15px; }
    .error { color: red; text-align: center; margin-bottom: 15px; }
    .back-btn {
        text-align: center;
        margin-top: 20px;
    }
    .back-btn a {
        text-decoration: none;
        color: #3498db;
        font-weight: bold;
    }
</style>
</head>
<body>

<div class="container">
    <h2>Edit Attendance</h2>

    <?php if($success) echo "<p class='success'>$success</p>"; ?>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>

    <form method="POST" id="editForm">
        <label>Roll Number:</label>
        <input type="text" value="<?= htmlspecialchars($roll) ?>" readonly>

        <label>Date:</label>
        <input type="text" value="<?= htmlspecialchars($date) ?>" readonly>

        <label>Semester:</label>
        <input type="text" value="<?= htmlspecialchars($semester) ?>" readonly>

        <label>Subject:</label>
        <input type="text" value="<?= htmlspecialchars($subject) ?>" readonly>

        <label>Status:</label>
        <select name="status" required <?= !$can_edit ? 'disabled' : '' ?>>
            <option value="Present" <?= $row['status']=='Present'?'selected':'' ?>>Present</option>
            <option value="Absent" <?= $row['status']=='Absent'?'selected':'' ?>>Absent</option>
        </select>

        <button type="submit" <?= !$can_edit ? 'disabled' : '' ?>>Update Attendance</button>
    </form>

    <div class="back-btn">
        <a href="view_attendances.php?date=<?= urlencode($date) ?>&semester=<?= urlencode($semester) ?>&subject=<?= urlencode($subject) ?>">⬅️ Back to Attendance</a>
    </div>
</div>

<script>
    // Disable form inputs if editing is not allowed
    document.addEventListener('DOMContentLoaded', function() {
        <?php if(!$can_edit): ?>
            var form = document.getElementById('editForm');
            if(form) {
                Array.from(form.elements).forEach(function(el) {
                    el.disabled = true;
                });
            }
        <?php endif; ?>
    });
</script>

</body>
</html>
