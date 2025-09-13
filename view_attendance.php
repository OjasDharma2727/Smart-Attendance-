<?php
include 'config.php';

// Get form inputs
$semester = $_GET['semester'] ?? '';
$subject = $_GET['subject'] ?? '';
$date = $_GET['date'] ?? '';

// Get all semesters for dropdown
$semesterQuery = $conn->query("SELECT DISTINCT semester FROM student_facess ORDER BY semester");
$semesters = [];
while ($row = $semesterQuery->fetch_assoc()) {
    $semesters[] = $row['semester'];
}

// Get all subjects for dropdown  
$subjectQuery = $conn->query("SELECT DISTINCT subject_id FROM class_attendance WHERE subject_id IS NOT NULL ORDER BY subject_id");
$subjects = [];
while ($row = $subjectQuery->fetch_assoc()) {
    $subjects[] = $row['subject_id'];
}

// Build WHERE conditions
$where = [];
if ($semester) $where[] = "sf.semester = '" . $conn->real_escape_string($semester) . "'";
if ($subject) $where[] = "ca.subject_id = '" . $conn->real_escape_string($subject) . "'";
if ($date) $where[] = "ca.date = '" . $conn->real_escape_string($date) . "'";
$whereSQL = $where ? "WHERE " . implode(' AND ', $where) : "";

// Main query - join student_facess with class_attendance
$sql = "
SELECT sf.id, sf.roll_number, sf.name, sf.semester, sf.image_path,
       ca.subject_id, ca.date, 
       COALESCE(ca.status, 'Absent') AS status
FROM student_facess sf
LEFT JOIN class_attendance ca ON sf.id = ca.student_id
$whereSQL
ORDER BY sf.roll_number ASC
";

$result = $conn->query($sql);
if (!$result) die("Database query failed: " . $conn->error);

// Subject mapping for display names
$subjectNames = [
    'CS101' => 'Computer Science Fundamentals',
    'MATH201' => 'Advanced Mathematics',
    'ENG102' => 'English Communication',
    'PHY301' => 'Physics Laboratory',
    // Add more subject mappings as needed
];

// Define base physical path on server where images are stored (adjust to your setup)
$basePhysicalImagePath = 'D:/xampp/htdocs/student_images/'; 

