<?php
$data = json_decode(file_get_contents('php://input'), true);
$roll = $data['roll_number'];
$name = $data['name'];
$semester = $data['semester'];
$image_data = $data['image'];

// Remove base64 header
$image_data = str_replace('data:image/jpeg;base64,', '', $image_data);
$image_data = str_replace(' ', '+', $image_data);

// Save image
$dir = 'student_images/';
if (!file_exists($dir)) { mkdir($dir, 0777, true); }
$file = $dir . $roll . '.jpg';
file_put_contents($file, base64_decode($image_data));

// Save student info to MySQL
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");
$conn->query("INSERT INTO student_faces (roll_number, name, semester, image_path) VALUES ('$roll','$name','$semester','$file')");
$conn->close();

// Retrain LBPH model automatically
$command = escapeshellcmd("python train_model.py");
$output = shell_exec($command);

echo "✅ Student saved and model retrained!";
?>
