<?php
// Enable error reporting (disable in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'abvgiet_portal');
define('IMAGE_DIR', 'attendance_images');

// Helper function for errors
function showError($message) {
    echo "<div style='font-family: Arial; color: red;'><strong>❌ Error:</strong> $message</div>";
    exit;
}

// Validate POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    showError('Invalid request method.');
}

$requiredFields = ['imageData', 'subjects', 'semester'];
foreach ($requiredFields as $field) {
    if (empty($_POST[$field])) {
        showError("Missing required field: $field");
    }
}

$imageData = $_POST['imageData'];
$subject   = trim($_POST['subjects']);
$semester  = (int)$_POST['semester'];

// Decode Base64 image
$imgParts = explode(";base64,", $imageData);
if (count($imgParts) !== 2) {
    showError('Invalid image format.');
}

$imgBase64 = base64_decode($imgParts[1]);
if ($imgBase64 === false) {
    showError('Failed to decode image.');
}

// Save Image
if (!is_dir(IMAGE_DIR)) mkdir(IMAGE_DIR, 0777, true);

$imgName = "face_" . time() . ".png";
$imgPath = IMAGE_DIR . DIRECTORY_SEPARATOR . $imgName;

if (file_put_contents($imgPath, $imgBase64) === false) {
    showError('Failed to save image.');
}

// Count faces using Python
$imgFullPath = realpath($imgPath);
$faceCount = trim(shell_exec("python detect_faces.py " . escapeshellarg($imgFullPath)));
if (!is_numeric($faceCount)) $faceCount = 0;

// Save to Database
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_error) showError('DB Connection failed: ' . $mysqli->connect_error);

$stmt = $mysqli->prepare("
    INSERT INTO face_attendance (subject, semester, face_count, image, date, time)
    VALUES (?, ?, ?, ?, CURDATE(), CURTIME())
");
$stmt->bind_param("siis", $subject, $semester, $faceCount, $imgName);

if ($stmt->execute()) {
    // Success: show nicely
    echo "<div style='font-family: Arial; max-width: 500px; margin: 20px auto; padding: 15px; border: 2px solid #4CAF50; border-radius: 10px; background: #f0fff0;'>";
    echo "<h2 style='color: #4CAF50;'>✅ Attendance Recorded!</h2>";
    echo "<p><strong>Subject:</strong> $subject</p>";
    echo "<p><strong>Semester:</strong> $semester</p>";
    echo "<p><strong>Faces Detected:</strong> $faceCount</p>";
    echo "<p><strong>Captured Image:</strong></p>";
    echo "<img src='$imgPath' alt='Captured Face' style='max-width: 100%; border-radius: 8px;'/>";
    echo "<p style='margin-top: 10px;'><a href='view_face.php' style='text-decoration: none; color: #fff; background: #4CAF50; padding: 8px 15px; border-radius: 5px;'>🔍 View All Records</a></p>";
    echo "</div>";
} else {
    showError('DB Error: ' . $stmt->error);
}

$stmt->close();
$mysqli->close();
?>
