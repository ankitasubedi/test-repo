<?php
$page_title = 'Job Details';
require_once '../config/config.php';
require_once '../classes/Job.php';
require_once '../classes/Proposal.php';
require_once '../classes/FreelancerProfile.php';

$jobId = intval($_GET['id'] ?? 0);
if (!$jobId) {
    redirect('jobs/');
}

$job = new Job();
$jobDetails = $job->getById($jobId);

if (!$jobDetails) {
    redirect('jobs/');
}

$jobSkills = $job->getJobSkills($jobId);

// Check if user already submitted a proposal (for freelancers)
$hasProposal = false;
if (isLoggedIn() && getUserRole() === 'freelancer') {
    $freelancerProfile = new FreelancerProfile();
    $profile = $freelancerProfile->getByUserId($_SESSION['user_id']);
    
    if ($profile) {
        $proposal = new Proposal();
        $existingProposals = $proposal->getByFreelancer($profile['id']);
        foreach ($existingProposals as $prop) {
            if ($prop['job_id'] == $jobId) {
                $hasProposal = true;
                break;
            }
        }
    }
}

// Get proposals count and recent proposals (for job owner)
$proposals = [];
$canViewProposals = false;
if (isLoggedIn() && getUserRole() === 'client') {
    $query = "SELECT id FROM client_profiles WHERE user_id = ?";
    $stmt = getDB()->prepare($query);
    $stmt->execute([$_SESSION['user_id']]);
    $clientProfile = $stmt->fetch();
    
    if ($clientProfile && $clientProfile['id'] == $jobDetails['client_id']) {
        $canViewProposals = true;
        $proposal = new Proposal();
        $proposals = $proposal->getByJob($jobId);
    }
}

require_once '../includes/header.php';
?>

