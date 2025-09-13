<?php
include 'config.php';
$msg = "";

// Absolute paths
$base_path = "D:/xampp/htdocs/abvgiet_portal/";
$python_path = $base_path."python/encode_faces.py";
$encodings_folder = $base_path."encodings/";

// Ensure encodings folder exists
if(!is_dir($encodings_folder)) mkdir($encodings_folder, 0777, true);

// ✅ Handle Delete Student
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM student_facess WHERE id='$delete_id'");
    $msg = "✅ Student record deleted successfully!";
}

// ✅ Handle Add Student
if(isset($_POST['submit'])){
    $roll_number = trim($_POST['roll_number']);
    $name = trim($_POST['name']);
    $semester = $_POST['semester'];
    $images = isset($_POST['images']) ? json_decode($_POST['images'], true) : [];

    if(!$images || !is_array($images) || count($images) < 20){
        $msg = "❌ Please capture at least 20 images before submitting.";
    } else {
        $check = $conn->prepare("SELECT id FROM student_facess WHERE roll_number=?");
        $check->bind_param("s", $roll_number);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0){
            $msg = "❌ Roll Number <strong>$roll_number</strong> already exists!";
        } else {
            $folder = $base_path."student_images/".$roll_number."_".time();
            if(!is_dir($folder)) mkdir($folder, 0777, true);

            $failed_images = [];
            foreach($images as $index => $img){
                $img = str_replace('data:image/png;base64,', '', $img);
                $img = str_replace(' ', '+', $img);
                $file = $folder."/img_".$index.".png";
                file_put_contents($file, base64_decode($img));

                $encoding_file = $encodings_folder.$roll_number."_".$index.".pkl";
                $command = "python \"$python_path\" \"$file\" \"$encoding_file\" 2>&1";
                $output = shell_exec($command);

                if(strpos($output, "❌ No face detected") !== false){
                    $failed_images[] = $index;
                }
            }

            $last_encoding = $encodings_folder.$roll_number."_".(count($images)-1).".pkl";
            $stmt = $conn->prepare("INSERT INTO student_facess (roll_number, name, semester, image_path, encoding_path) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssiss", $roll_number, $name, $semester, $folder, $last_encoding);
            $stmt->execute();
            $stmt->close();

            $msg = "✅ Student <strong>$name</strong> added successfully with ".count($images)." images.";
            if(count($failed_images) > 0){
                $msg .= "<br>⚠ Faces not detected in images: ".implode(", ", $failed_images);
            }
        }
        $check->close();
    }
}

// Convert number to ordinal string
function ordinal($number){
    $ends = ['th','st','nd','rd','th','th','th','th','th','th'];
    if ((($number %100) >= 11) && (($number%100) <= 13))
        return $number. 'th';
    else
        return $number. $ends[$number % 10];
}

// ✅ Semester filter
$filter_semester = isset($_GET['filter_semester']) ? intval($_GET['filter_semester']) : 0;
$sql = "SELECT * FROM student_facess";
if($filter_semester > 0){
    $sql .= " WHERE semester=$filter_semester";
}
$sql .= " ORDER BY semester, roll_number ASC";
$students = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student - Live Camera</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f4f8; margin: 0; padding: 0; }
        .container { max-width: 950px; margin: 20px auto; padding: 25px; background: #fff; border-radius: 12px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        video { width: 100%; border-radius: 8px; margin-bottom: 10px; }
        #gallery { display: flex; flex-wrap: wrap; margin-top: 10px; }
        #gallery img { width: 60px; height: 60px; margin: 5px; border-radius: 5px; border: 1px solid #ccc; }
        label { display: block; margin-top: 12px; color: #555; font-weight: 600; }
        input, select, button { width: 100%; padding: 10px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc; font-size: 16px; }
        button { background: #4CAF50; color: white; border: none; cursor: pointer; transition: all 0.3s ease; }
        button:hover { background: #45a049; transform: translateY(-2px);}
        p.msg { padding: 10px; background: #f9f9f9; border-radius: 6px; border-left: 5px solid #4CAF50; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #007BFF; color: white; }
        tr:hover { background: #f1f1f1; }
        .delete-btn { background: #F44336; color: white; padding: 6px 12px; border: none; border-radius: 5px; cursor: pointer; }
        .delete-btn:hover { background: #d32f2f; }
        .filter-form { text-align: center; margin: 15px 0; }
    </style>
</head>
<body>
<div class="container">
    <h2>Add Student with Live Camera</h2>

    <?php if($msg): ?>
        <p class="msg"><?php echo $msg; ?></p>
    <?php endif; ?>

    <video id="video" autoplay></video>
    <button id="captureBtn">Capture Image</button>
    <p>Images Captured: <span id="count">0</span>/20</p>
    <div id="gallery"></div>

    <form method="POST" id="studentForm">
        <input type="hidden" name="images" id="images">
        <label>Roll Number:</label>
        <input type="text" name="roll_number" placeholder="Enter Roll Number" required>
        <label>Name:</label>
        <input type="text" name="name" placeholder="Enter Student Name" required>
        <label>Semester:</label>
        <select name="semester" required>
            <?php for($i=1;$i<=8;$i++): ?>
                <option value="<?php echo $i; ?>"><?php echo ordinal($i); ?> Semester</option>
            <?php endfor; ?>
        </select>
        <button type="submit" name="submit">Add Student</button>
    </form>

    <!-- ✅ Student List -->
    <h2>View Students</h2>
    <form method="get" class="filter-form">
        <label>Filter by Semester:</label>
        <select name="filter_semester" onchange="this.form.submit()">
            <option value="0">All Semesters</option>
            <?php for($i=1;$i<=8;$i++): ?>
                <option value="<?php echo $i; ?>" <?php if($filter_semester==$i) echo "selected"; ?>>
                    <?php echo ordinal($i); ?> Semester
                </option>
            <?php endfor; ?>
        </select>
    </form>

    <table>
        <tr>
            <th>Roll Number</th>
            <th>Name</th>
            <th>Semester</th>
            <th>Image Path</th>
            <th>Action</th>
        </tr>
        <?php if($students->num_rows > 0): ?>
            <?php while($row = $students->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['roll_number']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo ordinal($row['semester']); ?></td>
                    <td><?php echo basename($row['image_path']); ?></td>
                    <td>
                        <a href="?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('⚠️ Are you sure you want to delete this student?');">
                            <button type="button" class="delete-btn">Delete</button>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">No students found.</td></tr>
        <?php endif; ?>
    </table>
</div>

<script>
let video = document.getElementById('video');
let captureBtn = document.getElementById('captureBtn');
let gallery = document.getElementById('gallery');
let imagesInput = document.getElementById('images');
let capturedImages = [];

navigator.mediaDevices.getUserMedia({ video: true })
.then(stream => { video.srcObject = stream; })
.catch(err => { alert("Camera not accessible: " + err); });

captureBtn.addEventListener('click', () => {
    if(capturedImages.length >= 20){
        alert("✅ Captured 20 images. Ready to submit!");
        return;
    }
    let canvas = document.createElement('canvas');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
    let dataURL = canvas.toDataURL('image/png');
    capturedImages.push(dataURL);
    let img = document.createElement('img');
    img.src = dataURL;
    gallery.appendChild(img);
    document.getElementById('count').innerText = capturedImages.length;
    imagesInput.value = JSON.stringify(capturedImages);
});
</script>
</body>
</html>
