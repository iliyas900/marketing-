<?php
require_once 'config/database.php';
redirectIfLoggedIn('dashboard.php');

$database = new Database();
$conn = $database->getConnection();

$error = '';
$success = '';
$full_name = '';
$email = '';
$company = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitizeInput($_POST['full_name']);
    $email = sanitizeInput($_POST['email']);
    $company = isset($_POST['company']) ? sanitizeInput($_POST['company']) : '';
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    $errors = [];
    
    if (empty($full_name)) {
        $errors[] = "Full name is required.";
    }
    
    if (empty($email)) {
        $errors[] = "Email address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }
    
    if (empty($errors)) {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $error = "Email already registered. Please login.";
        } else {
            // Create new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, company, role) VALUES (?, ?, ?, ?, 'viewer')");
            
            if ($stmt->execute([$full_name, $email, $hashed_password, $company])) {
                $user_id = $conn->lastInsertId();
                
                // Create default user preferences
                $stmt2 = $conn->prepare("INSERT INTO user_preferences (user_id, email_notifications, partner_updates, system_updates) VALUES (?, 1, 1, 1)");
                $stmt2->execute([$user_id]);
                
                $success = true;
                // Clear form data
                $full_name = '';
                $email = '';
                $company = '';
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    } else {
        $error = implode("<br>", $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - MarketExpand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #000000;
            color: #eef2ff;
            font-size: 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .auth-container {
            width: 100%;
            max-width: 520px;
        }

        .auth-card {
            background: #0a1812;
            border-radius: 48px;
            padding: 48px;
            border: 1px solid #1c4e3a;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .logo-area {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .logo-icon {
            background: #1f8a5c;
            width: 50px;
            height: 50px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .logo-text {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(130deg, #b2f0c5, #3bc98a);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .auth-header h2 {
            font-size: 32px;
            margin-bottom: 8px;
            color: white;
        }

        .auth-header p {
            color: #97b7a8;
            font-size: 18px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #c0f0dc;
            font-size: 16px;
        }

        .form-group label i {
            margin-right: 8px;
            color: #3bc98a;
        }

        .form-group input {
            width: 100%;
            padding: 14px 18px;
            background: #0c2119;
            border: 1px solid #2b7754;
            border-radius: 16px;
            font-size: 18px;
            color: white;
            font-family: 'Inter', sans-serif;
        }

        .form-group input:focus {
            outline: none;
            border-color: #3bc98a;
        }

        .form-group input.error {
            border-color: #e74c3c;
        }

        .btn-primary {
            background: linear-gradient(105deg, #0f6e3f 0%, #1e8b57 100%);
            border: none;
            padding: 14px 28px;
            border-radius: 48px;
            font-weight: 600;
            font-size: 18px;
            color: white;
            cursor: pointer;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-family: 'Inter', sans-serif;
        }

        .btn-primary:hover {
            background: linear-gradient(105deg, #1a7a48 0%, #2ba46a 100%);
            transform: translateY(-2px);
        }

        .auth-footer {
            text-align: center;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid #1c4e3a;
        }

        .auth-footer a {
            color: #3bc98a;
            text-decoration: none;
            font-weight: 600;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-error {
            background: #3e1a1a;
            border: 1px solid #e74c3c;
            color: #f0b2b2;
        }

        .alert-success {
            background: #1a5a3e;
            border: 1px solid #3bc98a;
            color: #b2f0c5;
            text-align: center;
        }

        .alert-success a {
            color: #b2f0c5;
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .auth-card {
                padding: 32px 24px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="logo-area">
                    <div class="logo-icon"><i class="fas fa-chart-line"></i></div>
                    <span class="logo-text">MarketExpand</span>
                </div>
                <h2>Create an account</h2>
                <p>Start your global expansion journey</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> 
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success === true): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> 
                    Account created successfully! 
                    <a href="login.php">Click here to login</a>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Full name</label>
                    <input type="text" name="full_name" placeholder="John Doe" 
                           value="<?php echo htmlspecialchars($full_name); ?>" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email address</label>
                    <input type="email" name="email" placeholder="name@company.com" 
                           value="<?php echo htmlspecialchars($email); ?>" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-building"></i> Company Name (Optional)</label>
                    <input type="text" name="company" placeholder="Your company name" 
                           value="<?php echo htmlspecialchars($company); ?>">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" placeholder="Create a password (min 6 characters)" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-check-circle"></i> Confirm password</label>
                    <input type="password" name="confirm_password" placeholder="Confirm your password" required>
                </div>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-user-plus"></i> Sign Up
                </button>
            </form>
            <div class="auth-footer">
                <p>Already have an account? <a href="login.php">Sign in</a></p>
            </div>
        </div>
    </div>
</body>
</html>