<div class="container">
    <div class="row">
        <div class="col-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-between align-center">
                        <div>
                            <h1><?php echo htmlspecialchars($jobDetails['title']); ?></h1>
                            <div class="job-meta">
                                <span class="badge badge-<?php echo $jobDetails['status'] === 'open' ? 'success' : 'secondary'; ?>">
                                    <?php echo ucfirst($jobDetails['status']); ?>
                                </span>
                                <span class="meta-item">
                                    <i class="fas fa-clock"></i>
                                    Posted <?php echo timeAgo($jobDetails['created_at']); ?>
                                </span>
                                <span class="meta-item">
                                    <i class="fas fa-file-alt"></i>
                                    <?php echo $jobDetails['proposal_count']; ?> proposals
                                </span>
                            </div>
                        </div>
                        
                        <?php if (isLoggedIn() && getUserRole() === 'freelancer' && $jobDetails['status'] === 'open'): ?>
                            <div>
                                <?php if ($hasProposal): ?>
                                    <span class="btn btn-secondary" disabled>
                                        <i class="fas fa-check"></i>
                                        Proposal Submitted
                                    </span>
                                <?php else: ?>
                                    <a href="proposal.php?job_id=<?php echo $jobId; ?>" class="btn btn-success btn-lg">
                                        <i class="fas fa-paper-plane"></i>
                                        Submit Proposal
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="job-description">
                        <h3>Job Description</h3>
                        <div class="description-content">
                            <?php echo nl2br(htmlspecialchars($jobDetails['description'])); ?>
                        </div>
                    </div>
                    
                    <?php if (!empty($jobSkills)): ?>
                        <div class="job-skills mt-4">
                            <h4>Required Skills</h4>
                            <div class="skills-list">
                                <?php foreach ($jobSkills as $skill): ?>
                                    <span class="skill-tag"><?php echo htmlspecialchars($skill['name']); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="job-details mt-4">
                        <h4>Project Details</h4>
                        <div class="details-grid">
                            <div class="detail-item">
                                <strong>Category:</strong>
                                <span><?php echo ucwords(str_replace('-', ' ', $jobDetails['category'])); ?></span>
                            </div>
                            
                            <div class="detail-item">
                                <strong>Experience Level:</strong>
                                <span><?php echo ucfirst($jobDetails['experience_level']); ?></span>
                            </div>
                            
                            <div class="detail-item">
                                <strong>Budget Type:</strong>
                                <span><?php echo ucfirst($jobDetails['budget_type']); ?> Price</span>
                            </div>
                            
                            <?php if ($jobDetails['duration']): ?>
                                <div class="detail-item">
                                    <strong>Duration:</strong>
                                    <span><?php echo htmlspecialchars($jobDetails['duration']); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($jobDetails['deadline']): ?>
                                <div class="detail-item">
                                    <strong>Deadline:</strong>
                                    <span><?php echo date('M j, Y', strtotime($jobDetails['deadline'])); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Proposals Section (for job owner) -->
            <?php if ($canViewProposals): ?>
                <div class="card mt-4">
                    <div class="card-header">
                        <h3>Proposals (<?php echo count($proposals); ?>)</h3>
                    </div>
                    <div class="card-body">
                        <?php if (empty($proposals)): ?>
                            <div class="text-center p-4">
                                <i class="fas fa-file-alt fa-3x mb-3" style="color: var(--text-secondary);"></i>
                                <h5>No proposals yet</h5>
                                <p class="text-secondary">Freelancers will start submitting proposals soon.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($proposals as $proposalItem): ?>
                                <div class="proposal-item">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="freelancer-info">
                                                <h5><?php echo htmlspecialchars($proposalItem['first_name'] . ' ' . $proposalItem['last_name']); ?></h5>
                                                <p class="text-secondary"><?php echo htmlspecialchars($proposalItem['title']); ?></p>
                                                
                                                <?php if ($proposalItem['average_rating'] > 0): ?>
                                                    <div class="rating">
                                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                                            <i class="fas fa-star <?php echo $i <= $proposalItem['average_rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                                        <?php endfor; ?>
                                                        <span class="ml-2"><?php echo number_format($proposalItem['average_rating'], 1); ?></span>
                                                        <span class="text-secondary">
                                                            (<?php echo $proposalItem['total_jobs_completed']; ?> jobs completed)
                                                        </span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <div class="proposal-content mt-3">
                                                <h6>Cover Letter</h6>
                                                <p><?php echo nl2br(htmlspecialchars($proposalItem['cover_letter'])); ?></p>
                                            </div>
                                        </div>
                                        
                                        <div class="col-4 text-right">
                                            <div class="proposal-rate">
                                                <div class="rate-amount">
                                                    <?php echo formatCurrency($proposalItem['proposed_rate']); ?>
                                                </div>
                                                <div class="rate-type">
                                                    <?php echo $jobDetails['budget_type'] === 'hourly' ? 'per hour' : 'total'; ?>
                                                </div>
                                            </div>
                                            
                                            <?php if ($proposalItem['estimated_duration']): ?>
                                                <div class="estimated-duration mt-2">
                                                    <small class="text-secondary">
                                                        <i class="fas fa-clock"></i>
                                                        <?php echo htmlspecialchars($proposalItem['estimated_duration']); ?>
                                                    </small>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <div class="proposal-actions mt-3">
                                                <?php if ($proposalItem['status'] === 'pending'): ?>
                                                    <form method="POST" action="../proposals/accept.php" style="display: inline;">
                                                        <input type="hidden" name="proposal_id" value="<?php echo $proposalItem['id']; ?>">
                                                        <button type="submit" class="btn btn-success btn-sm" 
                                                                onclick="return confirm('Accept this proposal?')">
                                                            <i class="fas fa-check"></i>
                                                            Accept
                                                        </button>
                                                    </form>
                                                    
                                                    <form method="POST" action="../proposals/reject.php" style="display: inline;">
                                                        <input type="hidden" name="proposal_id" value="<?php echo $proposalItem['id']; ?>">
                                                        <button type="submit" class="btn btn-outline btn-sm" 
                                                                onclick="return confirm('Reject this proposal?')">
                                                            <i class="fas fa-times"></i>
                                                            Reject
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="badge badge-<?php 
                                                        echo $proposalItem['status'] === 'accepted' ? 'success' : 'secondary'; 
                                                    ?>">
                                                        <?php echo ucfirst($proposalItem['status']); ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <div class="proposal-date mt-2">
                                                <small class="text-secondary">
                                                    Submitted <?php echo timeAgo($proposalItem['created_at']); ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="col-4">
            <!-- Budget Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h4>Budget</h4>
                </div>
                <div class="card-body text-center">
                    <div class="budget-display">
                        <?php if ($jobDetails['budget_type'] === 'fixed'): ?>
                            <div class="budget-amount">
                                <?php echo formatCurrency($jobDetails['budget_min']); ?>
                                <?php if ($jobDetails['budget_max'] > $jobDetails['budget_min']): ?>
                                    - <?php echo formatCurrency($jobDetails['budget_max']); ?>
                                <?php endif; ?>
                            </div>
                            <div class="budget-type">Fixed Price</div>
                        <?php else: ?>
                            <div class="budget-amount">
                                <?php echo formatCurrency($jobDetails['budget_min']); ?>
                                <?php if ($jobDetails['budget_max'] > $jobDetails['budget_min']): ?>
                                    - <?php echo formatCurrency($jobDetails['budget_max']); ?>
                                <?php endif; ?>
                                /hr
                            </div>
                            <div class="budget-type">Hourly Rate</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Client Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h4>About the Client</h4>
                </div>
                <div class="card-body">
                    <div class="client-info">
                        <h5>
                            <?php if ($jobDetails['company_name']): ?>
                                <?php echo htmlspecialchars($jobDetails['company_name']); ?>
                            <?php else: ?>
                                <?php echo htmlspecialchars($jobDetails['first_name'] . ' ' . $jobDetails['last_name']); ?>
                            <?php endif; ?>
                        </h5>
                        
                        <div class="client-stats">
                            <div class="stat-item">
                                <i class="fas fa-briefcase"></i>
                                <span>Member since <?php echo date('M Y', strtotime($jobDetails['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Similar Jobs -->
            <div class="card">
                <div class="card-header">
                    <h4>Similar Jobs</h4>
                </div>
                <div class="card-body">
                    <?php
                    $similarJobs = $job->getAll(['category' => $jobDetails['category']], 3);
                    $similarJobs = array_filter($similarJobs, function($j) use ($jobId) {
                        return $j['id'] != $jobId;
                    });
                    ?>
                    
                    <?php if (empty($similarJobs)): ?>
                        <p class="text-secondary">No similar jobs found.</p>
                    <?php else: ?>
                        <?php foreach ($similarJobs as $similarJob): ?>
                            <div class="similar-job-item">
                                <h6>
                                    <a href="view.php?id=<?php echo $similarJob['id']; ?>">
                                        <?php echo htmlspecialchars($similarJob['title']); ?>
                                    </a>
                                </h6>
                                <p class="text-secondary small">
                                    <?php echo substr(htmlspecialchars($similarJob['description']), 0, 80); ?>...
                                </p>
                                <div class="d-flex justify-between">
                                    <span class="text-success">
                                        <?php if ($similarJob['budget_type'] === 'fixed'): ?>
                                            <?php echo formatCurrency($similarJob['budget_min']); ?>
                                        <?php else: ?>
                                            <?php echo formatCurrency($similarJob['budget_min']); ?>/hr
                                        <?php endif; ?>
                                    </span>
                                    <small class="text-secondary">
                                        <?php echo timeAgo($similarJob['created_at']); ?>
                                    </small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.job-meta {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-top: 0.5rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.description-content {
    line-height: 1.6;
    margin-top: 1rem;
}

.skills-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 0.5rem;
}

.skill-tag {
    background-color: var(--primary-color);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 1rem;
    font-size: 0.875rem;
    font-weight: 500;
}

.details-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-top: 1rem;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.detail-item strong {
    color: var(--text-primary);
    font-size: 0.875rem;
}

.detail-item span {
    color: var(--text-secondary);
}

.budget-display {
    padding: 1rem;
}

.budget-amount {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--success-color);
    margin-bottom: 0.25rem;
}

.budget-type {
    color: var(--text-secondary);
    font-size: 0.875rem;
}

.client-stats {
    margin-top: 1rem;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.stat-item i {
    color: var(--primary-color);
    width: 16px;
}

.proposal-item {
    padding: 1.5rem 0;
    border-bottom: 1px solid var(--border-color);
}

.proposal-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.freelancer-info h5 {
    margin-bottom: 0.25rem;
}

.rating {
    margin: 0.5rem 0;
}

.proposal-content h6 {
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.rate-amount {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--success-color);
}

.rate-type {
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.proposal-actions {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.similar-job-item {
    padding: 1rem 0;
    border-bottom: 1px solid var(--border-color);
}

.similar-job-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.similar-job-item h6 a {
    color: var(--text-primary);
    text-decoration: none;
}

.similar-job-item h6 a:hover {
    color: var(--primary-color);
}
</style>

<?php require_once '../includes/footer.php'; ?>
