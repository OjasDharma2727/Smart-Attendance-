<?php
include 'config.php';

// Annotates an image with bounding boxes and roll numbers using GD
function annotateImage($filePath, $faces) {
    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
    switch ($ext) {
        case 'jpg':
        case 'jpeg':
            $img = @imagecreatefromjpeg($filePath);
            break;
        case 'png':
            $img = @imagecreatefrompng($filePath);
            break;
        case 'webp':
            $img = @imagecreatefromwebp($filePath);
            break;
        default:
            return false;
    }
    if (!$img) return false;

    $red = imagecolorallocate($img, 255, 0, 0);
    $white = imagecolorallocate($img, 255, 255, 255);
    $fontPath = __DIR__ . '/arial.ttf'; // Ensure font file exists here

    foreach ($faces as $face) {
        list($top, $right, $bottom, $left) = $face['location'];
        imagerectangle($img, $left, $top, $right, $bottom, $red);
        if (file_exists($fontPath)) {
            imagettftext($img, 12, 0, $left, max($top - 5, 12), $white, $fontPath, $face['roll']);
        } else {
            imagestring($img, 5, $left, max($top - 15, 5), $face['roll'], $white);
        }
    }

    $outputPath = dirname($filePath) . "/annotated_" . basename($filePath);
    imagepng($img, $outputPath);
    imagedestroy($img);

    return $outputPath;
}

// Validate POST
if (!isset($_POST['submit'])) die("<p style='color:red; font-weight:bold;'>❌ Invalid request.</p>");

$semester   = $_POST['semester'] ?? null;
$subject_id = $_POST['subject'] ?? null;
$time_slot  = $_POST['time_slot'] ?? null;

if (!$semester || !$subject_id || !$time_slot) {
    die("<p style='color:red; font-weight:bold;'>❌ Please select Semester, Subject, and Time Slot.</p>");
}

$upload_folder = __DIR__ . "/uploads/";
if (!is_dir($upload_folder)) mkdir($upload_folder, 0777, true);

// Collect uploaded photos
$maxPhotos = 10;
$photoFiles = [];
for ($i = 1; $i <= $maxPhotos; $i++) {
    $key = "class_photo_$i";
    if (empty($_POST[$key])) continue;
    $parts = explode(',', $_POST[$key]);
    if (count($parts) < 2) continue;
    $filename = $upload_folder . "class_{$i}_" . time() . ".png";
    if (file_put_contents($filename, base64_decode($parts[1])) === false) {
        die("<p style='color:red; font-weight:bold;'>❌ Failed to save photo $i</p>");
    }
    $photoFiles[] = $filename;
}

if (count($photoFiles) < 5) {
    die("<p style='color:red; font-weight:bold;'>❌ Minimum 5 photos required.</p>");
}

$python_script = __DIR__ . "/python/recognize_faces.py";
if (!file_exists($python_script)) {
    die("<p style='color:red; font-weight:bold;'>❌ Python script not found.</p>");
}

$escapedPhotos = array_map('escapeshellarg', $photoFiles);
$command = "python " . escapeshellarg($python_script) . " " . implode(" ", $escapedPhotos) . " 2>&1";
$output = shell_exec($command);

$results = json_decode($output, true);
if (!$results) {
    die("<p style='color:red; font-weight:bold;'>❌ Invalid JSON from recognition script.</p>");
}

$allDetectedRolls = [];
$annotatedPhotos = [];
foreach ($results as $filename => $faces) {
    foreach ($faces as $face) {
        $allDetectedRolls[] = $face['roll'];
    }
    $filePath = $upload_folder . $filename;
    $annotated = annotateImage($filePath, $faces);
    $annotatedPhotos[] = $annotated ?: $filePath;
}
$voteCount = array_count_values($allDetectedRolls);

