<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Admin.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit();
}

$admin = new Admin($pdo);

// Handle job actions
if ($_POST) {
    if (isset($_POST['update_status'])) {
        $admin->updateJobStatus($_POST['job_id'], $_POST['status']);
        header('Location: jobs.php?success=status_updated');
        exit();
    } elseif (isset($_POST['delete_job'])) {
        $admin->deleteJob($_POST['job_id']);
        header('Location: jobs.php?success=job_deleted');
        exit();
    }
}

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

$jobs = $admin->getAllJobs($limit, $offset);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Management - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <nav class="admin-nav">
        <div class="container">
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="jobs.php" class="active">Jobs</a></li>
                <li><a href="projects.php">Projects</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="settings.php">Settings</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="container">
        <div class="page-header">
            <h1>Job Management</h1>
            <p>Manage all job postings on the platform</p>
        </div>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php
                switch ($_GET['success']) {
                    case 'status_updated':
                        echo 'Job status updated successfully.';
                        break;
                    case 'job_deleted':
                        echo 'Job deleted successfully.';
                        break;
                }
                ?>
            </div>
        <?php endif; ?>
        
        <div class="jobs-table">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Client</th>
                        <th>Budget</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Proposals</th>
                        <th>Posted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jobs as $job): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($job['title']); ?></strong>
                                <div class="job-description">
                                    <?php echo htmlspecialchars(substr($job['description'], 0, 100)) . '...'; ?>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($job['first_name'] . ' ' . $job['last_name']); ?></td>
                            <td>$<?php echo number_format($job['budget'], 2); ?></td>
                            <td><?php echo htmlspecialchars($job['category']); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $job['status']; ?>">
                                    <?php echo ucfirst($job['status']); ?>
                                </span>
                            </td>
                            <td><?php echo $job['proposal_count']; ?> proposals</td>
                            <td><?php echo date('M j, Y', strtotime($job['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                                        <select name="status" onchange="this.form.submit()">
                                            <option value="open" <?php echo $job['status'] === 'open' ? 'selected' : ''; ?>>Open</option>
                                            <option value="closed" <?php echo $job['status'] === 'closed' ? 'selected' : ''; ?>>Closed</option>
                                            <option value="suspended" <?php echo $job['status'] === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                    
                                    <a href="../jobs/view.php?id=<?php echo $job['id']; ?>" class="btn btn-secondary btn-sm" target="_blank">View</a>
                                    
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this job?')">
                                        <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                                        <button type="submit" name="delete_job" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="jobs.php?page=<?php echo $page - 1; ?>" class="btn btn-secondary">Previous</a>
            <?php endif; ?>
            <?php if (count($jobs) === $limit): ?>
                <a href="jobs.php?page=<?php echo $page + 1; ?>" class="btn btn-secondary">Next</a>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include '../includes/footer.php'; ?>
</body>
</html>
