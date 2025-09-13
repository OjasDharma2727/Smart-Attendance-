<!DOCTYPE html>
<html>
<head>
    <title>Classroom Attendance</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
            text-align: center;
        }
        .container {
            max-width: 700px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
        }
        video {
            width: 100%;
            max-width: 640px;
            border-radius: 10px;
            border: 2px solid #4CAF50;
        }
        button {
            padding: 12px 25px;
            margin-top: 15px;
            cursor: pointer;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            transition: background 0.3s;
        }
        button:hover {
            background: #45a049;
        }
        #result {
            margin-top: 25px;
            font-size: 16px;
            text-align: left;
        }
        @media screen and (max-width: 480px) {
            video {
                height: auto;
            }
            button {
                width: 100%;
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Classroom Attendance</h2>
    <video id="video" autoplay playsinline></video>
    <br>
    <button id="capture">Capture Attendance</button>
    <canvas id="canvas" style="display:none;"></canvas>
    <div id="result"></div>
</div>

<script>
const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const captureBtn = document.getElementById('capture');
const resultDiv = document.getElementById('result');

// Access webcam
navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } })
.then(stream => { video.srcObject = stream; })
.catch(err => { alert("Error accessing webcam: " + err); });

// Capture image and send to server
captureBtn.addEventListener('click', () => {
    const context = canvas.getContext('2d');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    context.drawImage(video, 0, 0, canvas.width, canvas.height);

    const dataURL = canvas.toDataURL('image/png');

    const formData = new FormData();
    formData.append('class_photo', dataURL);
    formData.append('submit', true);

    fetch('process_attendance.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => { resultDiv.innerHTML = data; })
    .catch(err => { resultDiv.innerHTML = "<p style='color:red;'>Error: " + err + "</p>"; });
});
</script>
</body>
</html>
