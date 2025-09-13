<?php
$face_count = $_POST['face_count'];
$timestamp = $_POST['timestamp'];

if ($face_count && $timestamp) {
    $file = fopen("face_log.txt", "a");
    fwrite($file, "Timestamp: $timestamp | Face Count: $face_count\n");
    fclose($file);

    echo "✅ Data received.";
} else {
    echo "❌ Invalid data.";
}
?>
