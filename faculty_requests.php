<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Approve / Reject actions
if (isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    if ($action == "approve") {
        $conn->query("UPDATE attendance_requests SET status='Approved' WHERE id=$id");
    } elseif ($action == "reject") {
        $conn->query("UPDATE attendance_requests SET status='Rejected' WHERE id=$id");
    }
}

// Fetch all requests
$result = $conn->query("SELECT * FROM attendance_requests ORDER BY requested_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Faculty - Attendance Change Requests</title>
  <style>
      body {
          background: linear-gradient(135deg, #e3f0ff 0%, #f9f9f9 100%);
          font-family: 'Segoe UI', 'Arial', sans-serif;
          margin: 0;
          padding: 0;
          color: #222;
      }
      .container {
          max-width: 1100px;
          margin: 40px auto;
          background: #fff;
          border-radius: 18px;
          box-shadow: 0 8px 32px rgba(25,118,210,0.13), 0 1.5px 8px #90caf9;
          padding: 36px 28px 28px 28px;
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
      table {
          width: 100%;
          border-collapse: collapse;
          background: #f8fbff;
          border-radius: 12px;
          overflow: hidden;
          box-shadow: 0 2px 8px 0 #e3f2fd;
          margin-top: 18px;
      }
      th, td {
          padding: 14px 10px;
          text-align: center;
          font-size: 1.05rem;
      }
      th {
          background: linear-gradient(90deg, #1976d2 60%, #42a5f5 100%);
          color: #fff;
          font-weight: 700;
          font-size: 1.08rem;
          letter-spacing: 0.5px;
          border: none;
      }
      tr:nth-child(even) {
          background: #e3f2fd;
      }
      tr:nth-child(odd) {
          background: #fff;
      }
      td {
          border-bottom: 1px solid #bbdefb;
      }
      .status-pending {
          color: #f9a825;
          font-weight: bold;
      }
      .status-approved {
          color: #388e3c;
          font-weight: bold;
      }
      .status-rejected {
          color: #c62828;
          font-weight: bold;
      }
      .action-btn {
          text-decoration: none;
          padding: 8px 18px;
          border-radius: 8px;
          margin: 0 4px;
          font-size: 15px;
          font-weight: 600;
          border: none;
          transition: background 0.18s, color 0.18s, box-shadow 0.15s;
          box-shadow: 0 2px 8px 0 #e3f2fd;
          display: inline-block;
      }
      .approve {
          background: linear-gradient(90deg, #388e3c 60%, #66bb6a 100%);
          color: #fff;
      }
      .approve:hover {
          background: linear-gradient(90deg, #2e7d32 60%, #388e3c 100%);
          color: #fff;
      }
      .reject {
          background: linear-gradient(90deg, #c62828 60%, #ef5350 100%);
          color: #fff;
      }
      .reject:hover {
          background: linear-gradient(90deg, #b71c1c 60%, #c62828 100%);
          color: #fff;
      }
      @media (max-width: 900px) {
          .container {
              padding: 10px 2vw 10px 2vw;
          }
          table, thead, tbody, th, td, tr {
              display: block;
              width: 100%;
          }
          thead {
              display: none;
          }
          tr {
              margin-bottom: 18px;
              background: #f4f8fb;
              border-radius: 10px;
              box-shadow: 0 1px 4px #e3f2fd;
              padding: 10px 0;
          }
          td {
              border: none;
              position: relative;
              padding-left: 48%;
              text-align: left;
              font-size: 1.05rem;
              min-height: 36px;
          }
          td:before {
              position: absolute;
              left: 12px;
              top: 50%;
              transform: translateY(-50%);
              width: 44%;
              white-space: nowrap;
              font-weight: bold;
              color: #1976d2;
              font-size: 0.98rem;
          }
          td:nth-child(1):before { content: "Roll No"; }
          td:nth-child(2):before { content: "Name"; }
          td:nth-child(3):before { content: "Semester"; }
          td:nth-child(4):before { content: "Subject"; }
          td:nth-child(5):before { content: "Date"; }
          td:nth-child(6):before { content: "Reason"; }
          td:nth-child(7):before { content: "Status"; }
          td:nth-child(8):before { content: "Action"; }
      }
  </style>
</head>
<body>
  <div class="container">
    <h2>📋 Attendance Change Requests</h2>
    <?php if ($result->num_rows > 0): ?>
    <table>
        <thead>
        <tr>
            <th>Roll No</th>
            <th>Name</th>
            <th>Semester</th>
            <th>Subject</th>
            <th>Date</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['roll_number']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['semester']) ?></td>
            <td><?= htmlspecialchars($row['subject']) ?></td>
            <td><?= htmlspecialchars($row['date']) ?></td>
            <td><?= htmlspecialchars($row['reason']) ?></td>
            <td class="<?php 
                if ($row['status'] == 'Pending') echo 'status-pending';
                elseif ($row['status'] == 'Approved') echo 'status-approved';
                else echo 'status-rejected';
            ?>">
                <?= $row['status'] ?>
            </td>
            <td>
                <?php if($row['status'] == 'Pending'): ?>
                    <a class="action-btn approve" href="?action=approve&id=<?= $row['id'] ?>">✅ Approve</a>
                    <a class="action-btn reject" href="?action=reject&id=<?= $row['id'] ?>">❌ Reject</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="text-align:center; color: #666;">No requests submitted yet.</p>
    <?php endif; ?>
  </div>
</body>
</html>
