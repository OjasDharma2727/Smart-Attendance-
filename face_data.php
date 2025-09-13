<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Mark Attendance by Camera</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Professional styling with Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    video, canvas {
      max-width: 100%;
      border-radius: 10px;
      margin-bottom: 15px;
    }
    .form-select, .btn, select {
      border-radius: 8px;
    }
    h2 {
      text-align: center;
      margin: 20px 0;
      color: #2c3e50;
    }
  </style>
</head>
<body class="bg-light">

  <div class="container py-4">
    <h2>📷 Mark Attendance by Camera</h2>

    <!-- Dropdown Form -->
    <form method="GET" action="" class="mb-4 p-4 bg-white rounded shadow">
      <div class="row g-3">
        <div class="col-md-6">
          <label for="semester" class="form-label">Select Semester</label>
          <select name="semester" id="semester" class="form-select" onchange="this.form.submit()" required>
            <option value="">-- Select Semester --</option>
            <?php
              $semesters = ['1st','2nd','3rd','4th','5th','6th','7th','8th'];
              foreach ($semesters as $sem) {
                $selected = (isset($_GET['semester']) && $_GET['semester'] == $sem) ? 'selected' : '';
                echo "<option value='$sem' $selected>$sem</option>";
              }
            ?>
          </select>
        </div>

        <?php if (isset($_GET['semester'])): ?>
        <div class="col-md-6">
          <label for="subject" class="form-label">Select Subject</label>
          <select name="subject" id="subject" class="form-select" onchange="this.form.submit()" required>
            <option value="">-- Select Subject --</option>
            <?php
              $conn = new mysqli("localhost", "root", "", "abvgiet_portal");
              $selectedSemester = $_GET['semester'];
              $stmt = $conn->prepare("SELECT subject_name FROM subjects WHERE semester = ?");
              $stmt->bind_param("s", $selectedSemester);
              $stmt->execute();
              $result = $stmt->get_result();
              while ($row = $result->fetch_assoc()) {
                $subject = $row['subject_name'];
                $selected = (isset($_GET['subject']) && $_GET['subject'] == $subject) ? 'selected' : '';
                echo "<option value=\"$subject\" $selected>$subject</option>";
              }
              $stmt->close();
              $conn->close();
            ?>
          </select>
        </div>
        <?php endif; ?>
      </div>
    </form>

    <!-- Image Capture Section -->
    <?php if (isset($_GET['semester']) && isset($_GET['subject'])): ?>
    <form action="process_face.php" method="POST">
      <input type="hidden" name="semester" value="<?php echo $_GET['semester']; ?>">
      <input type="hidden" name="subjects" value="<?php echo $_GET['subject']; ?>">
      <input type="hidden" name="imageData" id="imageData">

      <div class="text-center">
        <video id="video" width="400" height="300" autoplay></video><br>
        <canvas id="canvas" width="400" height="300" style="display:none;"></canvas><br>
        <button type="button" class="btn btn-primary" onclick="captureImage()">📸 Capture Image</button>
        <button type="submit" class="btn btn-success mt-3">✅ Submit Attendance</button>
      </div>
    </form>
    <?php endif; ?>
  </div>

  <script>
    // Access camera
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const imageData = document.getElementById('imageData');

    navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } })
      .then(stream => {
        video.srcObject = stream;
      })
      .catch(err => {
        alert("Camera access error: " + err);
      });

    function captureImage() {
      const context = canvas.getContext('2d');
      canvas.style.display = 'block';
      context.drawImage(video, 0, 0, canvas.width, canvas.height);
      const dataURL = canvas.toDataURL('image/png');
      imageData.value = dataURL;
      alert("✅ Image Captured. Now click Submit Attendance.");
    }
  </script>
</body>
</html>
