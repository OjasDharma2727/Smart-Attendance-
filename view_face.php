<?php
// Connect to database
$mysqli = new mysqli("localhost", "root", "", "abvgiet_portal");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Handle delete ✅ changed to face_attendance
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $get = $mysqli->query("SELECT image FROM face_attendance WHERE id = $id");
    if ($get->num_rows > 0) {
        $row = $get->fetch_assoc();
        $imgPath = "attendance_images/" . $row['image'];
        if (file_exists($imgPath)) unlink($imgPath);
    }
    $mysqli->query("DELETE FROM face_attendance WHERE id = $id");
    header("Location: view_face.php");
    exit();
}

// Fetch records with camera data ✅ changed to face_attendance
$result = $mysqli->query("SELECT * FROM face_attendance WHERE face_count IS NOT NULL ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Face Attendance Records</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        :root {
            --primary: #4a90e2;
            --secondary: #f5f7fa;
            --danger: #e74c3c;
            --success: #2ecc71;
            --text: #333;
            --shadow: rgba(0, 0, 0, 0.1);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: var(--secondary);
            color: var(--text);
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: var(--primary);
            margin-bottom: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .card {
            display: flex;
            flex-direction: column;
            background: #fff;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px var(--shadow);
            overflow: hidden;
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: scale(1.01);
        }

        .card-content {
            display: flex;
            flex-direction: row;
            padding: 15px;
            align-items: center;
            gap: 20px;
        }

        .card img {
            height: 100px;
            width: 130px;
            object-fit: cover;
            border-radius: 8px;
        }

        .info {
            flex-grow: 1;
        }

        .info p {
            margin: 5px 0;
        }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: flex-end;
            margin-right: 20px;
        }

        .btn {
            padding: 8px 14px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            text-align: center;
        }

        .btn.compare {
            background: var(--primary);
        }

        .btn.delete {
            background: var(--danger);
        }

        @media (max-width: 768px) {
            .card-content {
                flex-direction: column;
                align-items: center;
            }

            .actions {
                flex-direction: row;
                justify-content: center;
                width: 100%;
                margin-top: 10px;
            }

            .info {
                text-align: center;
            }
        }

        .no-records {
            text-align: center;
            color: #888;
            font-size: 18px;
            margin-top: 100px;
        }

        /* ✅ Back button */
        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: var(--success);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin: 30px auto;
            text-align: center;
        }

        .back-btn-container {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📸 Face-Based Attendance Records</h2>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card">
                <div class="card-content">
                    <img src="attendance_images/<?= htmlspecialchars($row['image']) ?>" alt="Attendance Image">
                    <div class="info">
                        <p><strong>📘 Subject:</strong> <?= htmlspecialchars($row['subject']) ?></p>
                        <p><strong>🎓 Semester:</strong> <?= htmlspecialchars($row['semester']) ?></p>
                        <p><strong>👥 Faces Detected:</strong> <?= $row['face_count'] ?></p>
                        <p><strong>🗓️ Date:</strong> <?= $row['date'] ?> | 
                           <strong>🕒 Time:</strong> <?= $row['time_slot'] ?? 'N/A' ?></p>
                    </div>
                    <div class="actions">
                        <a class="btn compare" href="compare_attendance.php?id=<?= $row['id'] ?>">🔍 Compare</a>
                        <a class="btn delete" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure to delete this record?')">🗑️ Delete</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="no-records">😐 No face attendance records found.</p>
    <?php endif; ?>

    <!-- ✅ Back button -->
    <div class="back-btn-container">
        <a href="faculty_dashboard.html" class="back-btn">🔙 Back to Dashboard</a>
    </div>
</div>

</body>
</html>