// Fetch students of semester
$stmt = $conn->prepare("SELECT id, roll_number, name FROM student_facess WHERE semester = ? ORDER BY roll_number ASC");
$stmt->bind_param("s", $semester);
$stmt->execute();
$studentsResult = $stmt->get_result();
$stmt->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Attendance Result</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body { font-family: 'Segoe UI',Arial,sans-serif; background: #f5f9ff; margin:0; }
.container { max-width: 980px; margin: 26px auto; background: #fff; border-radius:16px; box-shadow: 0 8px 24px #b2cef433; padding: 2vw 2vw 40px 2vw; }
h2 { text-align:center; color: #1976d2; margin-bottom: 18px; }
h3 { color: #333; margin-top: 34px; text-align: center; }
.table-wrap { overflow-x: auto; }
table { width:100%; border-collapse:collapse; margin: 0 auto 18px; }
th, td { padding:14px 10px; border-bottom:1px solid #e0e6f2; text-align:center; }
th { background:#1976d2; color:#fff; font-size: 1.1rem; font-weight:600; }
tr:last-child td { border-bottom:none; }
.status-cell { font-weight:700; color: #fff; }
.status-present { background: #22bb65; }
.status-absent { background: #f54636; }
.grid-gallery {
  display: grid; gap:24px; margin-top: 18px; 
  grid-template-columns: repeat(auto-fit, minmax(200px,1fr));
  align-items: center; justify-items: center;
}
.photo-card {
  background:#f5f7fc; border-radius:13px; 
  box-shadow:0 2px 8px #1976d21a; padding:13px 10px 8px 10px;
  display: flex; flex-direction:column; align-items:center;
}
.photo-card img {
  max-width: 180px; max-height: 180px; width: 100%; height: auto;
  object-fit: cover; border-radius:10px; box-shadow: 0 1px 4px #90caf950;
}
@media (max-width: 700px){
  .container { padding: 1vw 1vw 20px 1vw; }
  th, td { padding:10px 7px; font-size: 0.98em;}
  .photo-card img { max-width:100px; }
}
</style>
</head>
<body>
<div class="container">
  <h2>Attendance Result</h2>
  <p style="text-align:center;">See results and annotated class photos below.</p>

  <div class="table-wrap">
    <?php if ($studentsResult->num_rows): ?>
      <table>
        <tr>
          <th>Roll Number</th>
          <th>Name</th>
          <th>Status</th>
        </tr>
        <?php
        $photoPathsForDB = implode(',', $annotatedPhotos);
        while ($row = $studentsResult->fetch_assoc()):
          $roll = $row['roll_number'];
          $count = $voteCount[$roll] ?? 0;
          $status = ($count >= 3) ? "Present" : "Absent";
          $statusClass = "status-cell " . ($status === "Present" ? "status-present" : "status-absent");
          // Attendance DB update remains the same as your logic.
          $updateStmt = $conn->prepare("
            INSERT INTO class_attendance (student_id, date, subject_id, semester, time_slot, status, photo_path)
            VALUES (?, CURDATE(), ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
              status = VALUES(status), 
              photo_path = VALUES(photo_path)
          ");
          $updateStmt->bind_param("isssss", $row['id'], $subject_id, $semester, $time_slot, $status, $photoPathsForDB);
          $updateStmt->execute();
          $updateStmt->close();
        ?>
        <tr>
          <td><?php echo htmlspecialchars($row['roll_number']); ?></td>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td class="<?php echo $statusClass; ?>"><?php echo $status; ?></td>
        </tr>
        <?php endwhile; ?>
      </table>
    <?php else: ?>
      <p style='color:red; font-weight:bold;'>No students found for this semester.</p>
    <?php endif; ?>
  </div>

  <h3>Annotated Class Photos</h3>
  <div class="grid-gallery">
    <?php
    foreach ($annotatedPhotos as $imgPath):
      $imgURL = 'uploads/' . basename($imgPath);
    ?>
      <div class="photo-card">
        <img src="<?php echo htmlspecialchars($imgURL); ?>" alt="Class Photo" loading="lazy" />
      </div>
    <?php endforeach; ?>
  </div>
</div>
</body>
</html>
