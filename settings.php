<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | MarketExpand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
        }

        /* Navbar */
        .navbar {
            background: rgba(3, 6, 11, 0.95);
            border-bottom: 1px solid #1e3a2f;
            padding: 18px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(10px);
        }
        .nav-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .logo-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .logo-icon {
            background: #1f8a5c;
            width: 42px;
            height: 42px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .logo-text {
            font-size: 26px;
            font-weight: 700;
            background: linear-gradient(130deg, #b2f0c5, #3bc98a);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .nav-links {
            display: flex;
            gap: 32px;
            align-items: center;
            flex-wrap: wrap;
        }
        .nav-links a {
            color: #cfecdd;
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
        }
        .nav-links a:hover, .nav-links a.active {
            color: #44e69c;
        }
        .nav-signin {
            background: #0f6e3f;
            padding: 8px 18px;
            border-radius: 40px;
        }

        /* Page Header */
        .page-header {
            margin: 40px 0 32px;
        }
        .page-header h1 {
            font-size: 48px;
            font-weight: 700;
            background: linear-gradient(125deg, #FFFFFF 30%, #6be2ac 80%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 8px;
        }
        .page-header p {
            color: #97b7a8;
            font-size: 20px;
        }

        /* Settings Layout */
        .settings-layout {
            display: flex;
            gap: 40px;
            margin-bottom: 60px;
            flex-wrap: wrap;
        }

        /* Sidebar */
        .settings-sidebar {
            width: 300px;
            background: #0a1812;
            border-radius: 32px;
            border: 1px solid #1c4e3a;
            overflow: hidden;
            position: sticky;
            top: 100px;
            height: fit-content;
        }
        .settings-menu {
            list-style: none;
        }
        .settings-menu li {
            padding: 18px 24px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 18px;
            font-weight: 500;
            color: #b9d6ca;
            border-bottom: 1px solid #1c4e3a;
        }
        .settings-menu li:hover {
            background: #0c2119;
            color: #3bc98a;
        }
        .settings-menu li.active {
            background: #0d2b1f;
            color: #3bc98a;
            border-left: 4px solid #3bc98a;
        }
        .settings-menu li i {
            width: 24px;
            font-size: 20px;
        }

        /* Content Area */
        .settings-content {
            flex: 1;
            background: #0a1812;
            border-radius: 32px;
            border: 1px solid #1c4e3a;
            padding: 32px;
        }
        .settings-section {
            display: none;
        }
        .settings-section.active-section {
            display: block;
        }
        .section-title {
            font-size: 28px;
            margin-bottom: 28px;
            padding-bottom: 16px;
            border-bottom: 1px solid #1c4e3a;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 28px;
        }
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 500;
            color: #c0f0dc;
        }
        .form-group label i {
            margin-right: 8px;
            color: #3bc98a;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 14px 18px;
            background: #0c2119;
            border: 1px solid #2b7754;
            border-radius: 16px;
            font-size: 18px;
            color: white;
            font-family: 'Inter', sans-serif;
            transition: 0.2s;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: #3bc98a;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        /* Toggle Switch */
        .toggle-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid #1c4e3a;
        }
        .toggle-info h4 {
            font-size: 20px;
            margin-bottom: 4px;
        }
        .toggle-info p {
            font-size: 15px;
            color: #97b7a8;
        }
        .toggle-switch {
            position: relative;
            width: 60px;
            height: 30px;
        }
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #1c4e3a;
            transition: 0.3s;
            border-radius: 30px;
        }
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: 0.3s;
            border-radius: 50%;
        }
        input:checked + .toggle-slider {
            background-color: #3bc98a;
        }
        input:checked + .toggle-slider:before {
            transform: translateX(30px);
        }

        /* Button Styles */
        .btn-primary {
            background: linear-gradient(105deg, #0f6e3f 0%, #1e8b57 100%);
            border: none;
            padding: 12px 28px;
            border-radius: 48px;
            font-weight: 600;
            font-size: 18px;
            color: white;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: 0.2s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
        }
        .btn-outline {
            background: transparent;
            border: 1.5px solid #2c9b6e;
            padding: 10px 24px;
            border-radius: 48px;
            font-weight: 500;
            font-size: 18px;
            color: #c0f0dc;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.2s;
        }
        .btn-outline:hover {
            background: rgba(44, 155, 110, 0.15);
        }
        .btn-danger {
            background: transparent;
            border: 1.5px solid #e74c3c;
            color: #e74c3c;
        }
        .btn-danger:hover {
            background: rgba(231, 76, 60, 0.15);
        }
        .button-group {
            display: flex;
            gap: 16px;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid #1c4e3a;
        }

        /* API Key Display */
        .api-key-box {
            background: #0c2119;
            border-radius: 16px;
            padding: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border: 1px solid #2b7754;
        }
        .api-key-box code {
            font-family: monospace;
            font-size: 16px;
            color: #3bc98a;
        }
        .api-key-actions {
            display: flex;
            gap: 12px;
        }
        .icon-btn {
            background: none;
            border: none;
            color: #97b7a8;
            cursor: pointer;
            font-size: 18px;
            padding: 8px;
            transition: 0.2s;
        }
        .icon-btn:hover {
            color: #3bc98a;
        }

        /* Success Message */
        .success-message {
            background: #1a5a3e;
            border-radius: 12px;
            padding: 12px 20px;
            margin-bottom: 20px;
            display: none;
            align-items: center;
            gap: 10px;
            color: #b2f0c5;
        }
        .success-message.show {
            display: flex;
        }

        /* Footer */
        footer {
            background: #020805;
            padding: 40px 0 32px;
            border-top: 1px solid #194b36;
            margin-top: 20px;
        }
        .footer-copyright {
            text-align: center;
            font-size: 16px;
            color: #588d74;
        }

        @media (max-width: 900px) {
            .settings-layout {
                flex-direction: column;
            }
            .settings-sidebar {
                width: 100%;
                position: static;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
            .container {
                padding: 0 20px;
            }
            .page-header h1 {
                font-size: 36px;
            }
            .nav-links {
                gap: 16px;
                margin-top: 12px;
            }
            .nav-flex {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container nav-flex">
            <div class="logo-area">
                <div class="logo-icon"><i class="fas fa-chart-line"></i></div>
                <span class="logo-text">MarketExpand</span>
            </div>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="partnerships.php">Partnerships</a>
                <a href="analytics.php">Analytics</a>
                <a href="integrations.php">Integrations</a>
                <a href="messages.php">Messages</a>
                <a href="settings.php" class="active">Settings</a>
                <a href="login.php" class="nav-signin">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>Account Settings</h1>
            <p>Manage your profile, preferences, and security</p>
        </div>

        <div class="settings-layout">
            <!-- Sidebar Menu -->
            <div class="settings-sidebar">
                <ul class="settings-menu">
                    <li class="active" data-section="profile"><i class="fas fa-user"></i> Profile</li>
                    <li data-section="security"><i class="fas fa-shield-alt"></i> Security</li>
                    <li data-section="notifications"><i class="fas fa-bell"></i> Notifications</li>
                    <li data-section="api"><i class="fas fa-code"></i> API Keys</li>
                    <li data-section="billing"><i class="fas fa-credit-card"></i> Billing</li>
                    <li data-section="team"><i class="fas fa-users"></i> Team Members</li>
                </ul>
            </div>

            <!-- Content Area -->
            <div class="settings-content">
                <!-- Success Message -->
                <div id="successMessage" class="success-message">
                    <i class="fas fa-check-circle"></i>
                    <span>Settings saved successfully!</span>
                </div>

                <!-- Profile Section -->
                <div id="profile" class="settings-section active-section">
                    <h2 class="section-title"><i class="fas fa-user"></i> Profile Information</h2>
                    <form id="profileForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fas fa-user"></i> Full Name</label>
                                <input type="text" value="Alexander Mitchell" placeholder="Enter your full name">
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-envelope"></i> Email Address</label>
                                <input type="email" value="alexander@marketexpand.com" placeholder="Enter your email">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fas fa-briefcase"></i> Job Title</label>
                                <input type="text" value="Head of Global Partnerships" placeholder="Your job title">
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-building"></i> Company</label>
                                <input type="text" value="MarketExpand Inc." placeholder="Company name">
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-map-marker-alt"></i> Location</label>
                            <input type="text" value="San Francisco, CA" placeholder="Your location">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-info-circle"></i> Bio</label>
                            <textarea placeholder="Tell us about yourself">Strategic partnerships leader with 10+ years in global market expansion and B2B sales.</textarea>
                        </div>
                        <div class="button-group">
                            <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                            <button type="button" class="btn-outline" onclick="resetProfile()"><i class="fas fa-undo"></i> Reset</button>
                        </div>
                    </form>
                </div>

                <!-- Security Section -->
                <div id="security" class="settings-section">
                    <h2 class="section-title"><i class="fas fa-shield-alt"></i> Security Settings</h2>
                    <form id="securityForm">
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Current Password</label>
                            <input type="password" placeholder="Enter current password">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fas fa-key"></i> New Password</label>
                                <input type="password" placeholder="Enter new password">
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-check-circle"></i> Confirm New Password</label>
                                <input type="password" placeholder="Confirm new password">
                            </div>
                        </div>
                        <div class="toggle-item">
                            <div class="toggle-info">
                                <h4>Two-Factor Authentication</h4>
                                <p>Add an extra layer of security to your account</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="twoFactorToggle">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        <div class="toggle-item">
                            <div class="toggle-info">
                                <h4>Login Notifications</h4>
                                <p>Receive alerts when someone logs into your account</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked id="loginNotifyToggle">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        <div class="button-group">
                            <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Update Security</button>
                        </div>
                    </form>
                </div>

                <!-- Notifications Section -->
                <div id="notifications" class="settings-section">
                    <h2 class="section-title"><i class="fas fa-bell"></i> Notification Preferences</h2>
                    <div class="toggle-item">
                        <div class="toggle-info">
                            <h4>Email Notifications</h4>
                            <p>Receive updates via email</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked id="emailNotifyToggle">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="toggle-item">
                        <div class="toggle-info">
                            <h4>Partner Updates</h4>
                            <p>Get notified about partner activities and messages</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked id="partnerNotifyToggle">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="toggle-item">
                        <div class="toggle-info">
                            <h4>Analytics Reports</h4>
                            <p>Receive weekly market analytics reports</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" id="analyticsNotifyToggle">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="toggle-item">
                        <div class="toggle-info">
                            <h4>System Updates</h4>
                            <p>Get notified about new features and maintenance</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked id="systemNotifyToggle">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="button-group">
                        <button class="btn-primary" onclick="saveNotifications()"><i class="fas fa-save"></i> Save Preferences</button>
                    </div>
                </div>

                <!-- API Keys Section -->
                <div id="api" class="settings-section">
                    <h2 class="section-title"><i class="fas fa-code"></i> API Keys</h2>
                    <p style="margin-bottom: 24px; color: #97b7a8;">Manage your API keys for programmatic access to MarketExpand data.</p>
                    <div class="api-key-box">
                        <code>mk_xt_a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6</code>
                        <div class="api-key-actions">
                            <button class="icon-btn" onclick="copyApiKey()" title="Copy"><i class="fas fa-copy"></i></button>
                            <button class="icon-btn" onclick="regenerateApiKey()" title="Regenerate"><i class="fas fa-sync-alt"></i></button>
                        </div>
                    </div>
                    <div class="toggle-item">
                        <div class="toggle-info">
                            <h4>API Access Status</h4>
                            <p>Enable or disable API access for your account</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked id="apiToggle">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="button-group">
                        <button class="btn-primary" onclick="saveApiSettings()"><i class="fas fa-save"></i> Save Settings</button>
                        <button class="btn-outline btn-danger" onclick="revokeAllKeys()"><i class="fas fa-trash"></i> Revoke All Keys</button>
                    </div>
                </div>

                <!-- Billing Section -->
                <div id="billing" class="settings-section">
                    <h2 class="section-title"><i class="fas fa-credit-card"></i> Billing Information</h2>
                    <div class="form-group">
                        <label><i class="fas fa-id-card"></i> Plan Type</label>
                        <select>
                            <option>Enterprise Plan - $499/month</option>
                            <option>Business Plan - $199/month</option>
                            <option>Professional Plan - $99/month</option>
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-credit-card"></i> Card Number</label>
                            <input type="text" value="**** **** **** 4242" placeholder="Card number">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-calendar"></i> Expiry Date</label>
                            <input type="text" value="12/2028" placeholder="MM/YYYY">
                        </div>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-address-card"></i> Billing Address</label>
                        <input type="text" value="123 Market Street, San Francisco, CA 94105">
                    </div>
                    <div class="button-group">
                        <button class="btn-primary" onclick="saveBilling()"><i class="fas fa-save"></i> Update Billing</button>
                        <button class="btn-outline" onclick="viewInvoice()"><i class="fas fa-file-invoice"></i> View Invoices</button>
                    </div>
                </div>

                <!-- Team Members Section -->
                <div id="team" class="settings-section">
                    <h2 class="section-title"><i class="fas fa-users"></i> Team Members</h2>
                    <div style="margin-bottom: 24px;">
                        <button class="btn-primary" onclick="inviteTeamMember()"><i class="fas fa-user-plus"></i> Invite Member</button>
                    </div>
                    <div style="background: #0c2119; border-radius: 20px; overflow: hidden;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 100px; padding: 16px 20px; background: #0d2b1f; border-bottom: 1px solid #1c4e3a; font-weight: 600;">
                            <span>Name</span><span>Email</span><span>Role</span><span></span>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 100px; padding: 16px 20px; border-bottom: 1px solid #1c4e3a; align-items: center;">
                            <span>Sarah Johnson</span><span>sarah@marketexpand.com</span><span>Admin</span><span><button class="icon-btn" onclick="removeMember('Sarah')"><i class="fas fa-trash"></i></button></span>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 100px; padding: 16px 20px; border-bottom: 1px solid #1c4e3a; align-items: center;">
                            <span>Michael Chen</span><span>michael@marketexpand.com</span><span>Manager</span><span><button class="icon-btn" onclick="removeMember('Michael')"><i class="fas fa-trash"></i></button></span>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 100px; padding: 16px 20px; align-items: center;">
                            <span>Jessica Williams</span><span>jessica@marketexpand.com</span><span>Viewer</span><span><button class="icon-btn" onclick="removeMember('Jessica')"><i class="fas fa-trash"></i></button></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="footer-copyright">
                <i class="far fa-copyright"></i> 2026 MarketExpand — Blue, green & black intelligence. All trademarks reserved.
            </div>
        </div>
    </footer>

    <script>
        // Section switching
        const menuItems = document.querySelectorAll('.settings-menu li');
        const sections = document.querySelectorAll('.settings-section');

        menuItems.forEach(item => {
            item.addEventListener('click', function() {
                const sectionId = this.getAttribute('data-section');
                
                menuItems.forEach(li => li.classList.remove('active'));
                this.classList.add('active');
                
                sections.forEach(section => section.classList.remove('active-section'));
                document.getElementById(sectionId).classList.add('active-section');
            });
        });

        // Show success message
        function showSuccess() {
            const msg = document.getElementById('successMessage');
            msg.classList.add('show');
            setTimeout(() => {
                msg.classList.remove('show');
            }, 3000);
        }

        // Profile form submit
        document.getElementById('profileForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            showSuccess();
        });

        // Security form submit
        document.getElementById('securityForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            showSuccess();
        });

        // Profile reset
        function resetProfile() {
            document.querySelectorAll('#profileForm input, #profileForm textarea').forEach(field => {
                if(field.type === 'text' || field.type === 'email') {
                    if(field.placeholder === 'Enter your full name') field.value = 'Alexander Mitchell';
                    if(field.placeholder === 'Enter your email') field.value = 'alexander@marketexpand.com';
                    if(field.placeholder === 'Your job title') field.value = 'Head of Global Partnerships';
                    if(field.placeholder === 'Company name') field.value = 'MarketExpand Inc.';
                    if(field.placeholder === 'Your location') field.value = 'San Francisco, CA';
                }
            });
            const bio = document.querySelector('#profileForm textarea');
            if(bio) bio.value = 'Strategic partnerships leader with 10+ years in global market expansion and B2B sales.';
            showSuccess();
        }

        // Save notifications
        function saveNotifications() {
            showSuccess();
        }

        // Copy API key
        function copyApiKey() {
            const apiKey = document.querySelector('.api-key-box code').innerText;
            navigator.clipboard.writeText(apiKey);
            alert('API key copied to clipboard!');
        }

        // Regenerate API key
        function regenerateApiKey() {
            const newKey = 'mk_xt_' + Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 8);
            document.querySelector('.api-key-box code').innerText = newKey;
            alert('New API key generated successfully!');
        }

        // Save API settings
        function saveApiSettings() {
            showSuccess();
        }

        // Revoke all keys
        function revokeAllKeys() {
            if(confirm('Are you sure you want to revoke all API keys? This action cannot be undone.')) {
                alert('All API keys have been revoked.');
            }
        }

        // Save billing
        function saveBilling() {
            showSuccess();
        }

        // View invoices
        function viewInvoice() {
            alert('Redirecting to invoice page...');
        }

        // Invaite team member
        function inviteTeamMember() {
            const email = prompt('Enter email address to invite:');
            if(email) {
                alert(`Invitation sent to ${email}`);
            }
        }

        // Remove team member
        function removeMember(name) {
            if(confirm(`Are you sure you want to remove ${name} from the team?`)) {
                alert(`${name} has been removed.`);
            }
        }
    </script>
</body>
</html>