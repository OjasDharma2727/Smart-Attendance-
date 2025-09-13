<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "abvgiet_portal";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$semester_map = [
    "1" => "1st", "2" => "2nd", "3" => "3rd", "4" => "4th",
    "5" => "5th", "6" => "6th", "7" => "7th", "8" => "8th"
];

$semester = isset($_GET['semester']) ? $_GET['semester'] : '';
$semester_name = $semester_map[$semester] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Attendance Summary</title>
<style>
    body {
        font-family: 'Segoe UI', 'Arial', sans-serif;
        background: linear-gradient(135deg, #e3f0ff 0%, #f9f9f9 100%);
        margin: 0;
        padding: 0;
        color: #222;
        width: 100vw;
        min-height: 100vh;
    }

    /* ===== HEADER STYLE ===== */
    .college-header {
        width: 100%;
        background: linear-gradient(90deg, #42a5f5, #64b5f6, #90caf9);
        padding: 18px 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 18px;
        position: sticky;
        top: 0;
        z-index: 5;
        box-shadow: 0 4px 16px rgba(66,165,245,0.3);
    }
    .college-header img {
        width: 70px;
        height: 70px;
        object-fit: contain;
    }
    .college-header h1 {
        font-size: 1.8rem;
        font-weight: 800;
        color: #ffffff;
        text-shadow: 0 2px 6px rgba(0,0,0,0.2);
        letter-spacing: 1.2px;
        text-align: center;
    }

    h2, h3 {
        color: #1976d2;
        text-align: center;
        margin-bottom: 18px;
        font-weight: 700;
        letter-spacing: 1px;
        text-shadow: 0 2px 8px #bbdefb33;
    }
    form {
        margin: 20px auto 20px auto;
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        gap: 18px;
        width: 100%;
        max-width: 900px;
        background: none;
        padding: 0;
        border-radius: 0;
        box-shadow: none;
    }
    label {
        font-weight: 600;
        color: #1976d2;
        margin-bottom: 0;
    }
    select, button {
        padding: 10px;
        margin: 0 8px;
        border-radius: 5px;
        border: 1.5px solid #bbdefb;
        font-size: 1em;
        background: #f4f8fb;
        color: #1976d2;
        font-weight: 500;
        outline: none;
        transition: border 0.2s;
    }
    select:focus, button:focus {
        border: 1.5px solid #1976d2;
    }
    button {
        background-color: #1976d2;
        color: white;
        border: none;
        cursor: pointer;
        font-weight: 600;
        transition: background 0.2s;
    }
    button:hover {
        background-color: #42a5f5;
    }
    .download-btn {
        background: linear-gradient(90deg, #27ae60 60%, #66bb6a 100%);
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        display: inline-block;
        margin-bottom: 20px;
        border: none;
        transition: background 0.18s;
        font-size: 1.08rem;
        letter-spacing: 0.5px;
    }
    .download-btn:hover {
        background: linear-gradient(90deg, #219150 60%, #388e3c 100%);
        color: #fff;
    }
    table {
        border-collapse: collapse;
        width: 100vw;
        min-width: 900px;
        max-width: 100vw;
        margin-bottom: 30px;
        background: #f8fbff;
        border-radius: 0;
        overflow: auto;
        box-shadow: none;
        margin-top: 18px;
        margin-left: calc(-1 * ((100vw - 100%) / 2));
    }
    th, td {
        border: 1px solid #bbdefb;
        padding: 14px 10px;
        text-align: center;
        font-size: 1.08rem;
    }
    th {
        background: linear-gradient(90deg, #1976d2 60%, #42a5f5 100%);
        color: white;
        font-weight: 700;
        font-size: 1.13rem;
        letter-spacing: 0.5px;
        border: none;
    }
    .low-attendance {
        background-color: #ffdddd !important;
        color: #c62828 !important;
        font-weight: bold;
    }
    tr:nth-child(even) {
        background: #e3f2fd;
    }
    tr:nth-child(odd) {
        background: #fff;
    }
    td {
        border-bottom: 1px solid #bbdefb;
    }
    .no-records {
        color: #888;
        font-style: italic;
        text-align: center;
        padding: 18px 0;
        font-size: 1.08rem;
    }
    @media (max-width: 900px) {
        table {
            min-width: unset;
            margin-left: 0;
        }
        th, td {
            font-size: 0.98rem;
            padding: 8px 4px;
        }
        form {
            flex-direction: column;
            gap: 8px;
            max-width: 99vw;
        }
    }
    @media (max-width: 700px) {
        th, td {
            font-size: 0.93rem;
        }
        table, thead, tbody, th, td, tr {
            display: block;
            width: 100%;
        }
        thead {
            display: none;
        }
        tr {
            margin-bottom: 18px;
            background: #f4f8fb;
            border-radius: 10px;
            box-shadow: 0 1px 4px #e3f2fd;
            padding: 10px 0;
        }
        td {
            border: none;
            position: relative;
            padding-left: 48%;
            text-align: left;
            font-size: 1.05rem;
            min-height: 36px;
        }
        td:before {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 44%;
            white-space: nowrap;
            font-weight: bold;
            color: #1976d2;
            font-size: 0.98rem;
        }
        td:nth-child(1):before { content: "Roll Number"; }
        td:nth-child(2):before { content: "Name"; }
        td:nth-child(3):before { content: "Total Lectures"; }
        td:nth-child(4):before { content: "Present"; }
        td:nth-child(5):before { content: "Attendance %"; }
    }
</style>
</head>
<body>

<!-- HEADER with full name -->
<div class="college-header">
  <img src="abv logo transparent.png" alt="Logo">
  <h1>Atal Bihari Vajpayee Government Institute of Engineering & Technology - ECE Department</h1>
  <img src="abv logo transparent.png" alt="Logo">
</div>

<div class="container">
<h2>Attendance Report - Semester <?php echo htmlspecialchars($semester_name); ?></h2>

<form method="GET">
    <label for="semester">Select Semester:</label>
    <select name="semester" required>
        <option value="">--Select--</option>
        <?php
        for ($i = 1; $i <= 8; $i++) {
            $selected = ($semester == $i) ? 'selected' : '';
            echo "<option value='$i' $selected>Semester $i</option>";
        }
        ?>
    </select>
    <button type="submit">View Report</button>
</form>

<?php if (!empty($semester)): ?>
    <a class="download-btn" href="download_report.php?semester=<?php echo urlencode($semester); ?>">📥 Download Excel Report</a>
<?php endif; ?>

<?php
if (!empty($semester)) {
    $stmt_subjects = $conn->prepare("SELECT DISTINCT subject FROM attendances WHERE semester = ?");
    $stmt_subjects->bind_param("s", $semester_name);
    $stmt_subjects->execute();
    $result_subjects = $stmt_subjects->get_result();

    if ($result_subjects->num_rows > 0) {
        while ($sub_row = $result_subjects->fetch_assoc()) {
            $subject = htmlspecialchars($sub_row['subject']);
            echo "<h3>Subject: $subject</h3>";
            echo "<table>
                    <tr>
                        <th>Roll Number</th>
                        <th>Name</th>
                        <th>Total Lectures</th>
                        <th>Present</th>
                        <th>Attendance %</th>
                    </tr>";

            $stmt = $conn->prepare("
                SELECT roll_number, name,
                       COUNT(*) AS total_lectures,
                       SUM(CASE WHEN LOWER(status) = 'present' THEN 1 ELSE 0 END) AS presents
                FROM attendances
                WHERE semester = ? AND subject = ?
                GROUP BY roll_number, name
                ORDER BY roll_number
            ");
            $stmt->bind_param("ss", $semester_name, $subject);
            $stmt->execute();
            $res = $stmt->get_result();

            if ($res->num_rows > 0) {
                while ($row = $res->fetch_assoc()) {
                    $perc = ($row['total_lectures'] > 0) ? ($row['presents'] / $row['total_lectures']) * 100 : 0;
                    $class = ($perc < 75) ? "low-attendance" : "";
                    echo "<tr class='$class'>
                            <td>".htmlspecialchars($row['roll_number'])."</td>
                            <td>".htmlspecialchars($row['name'])."</td>
                            <td>{$row['total_lectures']}</td>
                            <td>{$row['presents']}</td>
                            <td>".round($perc, 2)."%</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No attendance records found for this subject.</td></tr>";
            }

            echo "</table>";
        }
    } else {
        echo "<p>No subjects found for Semester $semester_name.</p>";
    }
    $stmt_subjects->close();
}
$conn->close();
?>
</div>
</body>
</html>
