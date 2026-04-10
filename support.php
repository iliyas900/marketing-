<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Center | MarketExpand</title>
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
            text-align: center;
            margin: 60px 0 40px;
        }
        .page-header h1 {
            font-size: 52px;
            font-weight: 800;
            background: linear-gradient(125deg, #FFFFFF 30%, #6be2ac 80%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 16px;
        }
        .page-header p {
            color: #97b7a8;
            font-size: 20px;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Search Bar */
        .search-container {
            max-width: 600px;
            margin: 0 auto 60px;
        }
        .search-box {
            display: flex;
            align-items: center;
            background: #0a1812;
            border: 1px solid #2b7d59;
            border-radius: 60px;
            padding: 8px 8px 8px 24px;
            transition: all 0.2s;
        }
        .search-box:focus-within {
            border-color: #3bc98a;
            box-shadow: 0 0 0 3px rgba(59, 201, 138, 0.1);
        }
        .search-box i {
            color: #3bc98a;
            font-size: 20px;
        }
        .search-box input {
            flex: 1;
            background: none;
            border: none;
            padding: 16px 12px;
            font-size: 18px;
            color: white;
            font-family: 'Inter', sans-serif;
            outline: none;
        }
        .search-box input::placeholder {
            color: #4a6b5e;
        }
        .search-box button {
            background: linear-gradient(105deg, #0f6e3f 0%, #1e8b57 100%);
            border: none;
            padding: 12px 28px;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }
        .search-box button:hover {
            transform: scale(1.02);
        }

        /* Quick Help Categories */
        .categories {
            margin-bottom: 60px;
        }
        .section-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 32px;
            text-align: center;
        }
        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }
        .category-card {
            background: #0a1812;
            border-radius: 28px;
            padding: 32px 24px;
            text-align: center;
            border: 1px solid #1c4e3a;
            transition: all 0.2s;
            cursor: pointer;
        }
        .category-card:hover {
            border-color: #3bc98a;
            transform: translateY(-4px);
        }
        .category-icon {
            width: 70px;
            height: 70px;
            background: #0d2b1f;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 32px;
            color: #3bc98a;
        }
        .category-card h3 {
            font-size: 22px;
            margin-bottom: 8px;
        }
        .category-card p {
            color: #97b7a8;
            font-size: 15px;
        }

        /* FAQ Section */
        .faq-section {
            background: linear-gradient(135deg, #05150e, #000000);
            border-radius: 48px;
            padding: 48px;
            margin-bottom: 60px;
            border: 1px solid #2e865f;
        }
        .faq-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 24px;
        }
        .faq-item {
            background: #0a1812;
            border-radius: 20px;
            padding: 24px;
            border: 1px solid #1c4e3a;
        }
        .faq-question {
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            font-weight: 600;
            font-size: 18px;
        }
        .faq-question i {
            color: #3bc98a;
            transition: transform 0.2s;
        }
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            color: #97b7a8;
            font-size: 16px;
            line-height: 1.5;
        }
        .faq-item.active .faq-answer {
            max-height: 200px;
            margin-top: 16px;
        }
        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }

        /* Contact Support */
        .contact-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 32px;
            margin-bottom: 60px;
        }
        .contact-card {
            background: #0a1812;
            border-radius: 32px;
            padding: 32px;
            text-align: center;
            border: 1px solid #1c4e3a;
            transition: all 0.2s;
        }
        .contact-card:hover {
            border-color: #3bc98a;
        }
        .contact-icon {
            width: 80px;
            height: 80px;
            background: #0d2b1f;
            border-radius: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 36px;
            color: #3bc98a;
        }
        .contact-card h3 {
            font-size: 24px;
            margin-bottom: 12px;
        }
        .contact-card p {
            color: #97b7a8;
            font-size: 16px;
            margin-bottom: 20px;
        }
        .contact-btn {
            background: transparent;
            border: 1.5px solid #2c9b6e;
            padding: 10px 24px;
            border-radius: 48px;
            font-weight: 500;
            font-size: 16px;
            color: #c0f0dc;
            cursor: pointer;
            transition: 0.2s;
        }
        .contact-btn:hover {
            background: rgba(44, 155, 110, 0.15);
            border-color: #45d48e;
            color: white;
        }

        /* Ticket Form */
        .ticket-form {
            background: #0a1812;
            border-radius: 32px;
            padding: 40px;
            margin-bottom: 60px;
            border: 1px solid #1c4e3a;
        }
        .ticket-form h3 {
            font-size: 28px;
            margin-bottom: 8px;
        }
        .ticket-form p {
            color: #97b7a8;
            margin-bottom: 28px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 16px;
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
            font-size: 16px;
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
            min-height: 120px;
        }
        .submit-btn {
            background: linear-gradient(105deg, #0f6e3f 0%, #1e8b57 100%);
            border: none;
            padding: 14px 32px;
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
        .submit-btn:hover {
            transform: translateY(-2px);
        }

        /* Status Alert */
        .alert {
            padding: 14px 20px;
            border-radius: 16px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            display: none;
        }
        .alert.show {
            display: flex;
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

        @media (max-width: 800px) {
            .container { padding: 0 20px; }
            .page-header h1 { font-size: 36px; }
            .faq-grid { grid-template-columns: 1fr; }
            .form-row { grid-template-columns: 1fr; }
            .search-box { flex-wrap: wrap; padding: 12px; }
            .search-box button { width: 100%; margin-top: 8px; }
            .nav-links { gap: 16px; margin-top: 12px; }
            .nav-flex { flex-direction: column; }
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
                <a href="home.php">Home</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="partnerships.php">Partnerships</a>
                <a href="analytics.php">Analytics</a>
                <a href="messages.php">Messages</a>
                <a href="settings.php">Settings</a>
                <a href="support.php" class="active">Support</a>
                <a href="login.php" class="nav-signin">Login</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1>How can we help you?</h1>
            <p>Get answers to your questions, access resources, or contact our support team</p>
        </div>

        <!-- Search Bar -->
        <div class="search-container">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Search for help articles, guides, or topics...">
                <button onclick="searchHelp()"><i class="fas fa-arrow-right"></i> Search</button>
            </div>
        </div>

        <!-- Quick Help Categories -->
        <div class="categories">
            <h2 class="section-title">Quick Help Categories</h2>
            <div class="category-grid">
                <div class="category-card" onclick="filterCategory('getting-started')">
                    <div class="category-icon"><i class="fas fa-rocket"></i></div>
                    <h3>Getting Started</h3>
                    <p>New to MarketExpand? Learn the basics</p>
                </div>
                <div class="category-card" onclick="filterCategory('partnerships')">
                    <div class="category-icon"><i class="fas fa-handshake"></i></div>
                    <h3>Partnerships</h3>
                    <p>Manage partners and collaborations</p>
                </div>
                <div class="category-card" onclick="filterCategory('analytics')">
                    <div class="category-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>Analytics & Reports</h3>
                    <p>Understand your market data</p>
                </div>
                <div class="category-card" onclick="filterCategory('integrations')">
                    <div class="category-icon"><i class="fas fa-plug"></i></div>
                    <h3>Integrations</h3>
                    <p>Connect your favorite tools</p>
                </div>
                <div class="category-card" onclick="filterCategory('billing')">
                    <div class="category-icon"><i class="fas fa-credit-card"></i></div>
                    <h3>Billing & Plans</h3>
                    <p>Pricing, invoices, and subscriptions</p>
                </div>
                <div class="category-card" onclick="filterCategory('security')">
                    <div class="category-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>Security & Privacy</h3>
                    <p>Keep your account secure</p>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="faq-section">
            <h2 class="section-title" style="margin-bottom: 32px;">Frequently Asked Questions</h2>
            <div class="faq-grid" id="faqGrid">
                <div class="faq-item" data-category="getting-started">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>How do I create my first partnership?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">To create a partnership, go to the Partnerships page, click "Add Partner", fill in the partner details including name, region, and category. Once saved, you can start collaborating and tracking deals.</div>
                </div>
                <div class="faq-item" data-category="getting-started">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>How do I invite team members?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">Navigate to Settings > Team Members, click "Invite Member", enter their email address and assign a role (Admin, Manager, or Viewer). They will receive an invitation email.</div>
                </div>
                <div class="faq-item" data-category="partnerships">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>How do I track partner performance?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">The Analytics dashboard provides real-time metrics on partner performance including active deals, revenue contribution, and market penetration. You can also generate custom reports.</div>
                </div>
                <div class="faq-item" data-category="analytics">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>What data is available in analytics?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">Our analytics provide market intelligence, partner performance metrics, revenue tracking, regional insights, predictive modeling, and competitor heatmaps.</div>
                </div>
                <div class="faq-item" data-category="integrations">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>Which integrations are supported?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">MarketExpand integrates with Salesforce, HubSpot, Slack, Microsoft Teams, Google Analytics, Tableau, Snowflake, and many more via our REST API.</div>
                </div>
                <div class="faq-item" data-category="billing">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>How do I change my subscription plan?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">Go to Settings > Billing, select your desired plan, and confirm the change. Your subscription will be updated immediately with prorated charges.</div>
                </div>
                <div class="faq-item" data-category="security">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>Is my data secure?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">Yes, we use enterprise-grade encryption, SOC2 compliance, GDPR standards, and regular security audits to protect your data.</div>
                </div>
                <div class="faq-item" data-category="getting-started">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>How do I reset my password?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">Click "Forgot Password" on the login page, enter your email, and you'll receive a password reset link. Follow the instructions to create a new password.</div>
                </div>
            </div>
        </div>

        <!-- Contact Support Options -->
        <h2 class="section-title">Contact Support</h2>
        <div class="contact-section">
            <div class="contact-card">
                <div class="contact-icon"><i class="fas fa-headset"></i></div>
                <h3>Live Chat</h3>
                <p>Chat with our support team<br>Available 24/7</p>
                <button class="contact-btn" onclick="startChat()"><i class="fas fa-comment"></i> Start Chat</button>
            </div>
            <div class="contact-card">
                <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                <h3>Email Support</h3>
                <p>Get response within 24 hours<br>support@marketexpand.com</p>
                <button class="contact-btn" onclick="sendEmail()"><i class="fas fa-paper-plane"></i> Send Email</button>
            </div>
            <div class="contact-card">
                <div class="contact-icon"><i class="fas fa-phone-alt"></i></div>
                <h3>Phone Support</h3>
                <p>Mon-Fri, 9AM - 6PM EST<br>+1 (888) 123-4567</p>
                <button class="contact-btn" onclick="callSupport()"><i class="fas fa-phone"></i> Call Now</button>
            </div>
            <div class="contact-card">
                <div class="contact-icon"><i class="fas fa-book"></i></div>
                <h3>Documentation</h3>
                <p>Browse our detailed guides<br>API references & tutorials</p>
                <button class="contact-btn" onclick="viewDocs()"><i class="fas fa-external-link-alt"></i> View Docs</button>
            </div>
        </div>

        <!-- Submit Ticket Form -->
        <div class="ticket-form">
            <h3><i class="fas fa-ticket-alt"></i> Submit a Support Ticket</h3>
            <p>Can't find what you're looking for? Our team is here to help.</p>
            
            <div id="ticketAlert" class="alert"></div>
            
            <form id="ticketForm">
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Full Name</label>
                        <input type="text" id="ticketName" placeholder="Enter your full name" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Email Address</label>
                        <input type="email" id="ticketEmail" placeholder="your@email.com" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> Category</label>
                        <select id="ticketCategory">
                            <option value="technical">Technical Issue</option>
                            <option value="billing">Billing Question</option>
                            <option value="partnership">Partnership Support</option>
                            <option value="feature">Feature Request</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-exclamation-triangle"></i> Priority</label>
                        <select id="ticketPriority">
                            <option value="low">Low - General question</option>
                            <option value="medium">Medium - Need assistance</option>
                            <option value="high">High - Urgent issue</option>
                            <option value="critical">Critical - System down</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-heading"></i> Subject</label>
                    <input type="text" id="ticketSubject" placeholder="Brief summary of your issue" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-comment-dots"></i> Description</label>
                    <textarea id="ticketMessage" placeholder="Please provide detailed information about your issue..."></textarea>
                </div>
                <button type="submit" class="submit-btn"><i class="fas fa-paper-plane"></i> Submit Ticket</button>
            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="footer-copyright">
                <i class="far fa-copyright"></i> 2026 MarketExpand — Blue, green & black intelligence. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        // Toggle FAQ items
        function toggleFaq(element) {
            const faqItem = element.closest('.faq-item');
            faqItem.classList.toggle('active');
        }

        // Search functionality
        function searchHelp() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const faqItems = document.querySelectorAll('.faq-item');
            let foundCount = 0;
            
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question span').textContent.toLowerCase();
                const answer = item.querySelector('.faq-answer').textContent.toLowerCase();
                
                if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                    item.style.display = 'block';
                    foundCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            if (searchTerm && foundCount === 0) {
                showAlert('No results found. Try different keywords or contact support.', 'error');
            } else if (searchTerm) {
                showAlert(`Found ${foundCount} results for "${searchTerm}"`, 'success');
            }
        }

        // Filter by category
        function filterCategory(category) {
            const faqItems = document.querySelectorAll('.faq-item');
            let foundCount = 0;
            
            faqItems.forEach(item => {
                if (item.getAttribute('data-category') === category) {
                    item.style.display = 'block';
                    foundCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            const categoryNames = {
                'getting-started': 'Getting Started',
                'partnerships': 'Partnerships',
                'analytics': 'Analytics & Reports',
                'integrations': 'Integrations',
                'billing': 'Billing & Plans',
                'security': 'Security & Privacy'
            };
            
            showAlert(`Showing ${foundCount} articles about ${categoryNames[category]}`, 'success');
            
            // Clear search input
            document.getElementById('searchInput').value = '';
            
            // Scroll to FAQ section
            document.querySelector('.faq-section').scrollIntoView({ behavior: 'smooth' });
        }

        // Show alert message
        function showAlert(message, type) {
            const alert = document.getElementById('ticketAlert');
            alert.className = `alert alert-${type} show`;
            alert.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i> ${message}`;
            
            setTimeout(() => {
                alert.classList.remove('show');
            }, 4000);
        }

        // Contact handlers
        function startChat() {
            showAlert('Connecting to live chat support... This feature will be available soon.', 'success');
        }
        
        function sendEmail() {
            window.location.href = 'mailto:support@marketexpand.com';
        }
        
        function callSupport() {
            showAlert('Phone support: +1 (888) 123-4567. Our team is available Mon-Fri, 9AM-6PM EST.', 'success');
        }
        
        function viewDocs() {
            showAlert('Opening documentation portal...', 'success');
        }

        // Ticket form submission
        document.getElementById('ticketForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('ticketName').value;
            const email = document.getElementById('ticketEmail').value;
            const category = document.getElementById('ticketCategory').options[document.getElementById('ticketCategory').selectedIndex].text;
            const subject = document.getElementById('ticketSubject').value;
            const message = document.getElementById('ticketMessage').value;
            
            if (!name || !email || !subject) {
                showAlert('Please fill in all required fields.', 'error');
                return;
            }
            
            // Simulate ticket submission
            showAlert(`Thank you ${name}! Your support ticket has been submitted. We'll respond within 24 hours.`, 'success');
            
            // Reset form
            this.reset();
        });

        // Enter key search
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchHelp();
            }
        });
        
        // Open first FAQ by default
        document.querySelectorAll('.faq-item').forEach((item, index) => {
            if (index < 3) {
                item.classList.add('active');
            }
        });
    </script>
</body>
</html>