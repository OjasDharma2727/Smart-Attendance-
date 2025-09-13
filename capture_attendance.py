import face_recognition
import cv2
import mysql.connector
import pickle
from datetime import datetime

# Connect to database and load all student encodings
conn = mysql.connector.connect(host="localhost", user="root", password="", database="abvgiet_portal")
cursor = conn.cursor()
cursor.execute("SELECT roll_number, face_encoding FROM student_faces")
students = cursor.fetchall()

known_encodings = []
known_rolls = []
for roll, enc_blob in students:
    known_encodings.append(pickle.loads(enc_blob))
    known_rolls.append(roll)

# Open webcam
video_capture = cv2.VideoCapture(0)

ret, frame = video_capture.read()
if ret:
    rgb_frame = frame[:, :, ::-1]
    face_locations = face_recognition.face_locations(rgb_frame)
    face_encodings = face_recognition.face_encodings(rgb_frame, face_locations)

    present_rolls = []
    for face_encoding in face_encodings:
        matches = face_recognition.compare_faces(known_encodings, face_encoding)
        if True in matches:
            first_match_index = matches.index(True)
            roll = known_rolls[first_match_index]
            present_rolls.append(roll)
    
    # Save attendance in DB
    now = datetime.now().strftime("%Y-%m-%d %H:%M:%S")
    for roll in present_rolls:
        cursor.execute(
            "INSERT INTO attendance (roll_number, date_time, status) VALUES (%s,%s,'Present')",
            (roll, now)
        )
    conn.commit()
    print("Attendance marked:", present_rolls)

video_capture.release()
conn.close()
