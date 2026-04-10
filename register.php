<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | MarketExpand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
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
            line-height: 1.4;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0a0f1a;
        }
        ::-webkit-scrollbar-thumb {
            background: #2c7a4d;
            border-radius: 10px;
        }

        /* Register Container */
        .register-container {
            max-width: 520px;
            width: 100%;
            background: #0a1812;
            border-radius: 48px;
            border: 1px solid #1c4e3a;
            overflow: hidden;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header */
        .register-header {
            padding: 40px 40px 0 40px;
            text-align: center;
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

        .register-header h2 {
            font-size: 32px;
            margin-bottom: 8px;
            color: white;
        }

        .register-header p {
            color: #97b7a8;
            font-size: 18px;
        }

        /* Form */
        .register-form {
            padding: 32px 40px 40px 40px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 500;
            color: #c0f0dc;
            font-size: 16px;
        }

        .form-group label i {
            margin-right: 8px;
            color: #3bc98a;
            width: 20px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 18px;
            background: #0c2119;
            border: 1.5px solid #2b7754;
            border-radius: 16px;
            font-size: 18px;
            color: white;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #3bc98a;
            box-shadow: 0 0 0 3px rgba(59, 201, 138, 0.1);
        }

        .form-group input::placeholder {
            color: #4a6b5e;
        }

        .form-group input.error {
            border-color: #e74c3c;
        }

        .error-message {
            color: #e74c3c;
            font-size: 13px;
            margin-top: 6px;
            display: none;
        }

        .error-message.show {
            display: block;
        }

        /* Password Strength */
        .password-strength {
            margin-top: 8px;
        }

        .strength-bars {
            display: flex;
            gap: 6px;
            margin-bottom: 6px;
        }

        .strength-bar {
            height: 4px;
            flex: 1;
            background: #1c4e3a;
            border-radius: 4px;
            transition: all 0.2s;
        }

        .strength-bar.weak {
            background: #e74c3c;
        }

        .strength-bar.medium {
            background: #f39c12;
        }

        .strength-bar.strong {
            background: #3bc98a;
        }

        .strength-text {
            font-size: 12px;
            color: #97b7a8;
        }

        /* Terms Checkbox */
        .terms-group {
            margin-bottom: 28px;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            font-size: 15px;
            color: #97b7a8;
        }

        .checkbox-label input {
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: #3bc98a;
        }

        .checkbox-label a {
            color: #3bc98a;
            text-decoration: none;
        }

        .checkbox-label a:hover {
            text-decoration: underline;
        }

        /* Buttons */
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
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-family: 'Inter', sans-serif;
        }

        .btn-primary:hover {
            background: linear-gradient(105deg, #1a7a48 0%, #2ba46a 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 180, 100, 0.3);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 28px 0;
            color: #4a6b5e;
            font-size: 14px;
        }

        .divider-line {
            flex: 1;
            height: 1px;
            background: #1c4e3a;
        }

        /* Social Buttons */
        .social-buttons {
            display: flex;
            gap: 16px;
            margin-bottom: 28px;
        }

        .social-btn {
            flex: 1;
            background: #0c2119;
            border: 1px solid #2b7754;
            padding: 12px;
            border-radius: 48px;
            color: #c0f0dc;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-family: 'Inter', sans-serif;
        }

        .social-btn:hover {
            background: #0d2b1f;
            border-color: #3bc98a;
            color: white;
        }

        /* Login Link */
        .login-link {
            text-align: center;
            padding-top: 24px;
            border-top: 1px solid #1c4e3a;
            margin-top: 8px;
        }

        .login-link p {
            color: #97b7a8;
            font-size: 16px;
        }

        .login-link a {
            color: #3bc98a;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* Alert Messages */
        .alert {
            padding: 14px 18px;
            border-radius: 16px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: #1a5a3e;
            border: 1px solid #3bc98a;
            color: #b2f0c5;
        }

        .alert-error {
            background: #3e1a1a;
            border: 1px solid #e74c3c;
            color: #f0b2b2;
        }

        .alert i {
            font-size: 18px;
        }

        .hidden {
            display: none;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .register-container {
                border-radius: 32px;
            }
            .register-header {
                padding: 30px 24px 0 24px;
            }
            .register-form {
                padding: 24px 24px 32px 24px;
            }
            .social-buttons {
                flex-direction: column;
            }
            body {
                padding: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <div class="logo-area">
                <div class="logo-icon"><i class="fas fa-chart-line"></i></div>
                <span class="logo-text">MarketExpand</span>
            </div>
            <h2>Create an account</h2>
            <p>Start your global expansion journey</p>
        </div>

        <div class="register-form">
            <!-- Alert Messages -->
            <div id="alertMessage" class="alert hidden"></div>

            <!-- Registration Form -->
            <form id="registerForm">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Full Name</label>
                    <input type="text" id="fullName" placeholder="John Doe" required>
                    <div class="error-message" id="nameError">Please enter your full name</div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" id="email" placeholder="name@company.com" required>
                    <div class="error-message" id="emailError">Please enter a valid email address</div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-building"></i> Company Name</label>
                    <input type="text" id="company" placeholder="Your company name">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" id="password" placeholder="Create a strong password" required>
                    <div class="password-strength">
                        <div class="strength-bars">
                            <div class="strength-bar" id="bar1"></div>
                            <div class="strength-bar" id="bar2"></div>
                            <div class="strength-bar" id="bar3"></div>
                            <div class="strength-bar" id="bar4"></div>
                        </div>
                        <span class="strength-text" id="strengthText">Enter a password</span>
                    </div>
                    <div class="error-message" id="passwordError">Password must be at least 6 characters</div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-check-circle"></i> Confirm Password</label>
                    <input type="password" id="confirmPassword" placeholder="Confirm your password" required>
                    <div class="error-message" id="confirmError">Passwords do not match</div>
                </div>

                <div class="terms-group">
                    <label class="checkbox-label">
                        <input type="checkbox" id="termsCheckbox">
                        <span>I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></span>
                    </label>
                </div>

                <button type="submit" class="btn-primary" id="registerBtn">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </form>

            <div class="divider">
                <div class="divider-line"></div>
                <span>OR</span>
                <div class="divider-line"></div>
            </div>

            <div class="social-buttons">
                <button class="social-btn" onclick="socialSignup('google')">
                    <i class="fab fa-google"></i> Google
                </button>
                <button class="social-btn" onclick="socialSignup('linkedin')">
                    <i class="fab fa-linkedin"></i> LinkedIn
                </button>
                <button class="social-btn" onclick="socialSignup('microsoft')">
                    <i class="fab fa-microsoft"></i> Microsoft
                </button>
            </div>

            <div class="login-link">
                <p>Already have an account? <a href="login.php">Sign in</a></p>
            </div>
        </div>
    </div>

    <script>
        // DOM Elements
        const form = document.getElementById('registerForm');
        const fullName = document.getElementById('fullName');
        const email = document.getElementById('email');
        const company = document.getElementById('company');
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirmPassword');
        const termsCheckbox = document.getElementById('termsCheckbox');
        const registerBtn = document.getElementById('registerBtn');
        
        // Error elements
        const nameError = document.getElementById('nameError');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');
        const confirmError = document.getElementById('confirmError');
        
        // Alert
        const alertMessage = document.getElementById('alertMessage');
        
        // Password strength elements
        const bar1 = document.getElementById('bar1');
        const bar2 = document.getElementById('bar2');
        const bar3 = document.getElementById('bar3');
        const bar4 = document.getElementById('bar4');
        const strengthText = document.getElementById('strengthText');
        
        // Password strength checker
        function checkPasswordStrength(pwd) {
            let strength = 0;
            
            if (pwd.length >= 6) strength++;
            if (pwd.length >= 10) strength++;
            if (/[A-Z]/.test(pwd)) strength++;
            if (/[0-9]/.test(pwd)) strength++;
            if (/[^A-Za-z0-9]/.test(pwd)) strength++;
            
            const bars = [bar1, bar2, bar3, bar4];
            bars.forEach(bar => {
                bar.className = 'strength-bar';
                bar.style.background = '#1c4e3a';
            });
            
            let strengthLevel = '';
            let strengthMsg = '';
            
            if (pwd.length === 0) {
                strengthMsg = 'Enter a password';
                strengthLevel = '';
            } else if (strength <= 1) {
                for (let i = 0; i < 1; i++) bars[i].classList.add('weak');
                strengthMsg = 'Weak password';
                strengthLevel = 'weak';
            } else if (strength <= 3) {
                for (let i = 0; i < 2; i++) bars[i].classList.add('medium');
                strengthMsg = 'Medium password';
                strengthLevel = 'medium';
            } else if (strength <= 4) {
                for (let i = 0; i < 3; i++) bars[i].classList.add('strong');
                strengthMsg = 'Strong password';
                strengthLevel = 'strong';
            } else {
                for (let i = 0; i < 4; i++) bars[i].classList.add('strong');
                strengthMsg = 'Very strong password';
                strengthLevel = 'strong';
            }
            
            strengthText.textContent = strengthMsg;
            return strengthLevel;
        }
        
        // Real-time password strength check
        password.addEventListener('input', function() {
            checkPasswordStrength(this.value);
            
            if (this.value.length >= 6) {
                passwordError.classList.remove('show');
            }
            
            // Check confirm password match
            if (confirmPassword.value && confirmPassword.value !== this.value) {
                confirmError.classList.add('show');
            } else {
                confirmError.classList.remove('show');
            }
        });
        
        // Confirm password check
        confirmPassword.addEventListener('input', function() {
            if (this.value !== password.value) {
                confirmError.classList.add('show');
            } else {
                confirmError.classList.remove('show');
            }
        });
        
        // Email validation
        email.addEventListener('input', function() {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailRegex.test(this.value)) {
                emailError.classList.remove('show');
            }
        });
        
        // Full name validation
        fullName.addEventListener('input', function() {
            if (this.value.trim().length >= 2) {
                nameError.classList.remove('show');
            }
        });
        
        // Show alert
        function showAlert(message, type) {
            alertMessage.className = `alert alert-${type}`;
            alertMessage.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i> ${message}`;
            alertMessage.classList.remove('hidden');
            
            setTimeout(() => {
                alertMessage.classList.add('hidden');
            }, 5000);
        }
        
        // Validate form
        function validateForm() {
            let isValid = true;
            
            // Validate full name
            if (!fullName.value.trim()) {
                nameError.classList.add('show');
                isValid = false;
            } else {
                nameError.classList.remove('show');
            }
            
            // Validate email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!email.value.trim() || !emailRegex.test(email.value)) {
                emailError.classList.add('show');
                isValid = false;
            } else {
                emailError.classList.remove('show');
            }
            
            // Validate password
            if (!password.value || password.value.length < 6) {
                passwordError.classList.add('show');
                isValid = false;
            } else {
                passwordError.classList.remove('show');
            }
            
            // Validate confirm password
            if (password.value !== confirmPassword.value) {
                confirmError.classList.add('show');
                isValid = false;
            } else {
                confirmError.classList.remove('show');
            }
            
            // Validate terms
            if (!termsCheckbox.checked) {
                showAlert('Please accept the Terms of Service and Privacy Policy', 'error');
                isValid = false;
            }
            
            return isValid;
        }
        
        // Register function (API integration)
        async function registerUser(userData) {
            try {
                // For demo purposes, we'll simulate API call
                // In production, replace with actual API endpoint
                const apiUrl = 'http://localhost/market-expand-api/api/auth/register.php';
                
                // Simulate API call (remove this in production with actual fetch)
                return new Promise((resolve) => {
                    setTimeout(() => {
                        // Demo: Store user data in localStorage
                        const users = JSON.parse(localStorage.getItem('users') || '[]');
                        
                        // Check if email exists
                        if (users.some(u => u.email === userData.email)) {
                            resolve({ success: false, message: 'Email already registered' });
                        } else {
                            const newUser = {
                                id: users.length + 1,
                                ...userData,
                                createdAt: new Date().toISOString()
                            };
                            users.push(newUser);
                            localStorage.setItem('users', JSON.stringify(users));
                            resolve({ success: true, message: 'Registration successful!', user: newUser });
                        }
                    }, 1000);
                });
                
                /* ACTUAL API CALL (uncomment when backend is ready)
                const response = await fetch(apiUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(userData)
                });
                
                const result = await response.json();
                return result;
                */
                
            } catch (error) {
                console.error('Registration error:', error);
                return { success: false, message: 'Network error. Please try again.' };
            }
        }
        
        // Form submission
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            if (!validateForm()) {
                return;
            }
            
            // Disable button and show loading
            registerBtn.disabled = true;
            registerBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Creating Account...';
            
            const userData = {
                full_name: fullName.value.trim(),
                email: email.value.trim(),
                password: password.value,
                company: company.value.trim() || ''
            };
            
            const result = await registerUser(userData);
            
            if (result.success) {
                showAlert('Account created successfully! Redirecting to login...', 'success');
                
                // Store registration info
                localStorage.setItem('registeredEmail', userData.email);
                
                // Redirect to login after 2 seconds
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 2000);
            } else {
                showAlert(result.message || 'Registration failed. Please try again.', 'error');
                registerBtn.disabled = false;
                registerBtn.innerHTML = '<i class="fas fa-user-plus"></i> Create Account';
            }
        });
        
        // Social signup handlers
        function socialSignup(provider) {
            showAlert(`Connecting with ${provider}... This feature will be available soon.`, 'error');
        }
        
        // Auto-fill demo data for testing
        function fillDemoData() {
            fullName.value = 'John Doe';
            email.value = 'john.doe@example.com';
            company.value = 'Demo Company';
            password.value = 'Demo@123';
            confirmPassword.value = 'Demo@123';
            termsCheckbox.checked = true;
            checkPasswordStrength(password.value);
        }
        
        // Uncomment to enable demo data fill
        // fillDemoData();
    </script>
</body>
</html>