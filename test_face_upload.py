import cv2
import requests
import os
from datetime import datetime

# Capture from webcam
cap = cv2.VideoCapture(0)
ret, frame = cap.read()
cap.release()

if not ret:
    print("Failed to capture image.")
    exit()

# Face detection
face_cascade = cv2.CascadeClassifier(cv2.data.haarcascades + "haarcascade_frontalface_default.xml")
gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)
faces = face_cascade.detectMultiScale(gray, 1.1, 4)

# Face count
face_count = len(faces)
print(f"Detected {face_count} face(s)")

# Ensure uploads folder exists
save_dir = "D:/xampp/htdocs/abvgiet_portal/uploads"
if not os.path.exists(save_dir):
    os.makedirs(save_dir)

# Create filename and full local save path
timestamp = datetime.now().strftime("%Y%m%d_%H%M%S")
filename = f"class_{timestamp}.jpg"
filepath = os.path.join(save_dir, filename)

# Save the image locally
cv2.imwrite(filepath, frame)
print(f"Saved image as {filepath}")

# Send to server
url = "http://localhost/abvgiet_portal/face_data_save.php"
with open(filepath, "rb") as img_file:
    files = {"image": (filename, img_file, "image/jpeg")}
    data = {"face_count": face_count}
    response = requests.post(url, files=files, data=data)

# Output server response
print("Server response:")
print(response.text)
