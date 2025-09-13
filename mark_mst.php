<?php
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$semester = isset($_GET['semester']) ? $_GET['semester'] : '';
$students = [];

if ($semester) {
    $stmt = $conn->prepare("SELECT roll_number, name FROM students WHERE semester = ?");
    $stmt->bind_param("s", $semester);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Mark MST Marks</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Fade-in animation */
        @keyframes fadeInDelay {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            color: #333;
            overflow-x: hidden;
            animation: fadeInDelay 1s ease forwards;
            animation-delay: 0.3s;
            opacity: 0; /* starts hidden */
        }
        .container {
            max-width: 980px;
            margin: 40px auto;
            background: #fff;
            padding: 35px 40px;
            box-shadow: 0 12px 20px rgba(0,0,0,0.15);
            border-radius: 15px;
            animation: fadeInDelay 0.8s ease forwards;
            animation-delay: 0.8s;
            opacity: 0;
        }
        h2 {
            color: #2a2f45;
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 25px;
            text-align: center;
            letter-spacing: 0.05em;
            user-select: none;
        }
        label {
            font-weight: 600;
            display: block;
            margin-bottom: 8px;
            font-size: 1rem;
            color: #555a77;
        }
        select, input[type="text"], input[type="number"] {
            padding: 12px 15px;
            width: 100%;
            margin: 10px 0 22px 0;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1.1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            outline: none;
            background: #fafafa;
            box-shadow: inset 2px 2px 5px #f0f0f0;
        }
        select:focus, input[type="text"]:focus, input[type="number"]:focus {
            border-color: #667eea;
            box-shadow: 0 0 8px rgba(102, 126, 234, 0.7);
            background: #fff;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 12px rgba(102,126,234,0.15);
        }
        th, td {
            padding: 15px 20px;
            border-bottom: 1px solid #e1e4f0;
            text-align: center;
            font-size: 15.5px;
            user-select: none;
            transition: background-color 0.3s ease;
        }
        th {
            background: #667eea;
            color: white;
            font-weight: 600;
            letter-spacing: 0.06em;
        }
        tr:hover:not(:last-child) {
            background: #f0f4ff;
            cursor: default;
        }
        button {
            background-color: #667eea;
            color: white;
            padding: 14px 30px;
            font-size: 1.1rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 25px;
            font-weight: 600;
            box-shadow: 0 6px 15px rgba(102,126,234,0.6);
            transition: background-color 0.3s ease, transform 0.15s ease;
            user-select: none;
        }
        button:hover {
            background-color: #5368d6;
        }
        button:active {
            transform: scale(0.97);
            box-shadow: 0 4px 10px rgba(83,104,214,0.8);
        }
        .back {
            margin-top: 25px;
            display: inline-block;
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease, text-decoration 0.3s ease;
            user-select: none;
        }
        .back:hover {
            text-decoration: underline;
            color: #5368d6;
        }
        p {
            font-size: 1rem;
            color: #555a77;
            margin-top: 30px;
            text-align: center;
        }
        @media (max-width: 600px) {
            table, th, td {
                font-size: 13.5px;
            }
            input[type="number"] {
                width: 90px;
            }
            .container {
                margin: 20px 15px;
                padding: 25px 20px;
            }
            h2 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📚 Mark MST Marks</h2>
        <form method="GET">
            <label for="semester">Select Semester:</label>
            <select name="semester" onchange="this.form.submit()" required>
                <option value="">-- Select Semester --</option>
                <?php
                $semesters = ['1st','2nd','3rd','4th','5th','6th','7th','8th'];
                foreach ($semesters as $sem) {
                    $selected = ($semester == $sem) ? 'selected' : '';
                    echo "<option value=\"$sem\" $selected>$sem</option>";
                }
                ?>
            </select>
            <?php if ($semester): ?>
                <a class="back" href="mark_mst.php">Reset Semester</a>
            <?php endif; ?>
        </form>

        <?php if ($semester && $students): ?>
        <form method="POST" action="submit_mst.php" onsubmit="return validateMarks();">
            <input type="hidden" name="semester" value="<?= htmlspecialchars($semester) ?>">

            <label for="subject">Subject Code:</label>
            <input type="text" name="subject" required placeholder="e.g., ECE-201">

            <table>
                <thead>
                    <tr><th>Roll Number</th><th>Name</th><th>MST Marks (out of 30)</th></tr>
                </thead>
                <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?= htmlspecialchars($student['roll_number']) ?></td>
                        <td><?= htmlspecialchars($student['name']) ?></td>
                        <td>
                            <input type="number" name="marks[<?= $student['roll_number'] ?>]" min="0" max="30" required>
                            <input type="hidden" name="names[<?= $student['roll_number'] ?>]" value="<?= htmlspecialchars($student['name']) ?>">
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <button type="submit">✅ Submit MST Marks</button>
        </form>
        <?php elseif ($semester): ?>
            <p>No students found for <strong><?= htmlspecialchars($semester) ?></strong> semester.</p>
        <?php endif; ?>
    </div>

<script>
    // Page fade-in
    document.body.style.opacity = 1;

    function validateMarks() {
        const inputs = document.querySelectorAll('input[type="number"]');
        for (let input of inputs) {
            const val = Number(input.value);
            if (val < 0 || val > 30) {
                alert('Marks must be between 0 and 30');
                input.focus();
                return false;
            }
        }
        return true;
    }
</script>
</body>
</html>
