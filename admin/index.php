<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Admin.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit();
}

$admin = new Admin($pdo);
$stats = $admin->getDashboardStats();
$recentActivity = $admin->getRecentActivity(10);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FreelanceHub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-nav {
            background: #2c3e50;
            padding: 1rem 0;
            margin-bottom: 2rem;
        }
        .admin-nav ul {
            list-style: none;
            display: flex;
            gap: 2rem;
            margin: 0;
            padding: 0;
        }
        .admin-nav a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: background 0.3s;
        }
        .admin-nav a:hover, .admin-nav a.active {
            background: #34495e;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #3498db;
            margin-bottom: 0.5rem;
        }
        .stat-label {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        .activity-feed {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .activity-item {
            padding: 1rem 0;
            border-bottom: 1px solid #ecf0f1;
        }
        .activity-item:last-child {
            border-bottom: none;
        }
        .activity-type {
            font-weight: bold;
            color: #2c3e50;
        }
        .activity-time {
            color: #7f8c8d;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <nav class="admin-nav">
        <div class="container">
            <ul>
                <li><a href="index.php" class="active">Dashboard</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="jobs.php">Jobs</a></li>
                <li><a href="projects.php">Projects</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="settings.php">Settings</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="container">
        <div class="page-header">
            <h1>Admin Dashboard</h1>
            <p>System overview and management</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($stats['total_users']); ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($stats['active_projects']); ?></div>
                <div class="stat-label">Active Projects</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($stats['total_jobs']); ?></div>
                <div class="stat-label">Total Jobs</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($stats['pending_proposals']); ?></div>
                <div class="stat-label">Pending Proposals</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">$<?php echo number_format($stats['total_revenue'], 0); ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($stats['recent_registrations']); ?></div>
                <div class="stat-label">New Users (30 days)</div>
            </div>
        </div>
        
        <div class="dashboard-content">
            <div class="activity-feed">
                <h3>Recent Activity</h3>
                <?php if (empty($recentActivity)): ?>
                    <p>No recent activity.</p>
                <?php else: ?>
                    <?php foreach ($recentActivity as $activity): ?>
                        <div class="activity-item">
                            <div class="activity-type">
                                <?php
                                switch ($activity['type']) {
                                    case 'user_registered':
                                        echo "New user registered: " . htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name']);
                                        break;
                                    case 'job_posted':
                                        echo "Job posted: " . htmlspecialchars($activity['title']) . " by " . htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name']);
                                        break;
                                    case 'project_started':
                                        echo "Project started: " . htmlspecialchars($activity['title']) . " by " . htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name']);
                                        break;
                                }
                                ?>
                            </div>
                            <div class="activity-time"><?php echo date('M j, Y g:i A', strtotime($activity['created_at'])); ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php include '../includes/footer.php'; ?>
</body>
</html>
