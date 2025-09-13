<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roll_number = $_POST['roll_number'];
    $name = $_POST['name'];
    $semester = $_POST['semester'];
    $index = $_POST['index']; // which image number
    $imageData = $_POST['image'];

    // Decode base64 image
    $imageData = str_replace('data:image/png;base64,', '', $imageData);
    $imageData = str_replace(' ', '+', $imageData);
    $imageBinary = base64_decode($imageData);

    // Create dataset folder if not exists
    $folder = "dataset/$roll_number";
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    // Save image in dataset folder
    $filePath = "$folder/{$roll_number}_{$index}.png";
    file_put_contents($filePath, $imageBinary);

    // ✅ OPTIONAL: Save path in DB
    $conn = new mysqli("localhost", "root", "", "abvgiet_portal");
    if ($conn->connect_error) {
        die("DB connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO student_faces (roll_number, name, semester, face_encoding, created_at) 
                            VALUES (?, ?, ?, ?, NOW()) 
                            ON DUPLICATE KEY UPDATE name=?, semester=?");

    $stmt->bind_param("sssss", $roll_number, $name, $semester, $filePath, $name, $semester);

    if ($stmt->execute()) {
        echo "Image $index saved successfully!";
    } else {
        echo "DB insert failed: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
