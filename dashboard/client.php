<?php
$page_title = 'Client Dashboard';
require_once '../config/config.php';
require_once '../classes/Job.php';
require_once '../classes/User.php';

requireRole('client');

// Get client profile ID
$query = "SELECT id FROM client_profiles WHERE user_id = ?";
$stmt = getDB()->prepare($query);
$stmt->execute([$_SESSION['user_id']]);
$clientProfile = $stmt->fetch();
$clientId = $clientProfile['id'];

$job = new Job();
$stats = $job->getClientStats($clientId);
$recentJobs = $job->getByClient($clientId, 5);

require_once '../includes/header.php';
?>

<div class="container">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-3">
            <div class="card">
                <div class="card-body">
                    <h5>Client Menu</h5>
                    <nav class="nav-menu-vertical">
                        <a href="client.php" class="nav-item active">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                        <a href="../jobs/post.php" class="nav-item">
                            <i class="fas fa-plus"></i>
                            Post New Job
                        </a>
                        <a href="../jobs/manage.php" class="nav-item">
                            <i class="fas fa-briefcase"></i>
                            Manage Jobs
                        </a>
                        <a href="../projects/" class="nav-item">
                            <i class="fas fa-project-diagram"></i>
                            Active Projects
                        </a>
                        <a href="../profile/client.php" class="nav-item">
                            <i class="fas fa-user"></i>
                            Profile Settings
                        </a>
                        <a href="../messages/" class="nav-item">
                            <i class="fas fa-envelope"></i>
                            Messages
                        </a>
                    </nav>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-9">
            <div class="mb-4">
                <h1>Welcome back, <?php echo $_SESSION['user_name']; ?>!</h1>
                <p class="text-secondary">Here's an overview of your freelance projects and activities.</p>
            </div>
            
            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-3">
                    <div class="card text-center" style="border-left: 4px solid var(--primary-color);">
                        <div class="card-body">
                            <i class="fas fa-briefcase fa-2x mb-2" style="color: var(--primary-color);"></i>
                            <h3><?php echo $stats['total_jobs']; ?></h3>
                            <p class="text-secondary">Total Jobs Posted</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-3">
                    <div class="card text-center" style="border-left: 4px solid var(--success-color);">
                        <div class="card-body">
                            <i class="fas fa-eye fa-2x mb-2" style="color: var(--success-color);"></i>
                            <h3><?php echo $stats['active_jobs']; ?></h3>
                            <p class="text-secondary">Active Jobs</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-3">
                    <div class="card text-center" style="border-left: 4px solid var(--warning-color);">
                        <div class="card-body">
                            <i class="fas fa-file-alt fa-2x mb-2" style="color: var(--warning-color);"></i>
                            <h3><?php echo $stats['total_proposals']; ?></h3>
                            <p class="text-secondary">Proposals Received</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-3">
                    <div class="card text-center" style="border-left: 4px solid var(--error-color);">
                        <div class="card-body">
                            <i class="fas fa-project-diagram fa-2x mb-2" style="color: var(--error-color);"></i>
                            <h3><?php echo $stats['active_projects']; ?></h3>
                            <p class="text-secondary">Active Projects</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h4>Quick Actions</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <a href="../jobs/post.php" class="btn btn-primary" style="width: 100%;">
                                <i class="fas fa-plus"></i>
                                Post New Job
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="../freelancers/" class="btn btn-outline" style="width: 100%;">
                                <i class="fas fa-search"></i>
                                Find Freelancers
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="../messages/" class="btn btn-secondary" style="width: 100%;">
                                <i class="fas fa-envelope"></i>
                                View Messages
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Jobs -->
            <div class="card">
                <div class="card-header d-flex justify-between align-center">
                    <h4>Recent Jobs</h4>
                    <a href="../jobs/manage.php" class="btn btn-sm btn-outline">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($recentJobs)): ?>
                        <div class="text-center p-4">
                            <i class="fas fa-briefcase fa-3x mb-3" style="color: var(--text-secondary);"></i>
                            <h5>No jobs posted yet</h5>
                            <p class="text-secondary">Start by posting your first job to find talented freelancers.</p>
                            <a href="../jobs/post.php" class="btn btn-primary">
                                <i class="fas fa-plus"></i>
                                Post Your First Job
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Job Title</th>
                                        <th>Category</th>
                                        <th>Budget</th>
                                        <th>Proposals</th>
                                        <th>Status</th>
                                        <th>Posted</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentJobs as $jobItem): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($jobItem['title']); ?></strong>
                                            </td>
                                            <td>
                                                <span class="badge badge-secondary">
                                                    <?php echo ucwords(str_replace('-', ' ', $jobItem['category'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($jobItem['budget_type'] === 'fixed'): ?>
                                                    <?php echo formatCurrency($jobItem['budget_min']); ?>
                                                    <?php if ($jobItem['budget_max'] > $jobItem['budget_min']): ?>
                                                        - <?php echo formatCurrency($jobItem['budget_max']); ?>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <?php echo formatCurrency($jobItem['budget_min']); ?>/hr
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge badge-primary">
                                                    <?php echo $jobItem['proposal_count']; ?> proposals
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php echo $jobItem['status'] === 'open' ? 'success' : 'secondary'; ?>">
                                                    <?php echo ucfirst($jobItem['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo timeAgo($jobItem['created_at']); ?></td>
                                            <td>
                                                <a href="../jobs/view.php?id=<?php echo $jobItem['id']; ?>" 
                                                   class="btn btn-sm btn-outline">
                                                    View
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.nav-menu-vertical {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem;
    color: var(--text-primary);
    text-decoration: none;
    border-radius: 0.5rem;
    transition: background-color 0.2s ease;
}

.nav-item:hover {
    background-color: var(--background-color);
    color: var(--primary-color);
}

.nav-item.active {
    background-color: var(--primary-color);
    color: white;
}

.nav-item.active:hover {
    color: white;
}

.table {
    width: 100%;
    border-collapse: collapse;
}

.table th,
.table td {
    padding: 0.75rem;
    text-align: left;
    border-bottom: 1px solid var(--border-color);
}

.table th {
    font-weight: 600;
    background-color: var(--background-color);
}

.badge {
    display: inline-block;
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
    font-weight: 500;
    border-radius: 0.25rem;
}

.badge-primary {
    background-color: var(--primary-color);
    color: white;
}

.badge-secondary {
    background-color: var(--secondary-color);
    color: white;
}

.badge-success {
    background-color: var(--success-color);
    color: white;
}
</style>

<?php require_once '../includes/footer.php'; ?>
