import cv2
import sys
import mediapipe as mp

def count_faces(image_path):
    mp_face_detection = mp.solutions.face_detection

    # Read image
    image = cv2.imread(image_path)
    if image is None:
        print(0)  # return 0 if file not found
        return

    # Initialize face detection
    with mp_face_detection.FaceDetection(model_selection=1, min_detection_confidence=0.4) as face_detection:
        image_rgb = cv2.cvtColor(image, cv2.COLOR_BGR2RGB)
        results = face_detection.process(image_rgb)

        # Count faces
        face_count = 0
        if results.detections:
            face_count = len(results.detections)

        # ⚡ Print ONLY the count (important for PHP integration)
        print(face_count)

if __name__ == "__main__":
    if len(sys.argv) != 2:
        print(0)
    else:
        count_faces(sys.argv[1])
