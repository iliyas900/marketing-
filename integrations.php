<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password - MarketExpand</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/auth.css">
</head>
<body class="auth-body">
  <div class="auth-container">
    <div class="auth-card">
      <div class="auth-header">
        <div class="logo-area" style="justify-content: center;">
          A<div class="logo-icon"><i class="fas fa-chart-line"></i></div>
          <span class="logo-text">MarketExpand</span>
        </div>
        <h2>Reset password</h2>
        <p>Enter your email to receive reset instructions</p>
      </div>
      <form class="auth-form">
        <div class="form-group">
          <label><i class="fas fa-envelope"></i> Email address</label>
          <input type="email" placeholder="name@company.com" required>
        </div>
        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
          <i class="fas fa-paper-plane"></i> Send Reset Link
        </button>
      </form>
      <div class="auth-footer">
        <p><a href="login.php"><i class="fas fa-arrow-left"></i> Back to Sign In</a></p>
      </div>
    </div>
  </div>
  <script src="../js/auth.js"></script>
</body>
</html>