<?php
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$selected_semester = $_POST['semester'] ?? '';
$message = "";

// --- Handle CSV Upload ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["upload_excel"]) && isset($_FILES['excel_file']['name'])) {
    $file = $_FILES['excel_file']['tmp_name'];
    $success = 0;
    $errors = 0;

    if (($handle = fopen($file, "r")) !== FALSE) {
        $row = 0;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            if ($row == 0) { $row++; continue; } // skip header

            // Map CSV columns safely
            $name       = $data[0] ?? '';
            $email      = $data[1] ?? '';
            $phone      = $data[2] ?? '';
            $department = $data[3] ?? '';
            $semester   = $data[4] ?? '';
            $roll_number= $data[5] ?? '';

            // Skip rows with empty mandatory fields
            if (empty($name) || empty($roll_number)) continue;

            // Check duplicate by roll_number
            $check = $conn->prepare("SELECT * FROM students WHERE roll_number = ?");
            $check->bind_param("s", $roll_number);
            $check->execute();
            $result = $check->get_result();

            if ($result->num_rows == 0) {
                $stmt = $conn->prepare("INSERT INTO students (name, email, phone, department, semester, roll_number) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssss", $name, $email, $phone, $department, $semester, $roll_number);
                if ($stmt->execute()) $success++;
                else $errors++;
            } else {
                $errors++;
            }
            $row++;
        }
        fclose($handle);
    }

    $message = "✅ $success students added successfully.";
    if ($errors > 0) $message .= " ⚠️ $errors duplicate or invalid rows skipped.";
}

// --- Handle manual add ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_student"])) {
    $name       = $_POST["name"];
    $email      = $_POST["email"];
    $phone      = $_POST["phone"];
    $department = $_POST["department"];
    $semester   = $_POST["semester"];
    $roll_number= $_POST["roll_number"];

    $check = $conn->prepare("SELECT * FROM students WHERE roll_number = ?");
    $check->bind_param("s", $roll_number);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = "❌ Student with this roll number already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (name, email, phone, department, semester, roll_number) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $email, $phone, $department, $semester, $roll_number);
        if ($stmt->execute()) $message = "✅ Student added successfully!";
        else $message = "❌ Error: " . $conn->error;
    }
}

// --- Handle delete ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_student"])) {
    $roll_to_delete = $_POST["roll_number"];
    $delete = $conn->prepare("DELETE FROM students WHERE roll_number = ?");
    $delete->bind_param("s", $roll_to_delete);
    if ($delete->execute()) $message = "✅ Student deleted successfully!";
    else $message = "❌ Error deleting student.";
}

// --- Fetch students by semester ---
$students = [];
if (!empty($selected_semester)) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE semester = ? ORDER BY roll_number");
    $stmt->bind_param("s", $selected_semester);
    $stmt->execute();
    $students = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students</title>
    <style>
        body { font-family: Arial; padding: 30px; background-color: #f0f0f0; }
        form, table { background: white; padding: 20px; border-radius: 10px; margin-top: 15px; }
        input, select, button { padding: 8px; margin: 8px 0; font-size: 16px; width: 100%; }
        button { background: #3498db; color: white; border: none; border-radius: 6px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { padding: 12px; border: 1px solid #ccc; text-align: center; }
        th { background-color: #3498db; color: white; }
        .msg { margin-top: 10px; font-weight: bold; }
        .delete-btn { background-color: #e74c3c; color: white; border: none; padding: 6px 10px; border-radius: 5px; cursor: pointer; }
        .back-btn { display: inline-block; padding: 10px 20px; background-color: #2ecc71; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; margin-top: 30px; }
    </style>
</head>
<body>

<h2>📁 Bulk Upload Students via CSV</h2>
<form method="post" enctype="multipart/form-data">
    <input type="file" name="excel_file" accept=".csv" required>
    <button type="submit" name="upload_excel">Upload</button>
</form>

<hr>

<h2>👨‍🎓 Add Student Manually</h2>
<?php if (!empty($message)) echo "<div class='msg'>$message</div>"; ?>
<form method="post">
    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Phone:</label>
    <input type="text" name="phone" required>

    <label>Department:</label>
    <input type="text" name="department" required>

    <label>Semester:</label>
    <select name="semester" required>
        <option value="">-- Select Semester --</option>
        <?php foreach (["1st","2nd","3rd","4th","5th","6th","7th","8th"] as $sem) {
            echo "<option value='$sem'" . ($selected_semester == $sem ? " selected" : "") . ">$sem</option>";
        } ?>
    </select>

    <label>Roll Number:</label>
    <input type="text" name="roll_number" required>

    <button type="submit" name="add_student">➕ Add Student</button>
</form>

<h2>🔍 View Students by Semester</h2>
<form method="post">
    <label>Semester:</label>
    <select name="semester" onchange="this.form.submit()">
        <option value="">-- Select Semester --</option>
        <?php foreach (["1st","2nd","3rd","4th","5th","6th","7th","8th"] as $sem) {
            echo "<option value='$sem'" . ($selected_semester == $sem ? " selected" : "") . ">$sem</option>";
        } ?>
    </select>
</form>

<?php if (!empty($selected_semester) && $students->num_rows > 0): ?>
    <h3>📋 Students in <?= htmlspecialchars($selected_semester) ?> Semester</h3>
    <table>
        <tr>
            <th>Roll Number</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Department</th>
            <th>Semester</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $students->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row["roll_number"]) ?></td>
            <td><?= htmlspecialchars($row["name"]) ?></td>
            <td><?= htmlspecialchars($row["email"]) ?></td>
            <td><?= htmlspecialchars($row["phone"]) ?></td>
            <td><?= htmlspecialchars($row["department"]) ?></td>
            <td><?= htmlspecialchars($row["semester"]) ?></td>
            <td>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="roll_number" value="<?= $row["roll_number"] ?>">
                    <button type="submit" name="delete_student" class="delete-btn">🗑 Delete</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
<?php elseif (!empty($selected_semester)): ?>
    <p>No students found in <?= htmlspecialchars($selected_semester) ?> semester.</p>
<?php endif; ?>

<a href="faculty_dashboard.html" class="back-btn">🔙 Back to Dashboard</a>

</body>
</html>
