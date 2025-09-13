<?php
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roll = $_POST['roll'];
    $name = $_POST['name'];
    $semester = $_POST['semester'];
    $feedback = $_POST['feedback'];

    $sql = "INSERT INTO feedbackstudent (roll_number, name, semester, feedback) 
            VALUES ('$roll','$name','$semester','$feedback')";
    if ($conn->query($sql)) {
        echo "<p style='color:green;'>✅ Feedback submitted successfully!</p>";
    } else {
        echo "<p style='color:red;'>❌ Error: " . $conn->error . "</p>";
    }
}
?>
<h2>Student Feedback Form</h2>
<form method="post">
    Roll No: <input type="text" name="roll" required><br><br>
    Name: <input type="text" name="name" required><br><br>
    Semester: <input type="text" name="semester" required><br><br>
    Feedback: <textarea name="feedback" required></textarea><br><br>
    <button type="submit">Submit Feedback</button>
</form>
