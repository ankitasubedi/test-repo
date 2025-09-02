<?php
$page_title = 'Manage Jobs';
require_once '../config/config.php';
require_once '../classes/Job.php';

requireRole('client');

// Get client profile ID
$query = "SELECT id FROM client_profiles WHERE user_id = ?";
$stmt = getDB()->prepare($query);
$stmt->execute([$_SESSION['user_id']]);
$clientProfile = $stmt->fetch();
$clientId = $clientProfile['id'];

$job = new Job();
$jobs = $job->getByClient($clientId, 20);

require_once '../includes/header.php';
?>

<div class="container">
    <div class="d-flex justify-between align-center mb-4">
        <div>
            <h1>Manage Jobs</h1>
            <p class="text-secondary">View and manage all your posted jobs</p>
        </div>
        <a href="post.php" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Post New Job
        </a>
    </div>
    
    <?php if (empty($jobs)): ?>
        <div class="card">
            <div class="card-body text-center p-5">
                <i class="fas fa-briefcase fa-4x mb-3" style="color: var(--text-secondary);"></i>
                <h3>No jobs posted yet</h3>
                <p class="text-secondary mb-4">Start by posting your first job to connect with talented freelancers.</p>
                <a href="post.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus"></i>
                    Post Your First Job
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($jobs as $jobItem): ?>
                <div class="col-6 mb-4">
                    <div class="card job-card">
                        <div class="card-header d-flex justify-between align-center">
                            <h5 class="mb-0"><?php echo htmlspecialchars($jobItem['title']); ?></h5>
                            <span class="badge badge-<?php echo $jobItem['status'] === 'open' ? 'success' : 'secondary'; ?>">
                                <?php echo ucfirst($jobItem['status']); ?>
                            </span>
                        </div>
                        
                        <div class="card-body">
                            <p class="text-secondary mb-3">
                                <?php echo substr(htmlspecialchars($jobItem['description']), 0, 150); ?>...
                            </p>
                            
                            <div class="job-meta">
                                <div class="meta-item">
                                    <i class="fas fa-tag"></i>
                                    <span><?php echo ucwords(str_replace('-', ' ', $jobItem['category'])); ?></span>
                                </div>
                                
                                <div class="meta-item">
                                    <i class="fas fa-dollar-sign"></i>
                                    <span>
                                        <?php if ($jobItem['budget_type'] === 'fixed'): ?>
                                            <?php echo formatCurrency($jobItem['budget_min']); ?>
                                            <?php if ($jobItem['budget_max'] > $jobItem['budget_min']): ?>
                                                - <?php echo formatCurrency($jobItem['budget_max']); ?>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <?php echo formatCurrency($jobItem['budget_min']); ?>/hr
                                        <?php endif; ?>
                                    </span>
                                </div>
                                
                                <div class="meta-item">
                                    <i class="fas fa-file-alt"></i>
                                    <span><?php echo $jobItem['proposal_count']; ?> proposals</span>
                                </div>
                                
                                <div class="meta-item">
                                    <i class="fas fa-clock"></i>
                                    <span><?php echo timeAgo($jobItem['created_at']); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-footer">
                            <div class="d-flex justify-between">
                                <div>
                                    <a href="view.php?id=<?php echo $jobItem['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i>
                                        View Details
                                    </a>
                                    
                                    <?php if ($jobItem['proposal_count'] > 0): ?>
                                        <a href="proposals.php?job_id=<?php echo $jobItem['id']; ?>" class="btn btn-sm btn-success">
                                            <i class="fas fa-file-alt"></i>
                                            View Proposals (<?php echo $jobItem['proposal_count']; ?>)
                                        </a>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if ($jobItem['status'] === 'open'): ?>
                                    <div>
                                        <a href="edit.php?id=<?php echo $jobItem['id']; ?>" class="btn btn-sm btn-outline">
                                            <i class="fas fa-edit"></i>
                                            Edit
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.job-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.job-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.job-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.meta-item i {
    color: var(--primary-color);
    width: 16px;
}
</style>

<?php require_once '../includes/footer.php'; ?>
