<?php
$page_title = 'Freelancer Dashboard';
require_once '../config/config.php';
require_once '../classes/FreelancerProfile.php';
require_once '../classes/Job.php';
require_once '../classes/Proposal.php';

requireRole('freelancer');

// Get freelancer profile
$freelancerProfile = new FreelancerProfile();
$profile = $freelancerProfile->getByUserId($_SESSION['user_id']);
$freelancerId = $profile['id'];

$stats = $freelancerProfile->getStats($freelancerId);

// Get recent jobs and proposals
$job = new Job();
$recentJobs = $job->getAll([], 5);

$proposal = new Proposal();
$recentProposals = $proposal->getByFreelancer($freelancerId);
$recentProposals = array_slice($recentProposals, 0, 5);

require_once '../includes/header.php';
?>

<div class="container">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-3">
            <div class="card">
                <div class="card-body">
                    <div class="profile-summary text-center mb-4">
                        <?php if ($profile['profile_image']): ?>
                            <img src="<?php echo BASE_URL . $profile['profile_image']; ?>" 
                                 alt="Profile" class="profile-avatar">
                        <?php else: ?>
                            <div class="profile-avatar-placeholder">
                                <i class="fas fa-user fa-2x"></i>
                            </div>
                        <?php endif; ?>
                        <h5 class="mt-2"><?php echo htmlspecialchars($profile['first_name'] . ' ' . $profile['last_name']); ?></h5>
                        <p class="text-secondary"><?php echo htmlspecialchars($profile['title'] ?: 'Freelancer'); ?></p>
                        
                        <?php if ($profile['average_rating'] > 0): ?>
                            <div class="rating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?php echo $i <= $profile['average_rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                <?php endfor; ?>
                                <span class="ml-2"><?php echo number_format($profile['average_rating'], 1); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <nav class="nav-menu-vertical">
                        <a href="freelancer.php" class="nav-item active">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                        <a href="../jobs/" class="nav-item">
                            <i class="fas fa-search"></i>
                            Browse Jobs
                        </a>
                        <a href="../proposals/" class="nav-item">
                            <i class="fas fa-file-alt"></i>
                            My Proposals
                        </a>
                        <a href="../projects/" class="nav-item">
                            <i class="fas fa-project-diagram"></i>
                            Active Projects
                        </a>
                        <a href="../profile/freelancer.php" class="nav-item">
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
                <h1>Welcome back, <?php echo htmlspecialchars($profile['first_name']); ?>!</h1>
                <p class="text-secondary">Here's an overview of your freelance activities and opportunities.</p>
            </div>
            
            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-3">
                    <div class="card text-center" style="border-left: 4px solid var(--primary-color);">
                        <div class="card-body">
                            <i class="fas fa-file-alt fa-2x mb-2" style="color: var(--primary-color);"></i>
                            <h3><?php echo $stats['total_proposals']; ?></h3>
                            <p class="text-secondary">Total Proposals</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-3">
                    <div class="card text-center" style="border-left: 4px solid var(--warning-color);">
                        <div class="card-body">
                            <i class="fas fa-clock fa-2x mb-2" style="color: var(--warning-color);"></i>
                            <h3><?php echo $stats['pending_proposals']; ?></h3>
                            <p class="text-secondary">Pending Proposals</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-3">
                    <div class="card text-center" style="border-left: 4px solid var(--success-color);">
                        <div class="card-body">
                            <i class="fas fa-project-diagram fa-2x mb-2" style="color: var(--success-color);"></i>
                            <h3><?php echo $stats['active_projects']; ?></h3>
                            <p class="text-secondary">Active Projects</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-3">
                    <div class="card text-center" style="border-left: 4px solid var(--error-color);">
                        <div class="card-body">
                            <i class="fas fa-dollar-sign fa-2x mb-2" style="color: var(--error-color);"></i>
                            <h3><?php echo formatCurrency($stats['total_earned']); ?></h3>
                            <p class="text-secondary">Total Earned</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Profile Completion Alert -->
            <?php 
            $profileComplete = !empty($profile['first_name']) && !empty($profile['last_name']) && 
                              !empty($profile['title']) && !empty($profile['description']);
            if (!$profileComplete): 
            ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Complete your profile to get more job opportunities!</strong>
                    <a href="../profile/freelancer.php" class="btn btn-sm btn-primary ml-2">Complete Profile</a>
                </div>
            <?php endif; ?>
            
            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h4>Quick Actions</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <a href="../jobs/" class="btn btn-primary" style="width: 100%;">
                                <i class="fas fa-search"></i>
                                Browse Jobs
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="../profile/freelancer.php" class="btn btn-outline" style="width: 100%;">
                                <i class="fas fa-user-edit"></i>
                                Update Profile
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
            
            <div class="row">
                <!-- Recent Job Opportunities -->
                <div class="col-6">
                    <div class="card">
                        <div class="card-header d-flex justify-between align-center">
                            <h4>Recent Job Opportunities</h4>
                            <a href="../jobs/" class="btn btn-sm btn-outline">View All</a>
                        </div>
                        <div class="card-body">
                            <?php if (empty($recentJobs)): ?>
                                <div class="text-center p-3">
                                    <i class="fas fa-briefcase fa-2x mb-2" style="color: var(--text-secondary);"></i>
                                    <p class="text-secondary">No jobs available at the moment.</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($recentJobs as $jobItem): ?>
                                    <div class="job-item">
                                        <h6>
                                            <a href="../jobs/view.php?id=<?php echo $jobItem['id']; ?>">
                                                <?php echo htmlspecialchars($jobItem['title']); ?>
                                            </a>
                                        </h6>
                                        <p class="text-secondary small">
                                            <?php echo substr(htmlspecialchars($jobItem['description']), 0, 100); ?>...
                                        </p>
                                        <div class="d-flex justify-between align-center">
                                            <span class="badge badge-primary">
                                                <?php echo ucwords(str_replace('-', ' ', $jobItem['category'])); ?>
                                            </span>
                                            <span class="text-success font-weight-bold">
                                                <?php if ($jobItem['budget_type'] === 'fixed'): ?>
                                                    <?php echo formatCurrency($jobItem['budget_min']); ?>
                                                <?php else: ?>
                                                    <?php echo formatCurrency($jobItem['budget_min']); ?>/hr
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Proposals -->
                <div class="col-6">
                    <div class="card">
                        <div class="card-header d-flex justify-between align-center">
                            <h4>Recent Proposals</h4>
                            <a href="../proposals/" class="btn btn-sm btn-outline">View All</a>
                        </div>
                        <div class="card-body">
                            <?php if (empty($recentProposals)): ?>
                                <div class="text-center p-3">
                                    <i class="fas fa-file-alt fa-2x mb-2" style="color: var(--text-secondary);"></i>
                                    <p class="text-secondary">No proposals submitted yet.</p>
                                    <a href="../jobs/" class="btn btn-sm btn-primary">Browse Jobs</a>
                                </div>
                            <?php else: ?>
                                <?php foreach ($recentProposals as $proposalItem): ?>
                                    <div class="proposal-item">
                                        <h6><?php echo htmlspecialchars($proposalItem['job_title']); ?></h6>
                                        <div class="d-flex justify-between align-center">
                                            <span class="badge badge-<?php 
                                                echo $proposalItem['status'] === 'pending' ? 'warning' : 
                                                    ($proposalItem['status'] === 'accepted' ? 'success' : 'secondary'); 
                                            ?>">
                                                <?php echo ucfirst($proposalItem['status']); ?>
                                            </span>
                                            <span class="text-success font-weight-bold">
                                                <?php echo formatCurrency($proposalItem['proposed_rate']); ?>
                                            </span>
                                        </div>
                                        <small class="text-secondary">
                                            Submitted <?php echo timeAgo($proposalItem['created_at']); ?>
                                        </small>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
                                <style>
