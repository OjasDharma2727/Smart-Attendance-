<?php
include 'config.php';

// Fetch semesters for selection
$semesters = range(1, 8);
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Capture Multiple Classroom Photos</title>
<style>
  body { font-family: Arial, sans-serif; background:#f4f4f4; padding:20px; color:#333; }
  .container { max-width: 700px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); text-align: center; }
  h2 { color: #2c3e50; margin-bottom: 20px; }
  video { width: 100%; max-width:640px; border-radius:10px; border:2px solid #4CAF50; margin-bottom:10px; }
  select, input[type="date"], button { width: 100%; padding: 10px; margin:5px 0; border-radius: 5px; border: 1px solid #ccc; font-size: 16px; }
  button { cursor: pointer; transition: 0.3s; }
  button:hover { opacity: 0.9; }
  label { display: block; text-align: left; margin-top: 10px; font-weight: bold; }
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Classroom Photo Capture</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f8f9fa;
      color: #343a40;
    }

  table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
  th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
  th { background-color: #007BFF; color: white; }
  #submitBtn { display: none; margin-top: 10px; background: #4CAF50; color: white; border: none; padding: 10px; border-radius: 5px; }
</style>
</head>
<body>

<div class="container">
  <button onclick="window.history.back();" style="background:#f44336; color:white; border:none; padding:8px 16px; border-radius:5px; cursor:pointer; margin-bottom:15px;">&larr; Back</button>
  <h2>Capture Classroom Photos (5 to 10)</h2>

  <video id="video" autoplay playsinline></video>
  <p id="photoCountText">Photos captured: 0</p>
  <button id="captureBtn" style="background:#4CAF50; color:white; border:none;">Capture Photo</button>

  <form method="POST" action="process_attendance.php" id="classForm">

    <label for="semester">Select Semester:</label>
    <select name="semester" id="semester" required>
      <option value="">-- Select Semester --</option>
      <?php foreach ($semesters as $sem): ?>
        <option value="<?= $sem; ?>">
          <?= $sem; ?><?= ($sem==1?'st':($sem==2?'nd':($sem==3?'rd':'th'))); ?> Semester
        </option>
      <?php endforeach; ?>
    </select>

    <label for="subject">Select Subject:</label>
    <select name="subject" id="subject" required>
      <option value="">-- Select Subject --</option>
    </select>

    <label for="time_slot">Select Time Slot:</label>
    <select name="time_slot" id="time_slot" required>
      <option value="">-- Select Time Slot --</option>
      <option value="1">1st Slot (08:00 - 09:00)</option>
      <option value="2">2nd Slot (09:00 - 10:00)</option>
      <option value="3">3rd Slot (10:00 - 11:00)</option>
      <option value="4">4th Slot (11:00 - 12:00)</option>
      <option value="5">5th Slot (12:00 - 13:00)</option>
    </select>

    <label for="date">Select Date:</label>
    <input type="date" name="date" id="date" value="<?= date('Y-m-d'); ?>" required>

    <button type="submit" name="submit" id="submitBtn">Process Attendance</button>
  </form>
</div>

<script>
  const video = document.getElementById('video');
  const captureBtn = document.getElementById('captureBtn');
  const form = document.getElementById('classForm');
  const photoCountText = document.getElementById('photoCountText');
  const submitBtn = document.getElementById('submitBtn');
  const semesterSelect = document.getElementById('semester');
  const subjectSelect = document.getElementById('subject');

  const maxPhotos = 10;
  const minPhotos = 5;
  let photosCaptured = 0;

  // Start webcam
  navigator.mediaDevices.getUserMedia({ video: true })
    .then(stream => { video.srcObject = stream; })
    .catch(err => { alert("Camera error: " + err.message); });

  captureBtn.addEventListener('click', () => {
    if (photosCaptured >= maxPhotos) {
      alert(`Maximum of ${maxPhotos} photos captured.`);
      return;
    }

    const canvas = document.createElement('canvas');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);

    const dataURL = canvas.toDataURL('image/png');
    photosCaptured++;
    photoCountText.textContent = `Photos captured: ${photosCaptured}`;

    // Add hidden input to form for each photo
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = `class_photo_${photosCaptured}`; // class_photo_1, class_photo_2, etc.
    input.value = dataURL;
    form.appendChild(input);

    // Show submit button after minimum photos captured
    if (photosCaptured >= minPhotos) {
      submitBtn.style.display = 'inline-block';
    }
  });

  // Load subjects dynamically based on selected semester
  semesterSelect.addEventListener('change', () => {
    const semester = semesterSelect.value;
    subjectSelect.innerHTML = '<option>Loading subjects...</option>';

    if (semester) {
      fetch(`get_subjects.php?semester=${semester}`)
        .then(res => res.json())
        .then(data => {
          subjectSelect.innerHTML = '<option value="">-- Select Subject --</option>';
          if (data.length) {
            data.forEach(sub => {
              const option = document.createElement('option');
              option.value = sub.id;
              option.textContent = sub.subject_name;
              subjectSelect.appendChild(option);
            });
          } else {
            subjectSelect.innerHTML = '<option value="">No subjects available</option>';
          }
        })
        .catch(() => {
          subjectSelect.innerHTML = '<option value="">Error loading subjects</option>';
        });
    } else {
      subjectSelect.innerHTML = '<option value="">-- Select Subject --</option>';
    }
  });
</script>

</body>

</html>
