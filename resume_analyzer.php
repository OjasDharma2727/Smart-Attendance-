<?php
session_start();

if (!isset($_POST['submit'])) {
    die("Invalid access.");
}

// Check upload
if (!isset($_FILES['resume_file']) || $_FILES['resume_file']['error'] !== UPLOAD_ERR_OK) {
    die("File upload error.");
}

// Allowed mime types
$allowed_types = [
    'application/pdf',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
];
if (!in_array($_FILES['resume_file']['type'], $allowed_types)) {
    die("Only PDF and DOCX files are allowed.");
}

// Upload directory
$upload_dir = __DIR__ . "/uploads/resumes/";
if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

// Create unique filename to avoid overwriting
$uploaded_name = basename($_FILES['resume_file']['name']);
$extension = pathinfo($uploaded_name, PATHINFO_EXTENSION);
$unique_filename = uniqid('resume_', true) . '.' . $extension;
$destination = $upload_dir . $unique_filename;

if (!move_uploaded_file($_FILES['resume_file']['tmp_name'], $destination)) {
    die("Failed to save uploaded file.");
}

// Absolute path of analyzer script
$script_path = __DIR__ . '/resume_analyzer.py';

// Escape paths
$escaped_script = escapeshellarg($script_path);
$escaped_file = escapeshellarg($destination);

// Full command with explicit python path (adjust if needed)
$python_cmd = 'python';  // Change to full path if necessary

$command = "$python_cmd $escaped_script $escaped_file 2>&1";

// Execute command
$output = shell_exec($command);

// Debug output for diagnosis - comment out once issue fixed
if (!$output) {
    die("Analysis failed: No output from Python script.");
}

$json = json_decode($output, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    // Show PHP and Python output for debugging
    die("Invalid analysis output. JSON decode error: " . json_last_error_msg() . 
        "\n\nRaw output:\n" . htmlspecialchars($output));
}

if (isset($json['error'])) {
    die("Analysis error: " . htmlspecialchars($json['error']));
}

// Save result and redirect
$_SESSION['resume_analysis'] = $json;
header("Location: resume_result.php");
exit;