/* General Layout */
body {
    background-color: #f9fafb;
    font-family: "Segoe UI", Roboto, sans-serif;
    color: #2d3748;
}

h1, h4, h5, h6 {
    font-weight: 600;
    color: #1a202c;
}

.text-secondary {
    color: #718096 !important;
}

/* Cards */
.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    transition: all 0.2s ease-in-out;
    background-color: #fff;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
}

.card-header {
    background: transparent;
    border-bottom: 1px solid #edf2f7;
    padding: 1rem 1.25rem;
}

.card-body {
    padding: 1.25rem;
}

/* Sidebar */
.nav-menu-vertical {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.nav-menu-vertical .nav-item {
    display: flex;
    align-items: center;
    padding: 0.75rem 1rem;
    border-radius: 8px;
    font-weight: 500;
    color: #4a5568;
    text-decoration: none;
    transition: background 0.2s, color 0.2s;
}

.nav-menu-vertical .nav-item i {
    margin-right: 0.75rem;
    font-size: 1rem;
}

.nav-menu-vertical .nav-item:hover,
.nav-menu-vertical .nav-item.active {
    background-color: #edf2f7;
    color: #2b6cb0;
}

/* Profile Section */
.profile-summary {
    padding: 1rem 0;
}

.profile-avatar {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #e2e8f0;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.profile-avatar-placeholder {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    background-color: #edf2f7;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    border: 4px solid #e2e8f0;
    color: #a0aec0;
    font-size: 1.5rem;
}

/* Statistics Cards */
.card.text-center {
    padding: 1rem 0.5rem;
}

.card.text-center h3 {
    margin: 0.5rem 0;
    font-weight: 700;
    color: #2d3748;
}

.card.text-center p {
    margin: 0;
    font-size: 0.875rem;
    color: #718096;
}

/* Jobs & Proposals */
.job-item, .proposal-item {
    padding: 1rem 0;
    border-bottom: 1px solid #edf2f7;
}

.job-item:last-child, .proposal-item:last-child {
    border-bottom: none;
}

.job-item h6 a {
    font-weight: 600;
    color: #2d3748;
    text-decoration: none;
    transition: color 0.2s;
}

.job-item h6 a:hover {
    color: #2b6cb0;
}

/* Badges */
.badge {
    border-radius: 6px;
    padding: 0.35em 0.65em;
    font-size: 0.75rem;
    font-weight: 600;
}

.badge-primary { background: #3182ce; color: #fff; }
.badge-warning { background: #ecc94b; color: #1a202c; }
.badge-success { background: #38a169; color: #fff; }
.badge-secondary { background: #a0aec0; color: #fff; }

/* Buttons */
.btn {
    border-radius: 8px;
    font-weight: 500;
    padding: 0.6rem 1rem;
    transition: all 0.2s;
}

.btn-primary {
    background-color: #2b6cb0;
    border: none;
}

.btn-primary:hover {
    background-color: #2c5282;
}

.btn-outline {
    background-color: transparent;
    border: 1px solid #cbd5e0;
    color: #4a5568;
}

.btn-outline:hover {
    background-color: #edf2f7;
    border-color: #a0aec0;
}

.btn-secondary {
    background-color: #718096;
    border: none;
    color: #fff;
}

.btn-secondary:hover {
    background-color: #4a5568;
}

/* Alerts */
.alert {
    border-radius: 10px;
    padding: 1rem 1.25rem;
    font-size: 0.9rem;
}
</style>