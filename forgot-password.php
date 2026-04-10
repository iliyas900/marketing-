<?php
require_once 'config/database.php';

// Redirect if not logged in
redirectIfNotLoggedIn('login.php');

$database = new Database();
$conn = $database->getConnection();

// Get current user information
$user = getCurrentUser($conn);

// Get dashboard statistics from database
$stmt = $conn->prepare("
    SELECT 
        COUNT(DISTINCT region) as active_markets,
        COUNT(*) as total_partners,
        (SELECT SUM(revenue_contribution) FROM partners WHERE status = 'active') as total_revenue,
        (SELECT COUNT(*) FROM users WHERE id != ?) as total_users
    FROM partners 
    WHERE status = 'active'
");
$stmt->execute([$user['id']]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

// If no data, use default values
if (!$stats['active_markets']) {
    $stats['active_markets'] = 24;
    $stats['total_partners'] = 156;
    $stats['total_revenue'] = 2400000;
    $stats['total_users'] = 1284;
}

// Get market performance by region
$stmt = $conn->prepare("
    SELECT 
        region,
        SUM(revenue_contribution) as revenue,
        ROUND(SUM(revenue_contribution) * 100 / NULLIF((SELECT SUM(revenue_contribution) FROM partners WHERE status = 'active'), 0), 0) as percentage
    FROM partners 
    WHERE status = 'active'
    GROUP BY region
    ORDER BY revenue DESC
");
$stmt->execute();
$performance = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Default performance data if no records
if (empty($performance)) {
    $performance = [
        ['region' => 'North America', 'revenue' => 850000, 'percentage' => 85],
        ['region' => 'Europe', 'revenue' => 620000, 'percentage' => 72],
        ['region' => 'Asia Pacific', 'revenue' => 480000, 'percentage' => 68],
        ['region' => 'Latin America', 'revenue' => 350000, 'percentage' => 54]
    ];
}

// Get recent activities
$stmt = $conn->prepare("
    SELECT 'New partnership' as action, CONCAT('New partnership with ', name) as description, created_at 
    FROM partners 
    WHERE status = 'active' 
    ORDER BY created_at DESC 
    LIMIT 2
");
$stmt->execute();
$activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Default activities if no records
if (empty($activities)) {
    $activities = [
        ['action' => 'New partnership', 'description' => 'New partnership with MarketFlow', 'created_at' => date('Y-m-d')],
        ['action' => 'Revenue target', 'description' => 'Revenue target exceeded in Q4', 'created_at' => date('Y-m-d')],
        ['action' => 'New partners', 'description' => '12 new channel partners joined', 'created_at' => date('Y-m-d')],
        ['action' => 'Report generated', 'description' => 'Expansion report generated', 'created_at' => date('Y-m-d')]
    ];
}

// Calculate revenue growth percentage
$stmt = $conn->prepare("
    SELECT 
        SUM(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN revenue_contribution ELSE 0 END) as current_month,
        SUM(CASE WHEN created_at BETWEEN DATE_SUB(NOW(), INTERVAL 60 DAY) AND DATE_SUB(NOW(), INTERVAL 30 DAY) THEN revenue_contribution ELSE 0 END) as previous_month
    FROM partners 
    WHERE status = 'active'
");
$stmt->execute();
$growth_data = $stmt->fetch(PDO::FETCH_ASSOC);

$growth_percentage = 42;
if ($growth_data && $growth_data['previous_month'] > 0) {
    $growth_percentage = round(($growth_data['current_month'] - $growth_data['previous_month']) / $growth_data['previous_month'] * 100, 0);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MarketExpand</title>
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
        .nav-links a:hover {
            color: #44e69c;
        }
        .nav-signin {
            background: #0f6e3f;
            padding: 8px 18px;
            border-radius: 40px;
        }

        /* Dashboard Header */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 40px 0 32px;
            flex-wrap: wrap;
            gap: 20px;
        }
        .dashboard-header h1 {
            font-size: 36px;
            margin-bottom: 8px;
        }
        .dashboard-header p {
            color: #97b7a8;
        }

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
            font-family: 'Inter', sans-serif;
        }
        .btn-primary:hover {
            background: linear-gradient(105deg, #1a7a48 0%, #2ba46a 100%);
            transform: translateY(-2px);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: #0a1812;
            border-radius: 28px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 20px;
            border: 1px solid #1c4e3a;
        }
        .stat-card:hover {
            border-color: #3bc98a;
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            background: #0d2b1f;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: #3bc98a;
        }
        .stat-value {
            font-size: 32px;
            font-weight: 800;
            color: white;
        }
        .stat-label {
            font-size: 16px;
            color: #97b7a8;
            margin-top: 4px;
            display: block;
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 32px;
            margin-bottom: 60px;
        }
        .dashboard-card {
            background: #0a1812;
            border-radius: 32px;
            padding: 28px;
            border: 1px solid #1c4e3a;
        }
        .dashboard-card h3 {
            font-size: 24px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Performance List */
        .performance-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .performance-item {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .performance-item span:first-child {
            width: 130px;
            font-size: 16px;
        }
        .progress {
            flex: 1;
            height: 8px;
            background: #1c4e3a;
            border-radius: 10px;
            overflow: hidden;
            min-width: 150px;
        }
        .progress div {
            height: 100%;
            border-radius: 10px;
        }
        .performance-item span:last-child {
            font-weight: 600;
            color: #3bc98a;
        }

        /* Activity List */
        .activity-list {
            list-style: none;
        }
        .activity-list li {
            padding: 14px 0;
            border-bottom: 1px solid #1c4e3a;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #b9d6ca;
            font-size: 16px;
        }
        .activity-list li:last-child {
            border-bottom: none;
        }
        .activity-list li i {
            color: #3bc98a;
            width: 24px;
            font-size: 18px;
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
            .container {
                padding: 0 20px;
            }
            .dashboard-header h1 {
                font-size: 28px;
            }
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            .performance-item {
                flex-direction: column;
                align-items: flex-start;
            }
            .progress {
                width: 100%;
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
                <a href="dashboard.php" style="color: #44e69c;">Dashboard</a>
                <a href="partnerships.php">Partnerships</a>
                <a href="analytics.php">Analytics</a>
                <a href="integrations.php">Integrations</a>
                <a href="messages.php">Messages</a>
                <a href="settings.php">Settings</a>
                <a href="support.php">Support</a>
                <a href="logout.php" class="nav-signin">Logout</a>
            </div>
        </div>
    </nav>

    <main class="container">
        <div class="dashboard-header">
            <div>
                <h1>Welcome back, <?php echo htmlspecialchars($user['full_name']); ?></h1>
                <p>Here's what's happening with your market expansion</p>
            </div>
            <form method="POST" action="new-campaign.php">
                <button type="submit" class="btn-primary"><i class="fas fa-plus"></i> New Campaign</button>
            </form>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-globe"></i></div>
                <div class="stat-info">
                    <span class="stat-value"><?php echo $stats['active_markets']; ?></span>
                    <span class="stat-label">Active Markets</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-handshake"></i></div>
                <div class="stat-info">
                    <span class="stat-value"><?php echo number_format($stats['total_partners']); ?></span>
                    <span class="stat-label">Partners</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
                <div class="stat-info">
                    <span class="stat-value">+<?php echo $growth_percentage; ?>%</span>
                    <span class="stat-label">Revenue Growth</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <span class="stat-value"><?php echo number_format($stats['total_users']); ?></span>
                    <span class="stat-label">Active Leads</span>
                </div>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <h3><i class="fas fa-chart-simple"></i> Market Performance</h3>
                <div class="performance-list">
                    <?php foreach ($performance as $region): ?>
                    <div class="performance-item">
                        <span><?php echo htmlspecialchars($region['region']); ?></span>
                        <div class="progress">
                            <div style="width: <?php echo $region['percentage']; ?>%; background: #3bc98a;"></div>
                        </div>
                        <span><?php echo $region['percentage']; ?>%</span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="dashboard-card">
                <h3><i class="fas fa-bell"></i> Recent Activities</h3>
                <ul class="activity-list">
                    <?php foreach ($activities as $activity): ?>
                    <li>
                        <i class="fas fa-handshake"></i>
                        <span><?php echo htmlspecialchars($activity['description']); ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="footer-copyright">
                <i class="far fa-copyright"></i> 2026 MarketExpand — Blue, green & black intelligence.
            </div>
        </div>
    </footer>
</body>
</html> 