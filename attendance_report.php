<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$mysqli = new mysqli("localhost", "root", "", "abvgiet_portal");
if ($mysqli->connect_error) {
    die("Database connection failed: " . $mysqli->connect_error);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Report</title>
    <style>
        body { font-family: Arial, sans-serif; padding:20px; }
        table { border-collapse: collapse; width: 100%; margin-top:20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: center; }
        th { background: #f2f2f2; }
        .filter-box { margin-bottom: 20px; }
    </style>
</head>
<body>

<h2>Attendance Report</h2>

<form method="GET" action="attendance_report.php">
    <div class="filter-box">
        <label>Select Semester: </label>
        <select name="semester">
            <option value="">--Select--</option>
            <?php for($i=1;$i<=8;$i++): ?>
                <option value="<?php echo $i; ?>" <?php if(isset($_GET['semester']) && $_GET['semester']==$i) echo 'selected'; ?>>
                    <?php echo $i; ?> Semester
                </option>
            <?php endfor; ?>
        </select>

        <label>Select Date: </label>
        <input type="date" name="date" value="<?php echo $_GET['date'] ?? ''; ?>">

        <label>Subject: </label>
        <input type="text" name="subject" value="<?php echo $_GET['subject'] ?? ''; ?>">

        <button type="submit">View</button>
    </div>
</form>

<?php
if (!empty($_GET['semester']) && !empty($_GET['date']) && !empty($_GET['subject'])) {
    $semester = $mysqli->real_escape_string($_GET['semester']);
    $date = $mysqli->real_escape_string($_GET['date']);
    $subject = $mysqli->real_escape_string($_GET['subject']);

    $sql = "SELECT roll_number, name, semester, status 
            FROM attendance 
            WHERE semester='$semester' AND date='$date' AND subject='$subject'";
    $result = $mysqli->query($sql);

    if ($result && $result->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>Roll Number</th><th>Name</th><th>Semester</th><th>Status</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['roll_number']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['semester']}</td>
                    <td>{$row['status']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No records found.</p>";
    }
}
?>

</body>
</html>
