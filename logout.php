<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Integrations | MarketExpand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #000000; color: #eef2ff; font-size: 20px; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0a0f1a; }
        ::-webkit-scrollbar-thumb { background: #2c7a4d; border-radius: 10px; }
        .container { max-width: 1280px; margin: 0 auto; padding: 0 32px; }
        
        .navbar { background: rgba(3,6,11,0.95); border-bottom: 1px solid #1e3a2f; padding: 18px 0; position: sticky; top: 0; z-index: 100; backdrop-filter: blur(10px); }
        .nav-flex { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .logo-area { display: flex; align-items: center; gap: 12px; }
        .logo-icon { background: #1f8a5c; width: 42px; height: 42px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .logo-text { font-size: 26px; font-weight: 700; background: linear-gradient(130deg, #b2f0c5, #3bc98a); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .nav-links { display: flex; gap: 32px; align-items: center; flex-wrap: wrap; }
        .nav-links a { color: #cfecdd; text-decoration: none; font-weight: 500; transition: 0.2s; }
        .nav-links a:hover, .nav-links a.active { color: #44e69c; }
        .nav-signin { background: #0f6e3f; padding: 8px 18px; border-radius: 40px; }
        
        .page-header { margin: 40px 0 32px; }
        .page-header h1 { font-size: 48px; font-weight: 700; background: linear-gradient(125deg, #FFFFFF 30%, #6be2ac 80%); -webkit-background-clip: text; background-clip: text; color: transparent; margin-bottom: 8px; }
        .page-header p { color: #97b7a8; font-size: 20px; }
        
        .category-section { margin-bottom: 48px; }
        .category-title { font-size: 28px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; }
        .category-title i { color: #3bc98a; }
        
        .integrations-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px; margin-bottom: 40px; }
        .integration-card { background: #0a1812; border-radius: 28px; padding: 24px; border: 1px solid #1c4e3a; transition: all 0.2s; display: flex; align-items: center; gap: 20px; }
        .integration-card:hover { border-color: #3bc98a; transform: translateY(-3px); }
        .integration-logo { width: 60px; height: 60px; background: #0d2b1f; border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 28px; color: #3bc98a; }
        .integration-info { flex: 1; }
        .integration-info h3 { font-size: 20px; margin-bottom: 4px; }
        .integration-info p { font-size: 15px; color: #97b7a8; }
        .integration-status { font-size: 13px; color: #3bc98a; margin-top: 6px; }
        .integration-action { background: none; border: 1px solid #2c9b6e; border-radius: 40px; padding: 8px 20px; color: #c0f0dc; cursor: pointer; font-size: 14px; transition: 0.2s; }
        .integration-action.connected { background: #1a5a3e; border-color: #3bc98a; color: white; }
        
        .api-section { background: linear-gradient(135deg, #05150e, #000000); border-radius: 48px; padding: 40px; margin: 48px 0; border: 1px solid #2e865f; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 30px; }
        .api-content { flex: 1; }
        .api-content h3 { font-size: 32px; margin-bottom: 16px; }
        .api-content p { color: #b9d6ca; margin-bottom: 24px; }
        .api-code { background: #0a1812; padding: 16px 24px; border-radius: 20px; font-family: monospace; font-size: 14px; color: #3bc98a; border: 1px solid #2b7754; margin-top: 16px; }
        .btn-primary { background: linear-gradient(105deg, #0f6e3f 0%, #1e8b57 100%); border: none; padding: 12px 28px; border-radius: 48px; font-weight: 600; font-size: 18px; color: white; cursor: pointer; display: inline-flex; align-items: center; gap: 10px; }
        .btn-outline { background: transparent; border: 1.5px solid #2c9b6e; padding: 10px 24px; border-radius: 48px; font-weight: 500; font-size: 18px; color: #c0f0dc; cursor: pointer; }
        
        footer { background: #020805; padding: 40px 0 32px; border-top: 1px solid #194b36; margin-top: 20px; }
        .footer-copyright { text-align: center; font-size: 16px; color: #588d74; }
        
        @media (max-width: 800px) { .container { padding: 0 20px; } .page-header h1 { font-size: 36px; } .integrations-grid { grid-template-columns: 1fr; } .api-section { flex-direction: column; text-align: center; } .nav-links { gap: 16px; margin-top: 12px; } .nav-flex { flex-direction: column; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container nav-flex">
            <div class="logo-area"><div class="logo-icon"><i class="fas fa-chart-line"></i></div><span class="logo-text">MarketExpand</span></div>
            <div class="nav-links"><a href="dashboard.php">Dashboard</a><a href="partnerships.php">Partnerships</a><a href="analytics.php">Analytics</a><a href="integrations.php" class="active">Integrations</a><a href="messages.php">Messages</a><a href="settings.php">Settings</a><a href="login.html" class="nav-signin">Logout</a></div>
        </div>
    </nav>
    <div class="container">
        <div class="page-header"><h1>Seamless Integrations</h1><p>Connect your favorite tools and streamline your workflow</p></div>
        
        <div class="category-section"><h2 class="category-title"><i class="fas fa-users"></i> CRM & Sales</h2>
            <div class="integrations-grid">
                <div class="integration-card"><div class="integration-logo"><i class="fab fa-salesforce"></i></div><div class="integration-info"><h3>Salesforce</h3><p>Sync contacts, leads, and opportunities</p><div class="integration-status"><i class="fas fa-check-circle"></i> Available</div></div><button class="integration-action" onclick="connectIntegration(this, 'Salesforce')">Connect</button></div>
                <div class="integration-card"><div class="integration-logo"><i class="fab fa-hubspot"></i></div><div class="integration-info"><h3>HubSpot</h3><p>Two-way CRM synchronization</p><div class="integration-status"><i class="fas fa-check-circle"></i> Available</div></div><button class="integration-action" onclick="connectIntegration(this, 'HubSpot')">Connect</button></div>
                <div class="integration-card"><div class="integration-logo"><i class="fab fa-microsoft"></i></div><div class="integration-info"><h3>Dynamics 365</h3><p>Enterprise CRM integration</p><div class="integration-status"><i class="fas fa-check-circle"></i> Available</div></div><button class="integration-action" onclick="connectIntegration(this, 'Dynamics 365')">Connect</button></div>
            </div>
        </div>
        
        <div class="category-section"><h2 class="category-title"><i class="fas fa-chart-line"></i> Marketing & Analytics</h2>
            <div class="integrations-grid">
                <div class="integration-card"><div class="integration-logo"><i class="fab fa-google"></i></div><div class="integration-info"><h3>Google Analytics</h3><p>Import traffic and conversion data</p><div class="integration-status"><i class="fas fa-check-circle"></i> Available</div></div><button class="integration-action" onclick="connectIntegration(this, 'Google Analytics')">Connect</button></div>
                <div class="integration-card"><div class="integration-logo"><i class="fas fa-chart-simple"></i></div><div class="integration-info"><h3>Tableau</h3><p>Advanced analytics visualization</p><div class="integration-status"><i class="fas fa-check-circle"></i> Available</div></div><button class="integration-action" onclick="connectIntegration(this, 'Tableau')">Connect</button></div>
                <div class="integration-card"><div class="integration-logo"><i class="fas fa-database"></i></div><div class="integration-info"><h3>Snowflake</h3><p>Data warehouse integration</p><div class="integration-status"><i class="fas fa-check-circle"></i> Available</div></div><button class="integration-action" onclick="connectIntegration(this, 'Snowflake')">Connect</button></div>
            </div>
        </div>
        
        <div class="category-section"><h2 class="category-title"><i class="fas fa-comments"></i> Communication & Collaboration</h2>
            <div class="integrations-grid">
                <div class="integration-card"><div class="integration-logo"><i class="fab fa-slack"></i></div><div class="integration-info"><h3>Slack</h3><p>Receive notifications and alerts</p><div class="integration-status"><i class="fas fa-check-circle"></i> Connected</div></div><button class="integration-action connected" onclick="connectIntegration(this, 'Slack')">Connected</button></div>
                <div class="integration-card"><div class="integration-logo"><i class="fab fa-teams"></i></div><div class="integration-info"><h3>Microsoft Teams</h3><p>Collaborate with your team</p><div class="integration-status"><i class="fas fa-check-circle"></i> Available</div></div><button class="integration-action" onclick="connectIntegration(this, 'Teams')">Connect</button></div>
                <div class="integration-card"><div class="integration-logo"><i class="fas fa-envelope"></i></div><div class="integration-info"><h3>Outlook</h3><p>Email integration and calendar sync</p><div class="integration-status"><i class="fas fa-check-circle"></i> Available</div></div><button class="integration-action" onclick="connectIntegration(this, 'Outlook')">Connect</button></div>
            </div>
        </div>
        
        <div class="api-section">
            <div class="api-content"><h3><i class="fas fa-code"></i> Developer API</h3><p>Build custom integrations with our comprehensive REST API. Access all platform data, automate workflows, and create custom solutions.</p><div class="api-code"><code>curl -X GET https://api.marketexpand.com/v1/partners \<br>  -H "Authorization: Bearer YOUR_API_KEY"</code></div></div>
            <div><button class="btn-primary" onclick="alert('API documentation would open here')"><i class="fas fa-book"></i> View Docs</button><button class="btn-outline" style="margin-left: 16px;" onclick="alert('API key generation form would open')"><i class="fas fa-key"></i> Generate API Key</button></div>
        </div>
    </div>
    <footer><div class="container"><div class="footer-copyright"><i class="far fa-copyright"></i> 2026 MarketExpand — Blue, green & black intelligence.</div></div></footer>
    <script>
        function connectIntegration(btn, name) {
            if(btn.classList.contains('connected')) {
                btn.textContent = 'Connect';
                btn.classList.remove('connected');
                alert(`Disconnected from ${name}`);
            } else {
                btn.textContent = 'Connected';
                btn.classList.add('connected');
                alert(`Connected to ${name} successfully!`);
            }
        }
    </script>
</body>
</html>