// Define the web URL folder for images relative to document root
$imageWebFolder = '/student_images/';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Attendance Report</title>
<style>
/* (Copy your original CSS styles here unchanged) */
* { margin: 0; padding: 0; box-sizing: border-box; }
body { 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 20px;
}
.container {
    max-width: 1200px;
    margin: 0 auto;
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.1);
    overflow: hidden;
}
.header {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    color: white;
    padding: 30px;
    text-align: center;
}
.header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 10px;
}
.header p {
    font-size: 1.1rem;
    opacity: 0.9;
}
.filters {
    padding: 25px 30px;
    background: #f8f9fc;
    border-bottom: 1px solid #e3e6f0;
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    align-items: center;
    justify-content: center;
}
.filter-group {
    display: flex;
    flex-direction: column;
    gap: 5px;
}
.filter-group label {
    font-weight: 600;
    color: #374151;
    font-size: 0.9rem;
}
.filter-group select,
.filter-group input[type="date"] {
    padding: 10px 15px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 1rem;
    min-width: 180px;
    transition: border-color 0.3s;
}
.filter-group select:focus,
.filter-group input[type="date"]:focus {
    outline: none;
    border-color: #3b82f6;
}
.btn-view {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.2s;
    margin-top: 20px;
}
.btn-view:hover {
    transform: translateY(-2px);
}
.table-container {
    padding: 30px;
    overflow-x: auto;
}
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 10px;
}
thead th {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    color: white;
    padding: 18px 15px;
    text-align: center;
    font-weight: 600;
    font-size: 1rem;
    border-radius: 10px;
}
tbody tr {
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    border-radius: 10px;
    transition: transform 0.2s, box-shadow 0.2s;
}
tbody tr:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}
tbody td {
    padding: 20px 15px;
    text-align: center;
    vertical-align: middle;
    font-size: 0.95rem;
    color: #374151;
    border-radius: 10px;
}
.student-photo {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid #e5e7eb;
    transition: transform 0.3s, border-color 0.3s;
}
.student-photo:hover {
    transform: scale(1.1);
    border-color: #3b82f6;
}
.status {
    font-weight: 700;
    padding: 8px 16px;
    border-radius: 20px;
    text-transform: uppercase;
    font-size: 0.85rem;
}
.status-present {
    background: #d1fae5;
    color: #065f46;
}
.status-absent {
    background: #fee2e2;
    color: #991b1b;
}
.no-records {
    text-align: center;
    padding: 60px 20px;
    color: #6b7280;
    font-size: 1.1rem;
}
.no-records i {
    font-size: 3rem;
    margin-bottom: 20px;
    opacity: 0.3;
}
@media (max-width: 768px) {
    .filters {
        flex-direction: column;
        align-items: stretch;
    }
    .filter-group {
        width: 100%;
    }
    .filter-group select,
    .filter-group input[type="date"] {
        min-width: 100%;
    }
    .header h1 {
        font-size: 2rem;
    }
    .student-photo {
        width: 50px;
        height: 50px;
    }
    tbody td {
        padding: 15px 10px;
        font-size: 0.9rem;
    }
}
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>📊 Attendance Report</h1>
        <p>Track student attendance with detailed insights</p>
    </div>
    
    <div class="filters">
        <form method="GET" style="display: flex; flex-wrap: wrap; gap: 15px; align-items: end; justify-content: center; width: 100%;">
            <div class="filter-group">
                <label for="semester">Semester</label>
                <select name="semester" id="semester">
                    <option value="">-- All Semesters --</option>
                    <?php foreach ($semesters as $sem): ?>
                        <option value="<?php echo htmlspecialchars($sem); ?>" <?php echo ($sem == $semester) ? 'selected' : ''; ?>>
                            Semester <?php echo htmlspecialchars($sem); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="subject">Subject</label>
                <select name="subject" id="subject">
                    <option value="">-- All Subjects --</option>
                    <?php foreach ($subjects as $sub): ?>
                        <option value="<?php echo htmlspecialchars($sub); ?>" <?php echo ($sub == $subject) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($subjectNames[$sub] ?? $sub); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="date">Date</label>
                <input type="date" name="date" id="date" value="<?php echo htmlspecialchars($date); ?>">
            </div>
            
            <button type="submit" class="btn-view">🔍 View Report</button>
        </form>
    </div>
    
    <div class="table-container">
        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Roll Number</th>
                        <th>Student Name</th>
                        <th>Semester</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()):
                        // Determine image source path
                        $imageSrc = '';
                        if (!empty($row['image_path'])) {
                            $imagePath = str_replace('\\', '/', $row['image_path']);
                            // If image_path is an absolute Windows path, convert to relative web path
                            if (stripos($imagePath, $basePhysicalImagePath) === 0) {
                                // Remove base physical path part
                                $relativePath = substr($imagePath, strlen($basePhysicalImagePath));
                                $imageSrc = $imageWebFolder . ltrim($relativePath, '/');
                            } else {
                                // Otherwise assume it's relative or filename stored, prepend web folder
                                $imageSrc = $imageWebFolder . ltrim($imagePath, '/');
                            }
                        }
                    ?>
                        <tr>
                            <td>
                                <?php if ($imageSrc): ?>
                                    <img src="<?php echo htmlspecialchars($imageSrc); ?>"
                                         alt="<?php echo htmlspecialchars($row['name']); ?>"
                                         class="student-photo"
                                         loading="lazy"
                                         onerror="this.onerror=null;this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNzAiIGhlaWdodD0iNzAiIGZpbGw9IiNkZGQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cGF0aCBkPSJNMTIgMTJjMi4yMSAwIDQtMS43OSA0LTRzLTEuNzktNC00LTQtNCAxLjc5LTQgNCAxLjc5IDQgNCA0em0wIDJjLTIuNjcgMC04IDEuMzQtOCA0djJoMTZ2LTJjMC0yLjY2LTUuMzMtNC04LTR6Ii8+PC9zdmc+'; ?>"
                                    >
                                <?php else: ?>
                                    <div style="width:70px; height:70px; border-radius:50%; background:#ddd; display:flex; align-items:center; justify-content:center; color:#888; font-weight:bold; font-size:14px;">
                                        N/A
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['roll_number']); ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['semester']); ?></td>
                            <td><?php echo htmlspecialchars($subjectNames[$row['subject_id']] ?? $row['subject_id'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($row['date'] ?? 'N/A'); ?></td>
                            <td>
                                <span class="status <?php echo strtolower($row['status']) === 'present' ? 'status-present' : 'status-absent'; ?>">
                                    <?php echo htmlspecialchars($row['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-records">
                <i>📭</i>
                <p>No attendance records found for the selected filters.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
