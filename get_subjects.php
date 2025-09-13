<?php
include 'config.php';

if (!isset($_GET['semester'])) {
    echo json_encode([]);
    exit;
}

$semester = $_GET['semester'];

// Prepare and execute query to fetch subjects for semester
$stmt = $conn->prepare("SELECT id, subject_name FROM subjects WHERE semester = ? ORDER BY subject_name ASC");
$stmt->bind_param("s", $semester);
$stmt->execute();

$result = $stmt->get_result();

$subjects = [];
while ($row = $result->fetch_assoc()) {
    $subjects[] = $row;
}

$stmt->close();

header('Content-Type: application/json');
echo json_encode($subjects);
exit;
