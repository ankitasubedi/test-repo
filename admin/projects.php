<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Admin.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit();
}

$admin = new Admin($pdo);

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

$projects = $admin->getAllProjects($limit, $offset);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Management - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <nav class="admin-nav">
        <div class="container">
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="jobs.php">Jobs</a></li>
                <li><a href="projects.php" class="active">Projects</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="settings.php">Settings</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="container">
        <div class="page-header">
            <h1>Project Management</h1>
            <p>Monitor all active and completed projects</p>
        </div>
        
        <div class="projects-table">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Client</th>
                        <th>Freelancer</th>
                        <th>Budget</th>
                        <th>Status</th>
                        <th>Started</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $project): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($project['title']); ?></strong>
                            </td>
                            <td><?php echo htmlspecialchars($project['client_name'] . ' ' . $project['client_lastname']); ?></td>
                            <td><?php echo htmlspecialchars($project['freelancer_name'] . ' ' . $project['freelancer_lastname']); ?></td>
                            <td>$<?php echo number_format($project['budget'], 2); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $project['status']; ?>">
                                    <?php echo ucfirst($project['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M j, Y', strtotime($project['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="../projects/view.php?id=<?php echo $project['id']; ?>" class="btn btn-secondary btn-sm" target="_blank">View</a>
                                    <a href="../projects/messages.php?project_id=<?php echo $project['id']; ?>" class="btn btn-secondary btn-sm" target="_blank">Messages</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="projects.php?page=<?php echo $page - 1; ?>" class="btn btn-secondary">Previous</a>
            <?php endif; ?>
            <?php if (count($projects) === $limit): ?>
                <a href="projects.php?page=<?php echo $page + 1; ?>" class="btn btn-secondary">Next</a>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include '../includes/footer.php'; ?>
</body>
</html>
