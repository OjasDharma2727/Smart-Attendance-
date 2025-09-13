<!DOCTYPE html>
<html>
<head>
    <title>Resume Upload - AI Analyzer</title>
</head>
<body>
    <h2>Upload Your Resume for Analysis</h2>
    <form action="resume_analyzer.php" method="POST" enctype="multipart/form-data">
        <label>Select your resume (PDF or DOCX):</label><br>
        <input type="file" name="resume_file" accept=".pdf,.docx" required><br><br>
        <button type="submit" name="submit">Analyze Resume</button>
    </form>
</body>
</html>
