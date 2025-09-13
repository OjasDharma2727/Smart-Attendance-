<?php
session_start();
$conn = new mysqli("localhost", "root", "", "abvgiet_portal");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['parent_id'])) {
    die("Please login first.");
}

$parent_id = intval($_SESSION['parent_id']);
$result = $conn->query("SELECT * FROM parents WHERE id = $parent_id");
$parent = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = trim($_POST['message']);

    if (!empty($message)) {
        $stmt = $conn->prepare("INSERT INTO parent_feedback (parent_name, student_roll, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $parent['name'], $parent['student_roll'], $message);
        $stmt->execute();
        $stmt->close();
        $success = "Feedback submitted successfully!";
    } else {
        $error = "Message cannot be empty.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Parent Feedback</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e3f0ff 0%, #f9f9f9 100%);
            padding: 0;
            margin: 0;
            color: #222;
        }
        .form-container {
            max-width: 700px;
            margin: 40px auto 20px auto;
            background: #fff;
            padding: 32px 28px 24px 28px;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(25,118,210,0.13), 0 1.5px 8px #90caf9;
        }
        h2 {
            text-align: center;
            color: #1976d2;
            margin-bottom: 24px;
            font-size: 2rem;
            letter-spacing: 1px;
            font-weight: 700;
            text-shadow: 0 2px 8px #bbdefb33;
        }
        .msg-success {
            color: #388e3c;
            background: #e8f5e9;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 16px;
            text-align: center;
            font-weight: 600;
        }
        .msg-error {
            color: #c62828;
            background: #ffebee;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 16px;
            text-align: center;
            font-weight: 600;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        label {
            font-weight: 600;
            color: #1976d2;
            margin-bottom: 3px;
        }
        input, textarea, button {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1.5px solid #bbdefb;
            font-size: 1rem;
            margin-bottom: 8px;
            background: #f4f8fb;
            color: #1976d2;
            font-weight: 500;
            outline: none;
            transition: border 0.2s;
        }
        input:focus, textarea:focus {
            border: 1.5px solid #1976d2;
        }
        textarea {
            min-height: 80px;
            resize: vertical;
        }
        button {
            background: linear-gradient(90deg, #1976d2 60%, #42a5f5 100%);
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.08rem;
            margin-top: 8px;
            box-shadow: 0 2px 8px 0 rgba(25,118,210,0.10);
            transition: background 0.2s, color 0.2s, transform 0.18s;
        }
        button:hover {
            background: linear-gradient(90deg, #1565c0 60%, #1976d2 100%);
            color: #fff;
            transform: translateY(-2px) scale(1.03);
        }
        @media (max-width: 800px) {
            .form-container {
                padding: 10px 2vw 10px 2vw;
            }
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Submit Feedback</h2>
    <?php if (!empty($success)): ?>
        <div class="msg-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="msg-error"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <label>Parent Name:</label>
        <input type="text" value="<?= htmlspecialchars($parent['name']) ?>" readonly>
        <label>Student Roll:</label>
        <input type="text" value="<?= htmlspecialchars($parent['student_roll']) ?>" readonly>
        <label>Message:</label>
        <textarea name="message" required></textarea>
        <button type="submit">Submit Feedback</button>
    </form>
</div>
</body>
</html>
        @media (max-width: 800px) {
            .form-container, .feedback-container {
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
            td:nth-child(1):before { content: "Parent Name"; }
            td:nth-child(2):before { content: "Student Roll"; }
            td:nth-child(3):before { content: "Message"; }
            td:nth-child(4):before { content: "Date"; }
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Submit Feedback</h2>
    <?php if (!empty($success)): ?>
        <div class="msg-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="msg-error"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <label>Parent Name:</label>
        <input type="text" value="<?= htmlspecialchars($parent['name']) ?>" readonly>
        <label>Student Roll:</label>
        <input type="text" value="<?= htmlspecialchars($parent['student_roll']) ?>" readonly>
        <label>Message:</label>
        <textarea name="message" required></textarea>
        <button type="submit">Submit Feedback</button>
    </form>
</div>

<div class="feedback-container">
    <h2>All Feedback</h2>
    <table>
        <tr>
            <th>Parent Name</th>
            <th>Student Roll</th>
            <th>Message</th>
            <th>Date</th>
        </tr>
        <?php while($row = $feedback->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['parent_name']) ?></td>
            <td><?= htmlspecialchars($row['student_roll']) ?></td>
            <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
            <td><?= $row['date'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
