<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mark Attendance</title>
  <style>
    body {
      background: linear-gradient(135deg, #e3f0ff 0%, #f9f9f9 100%);
      font-family: 'Segoe UI', 'Arial', sans-serif;
      min-height: 100vh;
      margin: 0;
      padding: 0;
      color: #222;
    }

    h2 {
      text-align: center;
      color: #1976d2;
      margin-bottom: 28px;
      font-size: 2.1rem;
      letter-spacing: 1px;
      font-weight: 700;
      text-shadow: 0 2px 8px #bbdefb33;
    }

    .main-container {
      background: #fff;
      max-width: 950px;
      margin: 40px auto 0 auto;
      padding: 40px 32px 32px 32px;
      border-radius: 24px;
      box-shadow: 0 8px 32px rgba(25,118,210,0.13), 0 1.5px 8px #90caf9;
      color: #1976d2;
      position: relative;
      overflow: hidden;
      border: 1.5px solid #e3f2fd;
    }

    .camera-btn {
      display: block;
      width: 90%;
      max-width: 400px;
      margin: 10px auto 25px auto;
      padding: 14px;
      font-size: 18px;
      background: linear-gradient(90deg, #1976d2 60%, #42a5f5 100%);
      color: #fff;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      text-align: center;
      font-weight: 600;
      box-shadow: 0 2px 8px 0 rgba(25,118,210,0.10);
      transition: background 0.2s, color 0.2s, transform 0.18s;
    }

    .camera-btn:hover {
      background: linear-gradient(90deg, #1565c0 60%, #1976d2 100%);
      color: #fff;
      transform: translateY(-2px) scale(1.03);
    }

    .filters {
      margin-bottom: 24px;
      text-align: center;
      background: #e3f2fd;
      padding: 18px 0 10px 0;
      border-radius: 12px;
      box-shadow: 0 2px 8px #e3f2fd;
      max-width: 700px;
      margin-left: auto;
      margin-right: auto;
    }

    .filters label {
      font-weight: 600;
      color: #1976d2;
      margin-right: 8px;
    }

    select, input[type="date"] {
      padding: 10px;
      font-size: 16px;
      margin: 7px 8px 7px 0;
      border-radius: 6px;
      border: 1.5px solid #bbdefb;
      background: #f4f8fb;
      color: #1976d2;
      font-weight: 500;
      outline: none;
      transition: border 0.2s;
    }

    select:focus, input[type="date"]:focus {
      border: 1.5px solid #1976d2;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      margin-top: 18px;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 2px 8px 0 #e3f2fd;
    }

    th, td {
      border: 1px solid #bbdefb;
      padding: 12px 8px;
      text-align: center;
      font-size: 1rem;
    }

    th {
      background: linear-gradient(90deg, #1976d2 60%, #42a5f5 100%);
      color: white;
      font-weight: 700;
      font-size: 1.08rem;
      letter-spacing: 0.5px;
    }

    /* Increase student name size */
    td:nth-child(3) {
      font-size: 1.18rem;
      font-weight: 600;
      color: #1565c0;
      letter-spacing: 0.5px;
    }
    /* Increase roll number size */
    td:nth-child(2) {
      font-size: 1.12rem;
      font-weight: 500;
      color: #1976d2;
      letter-spacing: 0.3px;
    }
    /* Style Absent checkbox section */
    td:nth-child(4) {
      font-size: 1.08rem;
      font-weight: 500;
      color: #c62828;
      letter-spacing: 0.2px;
    }
    td:nth-child(4) input[type="checkbox"] {
      transform: scale(1.2);
      margin-right: 6px;
      accent-color: #c62828;
      vertical-align: middle;
    }

    .submit-btn {
      margin-top: 24px;
      padding: 14px 32px;
      background: linear-gradient(90deg, #388e3c 60%, #66bb6a 100%);
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      display: block;
      margin-left: auto;
      margin-right: auto;
      box-shadow: 0 2px 8px 0 #a5d6a7;
      transition: background 0.2s, transform 0.18s;
    }

    .submit-btn:hover {
      background: linear-gradient(90deg, #2e7d32 60%, #388e3c 100%);
      transform: translateY(-2px) scale(1.03);
    }

    @media screen and (max-width: 768px) {
      .main-container {
        max-width: 99vw;
        padding: 10px 2vw 10px 2vw;
      }
      th, td {
        font-size: 14px;
      }
      .camera-btn, .submit-btn {
        width: 100%;
      }
      .filters {
        padding: 10px 2vw 10px 2vw;
      }
    }
  </style>
</head>
<body>
  <div class="main-container">
    <h2>Mark Attendance</h2>
    <!-- 📸 Camera Attendance Button -->
    <a href="face_data.php">
      <button class="camera-btn">Mark Attendance by Camera</button>
    </a>
    <form method="GET" action="">
      <div class="filters">
        <label><strong>Select Semester:</strong></label>
        <select name="semester" onchange="this.form.submit()" required>
          <option value="">-- Select Semester --</option>
          <?php
          $semesters = ['1st','2nd','3rd','4th','5th','6th','7th','8th'];
          foreach ($semesters as $sem) {
            $selected = (isset($_GET['semester']) && $_GET['semester'] == $sem) ? 'selected' : '';
            echo "<option value='$sem' $selected>$sem</option>";
          }
          ?>
        </select>
        <?php if (isset($_GET['semester'])): ?>
          <label><strong>Select Subject:</strong></label>
          <select name="subject" onchange="this.form.submit()" required>
            <option value="">-- Select Subject --</option>
            <?php
            $conn = new mysqli("localhost", "root", "", "abvgiet_portal");
            $selectedSemester = $_GET['semester'];
            $subSql = "SELECT subject_name FROM subjects WHERE semester = '$selectedSemester'";
            $subResult = $conn->query($subSql);
            while ($row = $subResult->fetch_assoc()) {
              $subject = $row['subject_name'];
              $selected = (isset($_GET['subject']) && $_GET['subject'] == $subject) ? 'selected' : '';
              echo "<option value=\"$subject\" $selected>$subject</option>";
            }
            ?>
          </select>
        <?php endif; ?>
      </div>
    </form>
    <?php
    if (isset($_GET['semester']) && isset($_GET['subject']) && $_GET['semester'] && $_GET['subject']) {
      $selectedSemester = $_GET['semester'];
      $selectedSubject = $_GET['subject'];
      echo "<form action='save_attendance.php' method='POST'>";
      echo "<input type='hidden' name='semester' value='$selectedSemester'>";
      echo "<input type='hidden' name='subject' value='$selectedSubject'>";
      echo "<label for='date'><strong>Select Date:</strong></label>
            <input type='date' id='date' name='date' value='" . date('Y-m-d') . "' required /><br><br>";
      echo "<label for='time_slot'><strong>Select Time Slot:</strong></label>
            <select name='time_slot' id='time_slot' required>
              <option value=''>-- Select Time Slot --</option>
              <option value='09:00 AM'>09:00 AM</option>
              <option value='10:00 AM'>10:00 AM</option>
              <option value='11:15 AM'>11:15 AM</option>
              <option value='12:15 PM'>12:15 PM</option>
              <option value='01:15 PM'>01:15 PM</option>
              <option value='02:00 PM'>02:00 PM</option>
              <option value='03:00 PM'>03:00 PM</option>
              <option value='04:00 PM'>04:00 PM</option>
            </select><br><br>";
      echo "<table>
              <tr>
                <th>Sr. No</th>
                <th>Roll Number</th>
                <th>Name</th>
                <th>Mark Absent</th>
              </tr>";
      $studentSql = "SELECT roll_number, name FROM students WHERE semester = '$selectedSemester' ORDER BY roll_number ASC";
      $studentResult = $conn->query($studentSql);
      $sr = 1;
      if ($studentResult->num_rows > 0) {
        while ($row = $studentResult->fetch_assoc()) {
          $roll = htmlspecialchars($row['roll_number']);
          $name = htmlspecialchars($row['name']);
          echo "<tr>
                  <td>$sr</td>
                  <td><input type='hidden' name='roll_number[]' value='$roll'>$roll</td>
                  <td><input type='hidden' name='name[]' value='$name'>$name</td>
                  <td>
                    <input type='checkbox' name='absent[]' value='$roll'> Absent
                  </td>
                </tr>";
          $sr++;
        }
      } else {
        echo "<tr><td colspan='4'>No students found for this semester.</td></tr>";
      }
      echo "</table>";
      echo "<br><button type='submit' class='submit-btn'>Save Attendance</button></form>";
    }
    ?>
  </div>
</body>
</html>
