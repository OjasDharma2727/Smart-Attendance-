import os, sys, face_recognition, pickle, numpy as np, mysql.connector

roll = sys.argv[1]
name = sys.argv[2]
semester = sys.argv[3]

folder = f"student_images/{roll}"
files = sorted([os.path.join(folder, f) for f in os.listdir(folder) if f.endswith(".png")])

encodings = []
for f in files:
    img = face_recognition.load_image_file(f)
    enc = face_recognition.face_encodings(img)
    if enc:
        encodings.append(enc[0])

if not encodings:
    print("❌ No faces detected. Try again!")
    sys.exit(0)

avg_encoding = np.mean(encodings, axis=0)
encoded_blob = pickle.dumps(avg_encoding)

# Save to MySQL
conn = mysql.connector.connect(host="localhost", user="root", password="", database="abvgiet_portal")
cursor = conn.cursor()
cursor.execute(
    "INSERT INTO student_faces (roll_number, name, semester, image_path, face_encoding) VALUES (%s,%s,%s,%s,%s)",
    (roll, name, semester, folder, encoded_blob)
)
conn.commit()
conn.close()
print(f"✅ Student {name} added successfully with {len(encodings)} face images!")
