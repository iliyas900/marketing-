<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partnerships | MarketExpand</title>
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
        
        .page-header { display: flex; justify-content: space-between; align-items: center; margin: 40px 0 32px; flex-wrap: wrap; gap: 20px; }
        .page-header h1 { font-size: 48px; font-weight: 700; background: linear-gradient(125deg, #FFFFFF 30%, #6be2ac 80%); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .page-header p { color: #97b7a8; font-size: 20px; margin-top: 8px; }
        .btn-primary { background: linear-gradient(105deg, #0f6e3f 0%, #1e8b57 100%); border: none; padding: 12px 28px; border-radius: 48px; font-weight: 600; font-size: 20px; color: white; cursor: pointer; display: inline-flex; align-items: center; gap: 10px; }
        .btn-primary:hover { transform: translateY(-2px); }
        .btn-outline { background: transparent; border: 1.5px solid #2c9b6e; padding: 8px 20px; border-radius: 48px; font-weight: 500; font-size: 18px; color: #c0f0dc; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; }
        .btn-outline:hover { background: rgba(44,155,110,0.15); }
        
        .stats-bar { display: flex; gap: 24px; margin-bottom: 40px; flex-wrap: wrap; }
        .stat-badge { background: #0a1812; border-radius: 60px; padding: 12px 28px; border: 1px solid #1c4e3a; display: flex; align-items: center; gap: 12px; }
        .stat-badge i { font-size: 28px; color: #3bc98a; }
        .stat-badge span { font-size: 28px; font-weight: 700; }
        .stat-badge small { font-size: 16px; color: #97b7a8; }
        
        .tabs { display: flex; gap: 8px; margin-bottom: 32px; border-bottom: 1px solid #1c4e3a; padding-bottom: 16px; }
        .tab { padding: 10px 24px; background: none; border: none; color: #97b7a8; font-size: 18px; font-weight: 500; cursor: pointer; border-radius: 40px; }
        .tab.active { background: #0d2b1f; color: #3bc98a; }
        
        .partners-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(380px, 1fr)); gap: 28px; margin-bottom: 60px; }
        .partner-card { background: #0a1812; border-radius: 32px; padding: 28px; border: 1px solid #1c4e3a; transition: all 0.2s; }
        .partner-card:hover { border-color: #3bc98a; transform: translateY(-4px); }
        .partner-header { display: flex; align-items: center; gap: 20px; margin-bottom: 20px; }
        .partner-icon { width: 70px; height: 70px; background: #0d2b1f; border-radius: 24px; display: flex; align-items: center; justify-content: center; font-size: 32px; color: #3bc98a; }
        .partner-name { font-size: 24px; font-weight: 700; }
        .partner-region { font-size: 14px; color: #3bc98a; margin-top: 4px; }
        .partner-description { color: #b9d6ca; font-size: 17px; margin-bottom: 20px; line-height: 1.5; }
        .partner-meta { display: flex; gap: 20px; margin-bottom: 20px; font-size: 15px; color: #97b7a8; }
        .partner-meta i { margin-right: 6px; color: #3bc98a; }
        .partner-actions { display: flex; gap: 12px; padding-top: 16px; border-top: 1px solid #1c4e3a; }
        
        footer { background: #020805; padding: 40px 0 32px; border-top: 1px solid #194b36; margin-top: 20px; }
        .footer-copyright { text-align: center; font-size: 16px; color: #588d74; }
        
        @media (max-width: 800px) { .container { padding: 0 20px; } .page-header h1 { font-size: 36px; } .partners-grid { grid-template-columns: 1fr; } .nav-links { gap: 16px; margin-top: 12px; } .nav-flex { flex-direction: column; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container nav-flex">
            <div class="logo-area"><div class="logo-icon"><i class="fas fa-chart-line"></i></div><span class="logo-text">MarketExpand</span></div>
            <div class="nav-links"><a href="dashboard.php">Dashboard</a><a href="partnerships.php" class="active">Partnerships</a><a href="analytics.php">Analytics</a><a href="integrations.php">Integrations</a><a href="messages.php">Messages</a><a href="settings.php">Settings</a><a href="login.php" class="nav-signin">Logout</a></div>
        </div>
    </nav>
    <div class="container">
        <div class="page-header"><div><h1>Strategic Partnerships</h1><p>Manage, discover, and collaborate with global partners</p></div><button class="btn-primary" onclick="alert('Partner onboarding form would open here')"><i class="fas fa-plus"></i> Add Partner</button></div>
        <div class="stats-bar"><div class="stat-badge"><i class="fas fa-handshake"></i><span>156</span><small>Active Partners</small></div><div class="stat-badge"><i class="fas fa-chart-line"></i><span>+28%</span><small>Growth</small></div><div class="stat-badge"><i class="fas fa-globe"></i><span>48</span><small>Markets</small></div><div class="stat-badge"><i class="fas fa-dollar-sign"></i><span>$2.4M</span><small>Partner Revenue</small></div></div>
        <div class="tabs"><button class="tab active">All Partners</button><button class="tab">Strategic</button><button class="tab">Technology</button><button class="tab">Distribution</button><button class="tab">Pending</button></div>
        <div class="partners-grid">
            <div class="partner-card"><div class="partner-header"><div class="partner-icon"><i class="fas fa-globe"></i></div><div><div class="partner-name">GlobalAlliance</div><div class="partner-region"><i class="fas fa-map-marker-alt"></i> EMEA Region</div></div></div><div class="partner-description">Strategic distribution partner covering Europe, Middle East and Africa with 200+ local resellers.</div><div class="partner-meta"><span><i class="fas fa-chart-line"></i> Active Deals: 24</span><span><i class="fas fa-calendar"></i> Since 2023</span></div><div class="partner-actions"><button class="btn-outline" onclick="alert('Viewing GlobalAlliance details')"><i class="fas fa-eye"></i> Details</button><button class="btn-outline" onclick="alert('Messaging GlobalAlliance')"><i class="fas fa-comment"></i> Message</button></div></div>
            <div class="partner-card"><div class="partner-header"><div class="partner-icon"><i class="fas fa-chart-pie"></i></div><div><div class="partner-name">MarketFlow</div><div class="partner-region"><i class="fas fa-map-marker-alt"></i> North America</div></div></div><div class="partner-description">Data analytics and market intelligence provider offering AI-driven insights for better decision making.</div><div class="partner-meta"><span><i class="fas fa-chart-line"></i> Active Deals: 18</span><span><i class="fas fa-calendar"></i> Since 2024</span></div><div class="partner-actions"><button class="btn-outline" onclick="alert('Viewing MarketFlow details')"><i class="fas fa-eye"></i> Details</button><button class="btn-outline" onclick="alert('Messaging MarketFlow')"><i class="fas fa-comment"></i> Message</button></div></div>
            <div class="partner-card"><div class="partner-header"><div class="partner-icon"><i class="fas fa-code-branch"></i></div><div><div class="partner-name">ScalePartner</div><div class="partner-region"><i class="fas fa-map-marker-alt"></i> Asia Pacific</div></div></div><div class="partner-description">B2B sales acceleration and channel management experts helping enterprises scale across APAC markets.</div><div class="partner-meta"><span><i class="fas fa-chart-line"></i> Active Deals: 32</span><span><i class="fas fa-calendar"></i> Since 2022</span></div><div class="partner-actions"><button class="btn-outline" onclick="alert('Viewing ScalePartner details')"><i class="fas fa-eye"></i> Details</button><button class="btn-outline" onclick="alert('Messaging ScalePartner')"><i class="fas fa-comment"></i> Message</button></div></div>
            <div class="partner-card"><div class="partner-header"><div class="partner-icon"><i class="fas fa-robot"></i></div><div><div class="partner-name">AInexus</div><div class="partner-region"><i class="fas fa-map-marker-alt"></i> Global</div></div></div><div class="partner-description">AI technology partner providing machine learning solutions for predictive analytics and market opportunity identification.</div><div class="partner-meta"><span><i class="fas fa-chart-line"></i> Active Deals: 12</span><span><i class="fas fa-calendar"></i> Since 2024</span></div><div class="partner-actions"><button class="btn-outline" onclick="alert('Viewing AInexus details')"><i class="fas fa-eye"></i> Details</button><button class="btn-outline" onclick="alert('Messaging AInexus')"><i class="fas fa-comment"></i> Message</button></div></div>
            <div class="partner-card"><div class="partner-header"><div class="partner-icon"><i class="fas fa-chart-line"></i></div><div><div class="partner-name">InsightEdge</div><div class="partner-region"><i class="fas fa-map-marker-alt"></i> Latin America</div></div></div><div class="partner-description">Market research and competitive intelligence firm specializing in emerging markets and consumer behavior analysis.</div><div class="partner-meta"><span><i class="fas fa-chart-line"></i> Active Deals: 9</span><span><i class="fas fa-calendar"></i> Since 2024</span></div><div class="partner-actions"><button class="btn-outline" onclick="alert('Viewing InsightEdge details')"><i class="fas fa-eye"></i> Details</button><button class="btn-outline" onclick="alert('Messaging InsightEdge')"><i class="fas fa-comment"></i> Message</button></div></div>
            <div class="partner-card"><div class="partner-header"><div class="partner-icon"><i class="fas fa-cloud"></i></div><div><div class="partner-name">CloudScale</div><div class="partner-region"><i class="fas fa-map-marker-alt"></i> Europe</div></div></div><div class="partner-description">Cloud infrastructure and deployment partner helping businesses scale globally with reliable hosting and CDN solutions.</div><div class="partner-meta"><span><i class="fas fa-chart-line"></i> Active Deals: 21</span><span><i class="fas fa-calendar"></i> Since 2023</span></div><div class="partner-actions"><button class="btn-outline" onclick="alert('Viewing CloudScale details')"><i class="fas fa-eye"></i> Details</button><button class="btn-outline" onclick="alert('Messaging CloudScale')"><i class="fas fa-comment"></i> Message</button></div></div>
        </div>
    </div>
    <footer><div class="container"><div class="footer-copyright"><i class="far fa-copyright"></i> 2026 MarketExpand — Blue, green & black intelligence.</div></div></footer>
    <script>
        document.querySelectorAll('.tab').forEach(tab => { tab.addEventListener('click', function() { document.querySelectorAll('.tab').forEach(t => t.classList.remove('active')); this.classList.add('active'); alert(`Showing ${this.textContent} partners`); }); });
    </script>
</body>
</html>