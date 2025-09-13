<?php
session_start();
if (!isset($_SESSION['resume_analysis'])) {
    die("No analysis data found.");
}
$data = $_SESSION['resume_analysis'];
unset($_SESSION['resume_analysis']);  // Clear after use
?>

<!DOCTYPE html>
<html>
<head>
    <title>Resume Analysis Result</title>
</head>
<body>
    <h2>Resume Analysis Results</h2>

    <?php if (isset($data['error'])): ?>
        <p style="color:red;"><?php echo htmlspecialchars($data['error']); ?></p>
    <?php else: ?>
        <?php foreach ($data as $section => $content): ?>
            <h3><?php echo htmlspecialchars($section); ?></h3>
            <p><?php echo nl2br(htmlspecialchars(trim($content))); ?></p>
        <?php endforeach; ?>
    <?php endif; ?>

    <a href="resume_upload.php">Analyze Another Resume</a>
</body>
</html>
