<?php
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roll = $_POST['roll'];
    $name = $_POST['name'];
    $semester = $_POST['semester'];
    $subject = $_POST['subject'];
    $date = $_POST['date'];
    $reason = $_POST['reason'];

    $sql = "INSERT INTO attendance_requests 
            (roll_number, name, semester, subject, date, reason) 
            VALUES ('$roll','$name','$semester','$subject','$date','$reason')";
    if ($conn->query($sql)) {
        $message = "<div class='success'>✅ Request submitted successfully!</div>";
    } else {
        $message = "<div class='error'>❌ Error: " . $conn->error . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Change Request</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 500px;
            margin: 50px auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }
        label {
            font-weight: bold;
            display: block;
            margin: 12px 0 6px;
        }
        input, textarea, select, button {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        button {
            background: #007bff;
            color: white;
            font-weight: bold;
            border: none;
            margin-top: 15px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #0056b3;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Attendance Change Request</h2>
        <?php echo $message; ?>
        <form method="post">
            <label>Roll No:</label>
            <input type="text" name="roll" required>

            <label>Name:</label>
            <input type="text" name="name" required>

            <label>Semester:</label>
            <select name="semester" required>
                <option value="">-- Select Semester --</option>
                <option>1st</option>
                <option>2nd</option>
                <option>3rd</option>
                <option>4th</option>
                <option>5th</option>
                <option>6th</option>
                <option>7th</option>
                <option>8th</option>
            </select>

            <label>Subject:</label>
            <input type="text" name="subject" required>

            <label>Date of Attendance:</label>
            <input type="date" name="date" required>

            <label>Reason:</label>
            <textarea name="reason" required></textarea>

            <button type="submit">Submit Request</button>
        </form>
    </div>
</body>
</html>
