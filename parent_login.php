<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Parent Login / Register</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #e0eafc, #cfdef3);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .login-container {
      margin-top: 50px;
    }
    .login-box {
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    .form-title {
      font-weight: 600;
      color: #343a40;
      margin-bottom: 20px;
    }
    .btn-primary, .btn-success {
      font-weight: 500;
    }
  </style>
</head>
<body>
<div class="container login-container">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="login-box">
        <h3 class="text-center form-title">👨‍👩‍👧 Parent Login / Register</h3>
        <form method="POST" action="parent_auth.php">
          
          <!-- Parent Name -->
          <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Enter your name" required>
          </div>

          <!-- Email -->
          <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
          </div>

          <!-- Password -->
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Enter password" required>
          </div>

          <!-- Student Roll -->
          <div class="mb-3">
            <label for="student_roll" class="form-label">Student Roll Number</label>
            <input type="text" name="student_roll" id="student_roll" class="form-control" placeholder="Enter your child's roll number" required>
          </div>

          <!-- Buttons -->
          <button type="submit" name="action" value="register" class="btn btn-primary w-100 mb-2">Register</button>
          <button type="submit" name="action" value="login" class="btn btn-success w-100">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
