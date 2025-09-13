<?php
$mysqli = new mysqli("localhost", "root", "", "abvgiet_portal");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$id = $_GET['id'] ?? 0;

// Get face count record
$faceQuery = $mysqli->prepare("SELECT * FROM attendance WHERE id = ?");
$faceQuery->bind_param("i", $id);
$faceQuery->execute();
$faceResult = $faceQuery->get_result();
$faceData = $faceResult->fetch_assoc();

if (!$faceData) {
    die("<div class='error'>❌ Face count record not found.</div>");
}

$subject = $faceData['subject'];
$semester = $faceData['semester'];
$date = $faceData['date'];
$time = $faceData['time_slot'] ?? '';

// Get present count marked by teacher
$presentQuery = $mysqli->prepare("SELECT COUNT(*) as present_count FROM attendance WHERE subject=? AND semester=? AND date=? AND status='Present'");
$presentQuery->bind_param("sis", $subject, $semester, $date);
$presentQuery->execute();
$presentResult = $presentQuery->get_result();
$presentData = $presentResult->fetch_assoc();

$teacherMarked = $presentData['present_count'];
$cameraCount = $faceData['face_count'];
$imagePath = $faceData['image_path'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Attendance Comparison Result</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
      margin: 0;
      padding: 20px;
    }

    .card {
      max-width: 600px;
      margin: auto;
      background: #ffffff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 20px;
      border-bottom: 2px solid #3498db;
      padding-bottom: 10px;
    }

    .info {
      font-size: 18px;
      margin-bottom: 10px;
      color: #34495e;
    }

    .highlight {
      font-weight: bold;
      color: #2980b9;
    }

    .result {
      text-align: center;
      margin-top: 20px;
      font-size: 20px;
      font-weight: bold;
    }

    .match {
      color: green;
    }

    .mismatch {
      color: red;
    }

    .image-container {
      text-align: center;
      margin-top: 20px;
    }

    img {
      max-width: 100%;
      border-radius: 10px;
      border: 2px solid #ccc;
    }

    .back-button {
      display: block;
      margin: 30px auto 0;
      text-align: center;
      background-color: #3498db;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      text-decoration: none;
    }

    .back-button:hover {
      background-color: #2980b9;
    }

    .error {
      color: red;
      text-align: center;
      font-weight: bold;
      font-size: 18px;
    }
  </style>
</head>
<body>

  <div class="card">
    <h2>📊 Attendance Comparison</h2>

    <div class="info">📅 <strong>Date:</strong> <span class="highlight"><?= $date ?></span></div>
    <div class="info">📚 <strong>Subject:</strong> <span class="highlight"><?= $subject ?></span></div>
    <div class="info">🎓 <strong>Semester:</strong> <span class="highlight"><?= $semester ?></span></div>
    <div class="info">⏰ <strong>Time Slot:</strong> <span class="highlight"><?= $time ?></span></div>

    <hr>

    <div class="info">🧑‍🏫 <strong>Teacher-Marked Present:</strong> <span class="highlight"><?= $teacherMarked ?></span></div>
    <div class="info">📸 <strong>Faces Detected by Camera:</strong> <span class="highlight"><?= $cameraCount ?></span></div>

    <div class="result <?= $teacherMarked == $cameraCount ? 'match' : 'mismatch' ?>">
      <?= $teacherMarked == $cameraCount
          ? "✅ Attendance Matches Perfectly!"
          : "⚠️ Attendance Mismatch Detected! Please verify." ?>
    </div>

    <?php if ($imagePath && file_exists($imagePath)): ?>
      <div class="image-container">
        <p><strong>Captured Image:</strong></p>
        <img src="<?= $imagePath ?>" alt="Captured Face Image">
      </div>
    <?php endif; ?>

    <a class="back-button" href="face_data.php">⬅️ Back to Records</a>
  </div>

</body>
</html>

<?php
$faceQuery->close();
$presentQuery->close();
$mysqli->close();
?>
