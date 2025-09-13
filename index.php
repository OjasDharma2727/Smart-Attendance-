<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Mark Attendance By Camera</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;800&display=swap" rel="stylesheet">

  <style>
    /* RESET */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
      align-items: center;
      background: linear-gradient(120deg, #e0f7fa, #e1f5fe, #fce4ec);
      background-size: 300% 300%;
      animation: gradientShift 18s ease infinite;
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /* HEADER (unchanged) */
    .college-header {
      width: 100%;
      background: linear-gradient(90deg, #42a5f5, #64b5f6, #90caf9);
      padding: 18px 20px;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 18px;
      position: sticky;
      top: 0;
      z-index: 5;
      box-shadow: 0 4px 16px rgba(66,165,245,0.3);
      animation: fadeDown 1.2s ease;
    }

    @keyframes fadeDown {
      from { transform: translateY(-60px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    .college-header img {
      width: 70px;
      height: 70px;
      object-fit: contain;
    }

    .college-header h1 {
      font-size: 1.8rem;
      font-weight: 800;
      color: #ffffff;
      text-shadow: 0 2px 6px rgba(0,0,0,0.2);
      letter-spacing: 1.2px;
      text-align: center;
    }

    /* ================= BOX (IMPROVED) ================= */
    .container {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 22px;
      margin-top: 60px;
      padding: 50px 40px;
      width: 440px;
      text-align: center;
      position: relative;
      overflow: hidden;

      /* Smooth shadow for depth */
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12),
                  0 6px 10px rgba(0, 0, 0, 0.08);

      /* Floating effect */
      animation: floatBox 6s ease-in-out infinite;
    }

    @keyframes floatBox {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-8px); }
    }

    /* Subtle animated border glow */
    .container::after {
      content: "";
      position: absolute;
      top: -3px; left: -3px; right: -3px; bottom: -3px;
      border-radius: 24px;
      background: linear-gradient(90deg, #42a5f5, #64b5f6, #90caf9, #42a5f5);
      background-size: 300% 300%;
      animation: borderGlow 10s linear infinite;
      z-index: -1;
    }

    @keyframes borderGlow {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /* Inner shine sweep */
    .container::before {
      content: "";
      position: absolute;
      top: 0;
      left: -150%;
      width: 120%;
      height: 100%;
      background: linear-gradient(120deg, rgba(255,255,255,0.25) 0%, rgba(255,255,255,0) 80%);
      transform: skewX(-25deg);
      animation: shineMove 7s infinite;
    }

    @keyframes shineMove {
      0% { left: -150%; }
      100% { left: 150%; }
    }

    /* Title inside box */
    h2 {
      color: #1976d2;
      margin-bottom: 28px;
      font-size: 1.6rem;
      font-weight: 700;
      text-shadow: 1px 2px 3px rgba(0,0,0,0.1);
    }

    /* NAV LIST */
    ul {
      list-style: none;
      padding: 0;
      margin: 0 0 18px 0;
    }

    li {
      margin: 20px 0;
      opacity: 0;
      animation: slideUp 0.8s ease forwards;
    }

    li:nth-child(1) { animation-delay: 0.3s; }
    li:nth-child(2) { animation-delay: 0.6s; }
    li:nth-child(3) { animation-delay: 0.9s; }

    @keyframes slideUp {
      from { transform: translateY(20px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    a {
      display: block;
      text-decoration: none;
      background: linear-gradient(90deg, #64b5f6, #42a5f5);
      color: #fff;
      padding: 14px 0;
      border-radius: 12px;
      font-weight: bold;
      font-size: 1.08rem;
      box-shadow: 0 4px 14px rgba(66,165,245,0.3);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    a:hover {
      transform: translateY(-3px) scale(1.03);
      box-shadow: 0 8px 24px rgba(66,165,245,0.4);
      background: linear-gradient(90deg, #42a5f5, #64b5f6);
    }

    /* Ripple effect */
    a:active::after {
      content: "";
      position: absolute;
      top: 50%; left: 50%;
      width: 0; height: 0;
      background: rgba(255,255,255,0.5);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      animation: ripple 0.6s linear;
    }
    @keyframes ripple {
      to {
        width: 300%; height: 300%;
        opacity: 0;
      }
    }

    /* BACK BUTTON */
    .back-btn {
      background: linear-gradient(90deg, #81c784, #43a047);
      margin-top: 24px;
    }

    .back-btn:hover {
      background: linear-gradient(90deg, #43a047, #81c784);
    }

    /* FOOTER */
    .footer {
      margin-top: 40px;
      font-size: 0.85rem;
      color: #333;
      text-align: center;
      opacity: 0.8;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
      .college-header h1 { font-size: 1.4rem; }
      .college-header img { width: 55px; height: 55px; }
      .container { width: 92vw; padding: 30px 20px; }
      h2 { font-size: 1.3rem; }
      a { font-size: 1rem; }
    }

    @media (max-width: 480px) {
      .college-header { flex-direction: column; gap: 10px; padding: 12px; }
      .college-header h1 { font-size: 1.2rem; }
      .college-header img { width: 45px; height: 45px; }
      .container { margin-top: 30px; }
    }
  </style>
</head>
<body>

  <!-- HEADER -->
  <div class="college-header">
    <img src="abv logo transparent.png" alt="Logo">
    <h1>Atal Bihari Vajpayee Government Institute of Engineering & Technology - ECE Department</h1>
    <img src="abv logo transparent.png" alt="Logo">
  </div>

  <!-- BOX -->
  <div class="container">
    <h2>Mark Attendance By Camera</h2>
    <ul>
      <li><a href="add_students_live.php">👤 Add Student (Live Camera)</a></li>
      <li><a href="take_class_photo.php">📸 Take Classroom Photo</a></li>
      <li><a href="view_attendance.php">📄 View Attendance</a></li>
    </ul>
    <a href="faculty_dashboard.html" class="back-btn">🔙 Back to Main Portal</a>
  </div>

  <!-- FOOTER -->
  <div class="footer">
    © 2025 Atal Bihari Vajpayee Government Institute of Engineering & Technology, Pragatinagar (H.P.)
  </div>

</body>
</html>
