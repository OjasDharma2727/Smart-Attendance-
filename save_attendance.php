<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "abvgiet_portal";

// Connect to DB
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$date = $_POST['date'];
$semester = $_POST['semester'];
$subject = $_POST['subject'];
$time_slot = $_POST['time_slot'];

// Collect 5 images
$images = [];
for ($i = 1; $i <= 5; $i++) {
    if(isset($_POST['class_photo_' . $i])) $images[] = $_POST['class_photo_' . $i];
}

if(empty($images)) die("No photos captured.");

// Save images temporarily for Python processing
$tmpFiles = [];
foreach($images as $i => $imgData){
    $imgData = str_replace('data:image/jpeg;base64,', '', $imgData);
    $imgData = base64_decode($imgData);
    $tmpFile = __DIR__ . "/temp_img_{$i}.jpg";
    file_put_contents($tmpFile, $imgData);
    $tmpFiles[] = $tmpFile;
}

// Call Python script for face recognition
$cmd = escapeshellcmd("python recognize_faces.py " . implode(" ", $tmpFiles) . " " . escapeshellarg($semester) . " " . escapeshellarg($subject));
$output = shell_exec($cmd);

// $output expected to be JSON: {"roll1":"Present","roll2":"Absent",...}
$attendance_results = json_decode($output, true);
if(!$attendance_results) die("Face recognition failed. Output: $output");

$success = 0;
$alreadyMarked = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Attendance Summary</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow-lg border-0">
<div class="card-header bg-primary text-white">
<h4 class="mb-0">📊 Attendance Summary</h4>
</div>
<div class="card-body">
<p class="mb-2"><strong>Date:</strong> <?= htmlspecialchars($date) ?></p>
<p class="mb-2"><strong>Semester:</strong> <?= htmlspecialchars($semester) ?> | 
   <strong>Subject:</strong> <?= htmlspecialchars($subject) ?> | 
   <strong>Time Slot:</strong> <?= htmlspecialchars($time_slot) ?>
</p>

<div class="table-responsive">
<table class="table table-striped table-hover align-middle">
<thead class="table-dark">
<tr>
<th>Roll Number</th>
<th>Status</th>
<th>Message</th>
</tr>
</thead>
<tbody>
<?php
foreach($attendance_results as $roll => $status){
    $attended = ($status === 'Present') ? 1 : 0;
    $total_lectures = 1;

    // Check for duplicates
    $check = $conn->prepare("SELECT * FROM attendances WHERE roll_number=? AND date=? AND subject=? AND semester=? AND time_slot=?");
    $check->bind_param("sssss", $roll, $date, $subject, $semester, $time_slot);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        echo "<tr>
                <td>$roll</td>
                <td><span class='badge " . ($status === 'Present' ? 'bg-success' : 'bg-danger') . "'>$status</span></td>
                <td>❗ Already Marked</td>
              </tr>";
        $alreadyMarked++;
        continue;
    }

    // Insert attendance
    $stmt = $conn->prepare("INSERT INTO attendances (roll_number, date, status, semester, subject, time_slot, total_lectures, attended) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssii", $roll, $date, $status, $semester, $subject, $time_slot, $total_lectures, $attended);
    if($stmt->execute()){
        echo "<tr>
                <td>$roll</td>
                <td><span class='badge " . ($status === 'Present' ? 'bg-success' : 'bg-danger') . "'>$status</span></td>
                <td>✅ Marked</td>
              </tr>";
        $success++;
    }
    $stmt->close();
}

// Remove temp files
foreach($tmpFiles as $f){ if(file_exists($f)) unlink($f); }
?>
</tbody>
</table>
</div>

<div class="mt-4">
<p class="text-success fw-bold">✅ Marked Successfully: <?= $success ?></p>
<p class="text-warning fw-bold">❗ Already Marked: <?= $alreadyMarked ?></p>
</div>
</div>
<div class="card-footer text-end">
<a href="take_class_photo.php" class="btn btn-secondary">🔙 Back to Capture Photos</a>
</div>
</div>
</div>

</body>
</html>
<?php $conn->close(); ?>
