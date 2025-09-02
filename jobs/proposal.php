<?php
$page_title = 'Submit Proposal';
require_once '../config/config.php';
require_once '../classes/Job.php';
require_once '../classes/Proposal.php';
require_once '../classes/FreelancerProfile.php';

requireRole('freelancer');

$jobId = intval($_GET['job_id'] ?? 0);
if (!$jobId) {
    redirect('jobs/');
}

$job = new Job();
$jobDetails = $job->getById($jobId);

if (!$jobDetails || $jobDetails['status'] !== 'open') {
    redirect('jobs/');
}

// Get freelancer profile
$freelancerProfile = new FreelancerProfile();
$profile = $freelancerProfile->getByUserId($_SESSION['user_id']);
$freelancerId = $profile['id'];

// Check if already submitted proposal
$proposal = new Proposal();
$existingProposals = $proposal->getByFreelancer($freelancerId);
foreach ($existingProposals as $prop) {
    if ($prop['job_id'] == $jobId) {
        redirect('jobs/view.php?id=' . $jobId);
    }
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'job_id' => $jobId,
        'freelancer_id' => $freelancerId,
        'cover_letter' => sanitizeInput($_POST['cover_letter'] ?? ''),
        'proposed_rate' => floatval($_POST['proposed_rate'] ?? 0),
        'estimated_duration' => sanitizeInput($_POST['estimated_duration'] ?? '')
    ];
    
    // Validation
    if (empty($data['cover_letter'])) {
        $error = 'Cover letter is required';
    } elseif ($data['proposed_rate'] <= 0) {
        $error = 'Please enter a valid rate';
    } else {
        $result = $proposal->create($data);
        
        if ($result['success']) {
            redirect('jobs/view.php?id=' . $jobId . '&proposal_submitted=1');
        } else {
            $error = $result['message'];
        }
    }
}

require_once '../includes/header.php';
?>

<div class="container">
    <div class="row">
        <div class="col-8">
            <div class="card">
                <div class="card-header">
                    <h2>Submit Proposal</h2>
                    <p>Submit your proposal for this job opportunity.</p>
                </div>
                
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" data-validate>
                        <div class="form-group">
                            <label for="cover_letter" class="form-label">Cover Letter *</label>
                            <textarea 
                                id="cover_letter" 
                                name="cover_letter" 
                                class="form-control" 
                                rows="8"
                                placeholder="Explain why you're the perfect fit for this job. Highlight your relevant experience and how you plan to approach this project."
                                required
                            ><?php echo htmlspecialchars($_POST['cover_letter'] ?? ''); ?></textarea>
                            <small class="text-secondary">
                                Tip: Personalize your proposal by addressing the client's specific needs mentioned in the job description.
                            </small>
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="proposed_rate" class="form-label">
                                        Your Rate * 
                                        (<?php echo $jobDetails['budget_type'] === 'hourly' ? 'per hour' : 'total project'; ?>)
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input 
                                            type="number" 
                                            id="proposed_rate" 
                                            name="proposed_rate" 
                                            class="form-control" 
                                            value="<?php echo $_POST['proposed_rate'] ?? ''; ?>"
                                            min="1"
                                            step="0.01"
                                            required
                                        >
                                    </div>
                                    <small class="text-secondary">
                                        Client's budget: 
                                        <?php echo formatCurrency($jobDetails['budget_min']); ?>
                                        <?php if ($jobDetails['budget_max'] > $jobDetails['budget_min']): ?>
                                            - <?php echo formatCurrency($jobDetails['budget_max']); ?>
                                        <?php endif; ?>
                                        <?php echo $jobDetails['budget_type'] === 'hourly' ? '/hr' : ''; ?>
                                    </small>
                                </div>
                            </div>
                            
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="estimated_duration" class="form-label">Estimated Duration</label>
                                    <select id="estimated_duration" name="estimated_duration" class="form-control">
                                        <option value="">Select duration</option>
                                        <option value="Less than 1 week" <?php echo ($_POST['estimated_duration'] ?? '') === 'Less than 1 week' ? 'selected' : ''; ?>>
                                            Less than 1 week
                                        </option>
                                        <option value="1-2 weeks" <?php echo ($_POST['estimated_duration'] ?? '') === '1-2 weeks' ? 'selected' : ''; ?>>
                                            1-2 weeks
                                        </option>
                                        <option value="2-4 weeks" <?php echo ($_POST['estimated_duration'] ?? '') === '2-4 weeks' ? 'selected' : ''; ?>>
                                            2-4 weeks
                                        </option>
                                        <option value="1-2 months" <?php echo ($_POST['estimated_duration'] ?? '') === '1-2 months' ? 'selected' : ''; ?>>
                                            1-2 months
                                        </option>
                                        <option value="2-6 months" <?php echo ($_POST['estimated_duration'] ?? '') === '2-6 months' ? 'selected' : ''; ?>>
                                            2-6 months
                                        </option>
                                        <option value="More than 6 months" <?php echo ($_POST['estimated_duration'] ?? '') === 'More than 6 months' ? 'selected' : ''; ?>>
                                            More than 6 months
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-paper-plane"></i>
                                Submit Proposal
                            </button>
                            <a href="view.php?id=<?php echo $jobId; ?>" class="btn btn-secondary btn-lg">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-4">
            <!-- Job Summary -->
            <div class="card mb-4">
                <div class="card-header">
                    <h4>Job Summary</h4>
                </div>
                <div class="card-body">
                    <h5><?php echo htmlspecialchars($jobDetails['title']); ?></h5>
                    <p class="text-secondary">
                        <?php echo substr(htmlspecialchars($jobDetails['description']), 0, 150); ?>...
                    </p>
                    
                    <div class="job-details">
                        <div class="detail-row">
                            <strong>Budget:</strong>
                            <span>
                                <?php if ($jobDetails['budget_type'] === 'fixed'): ?>
                                    <?php echo formatCurrency($jobDetails['budget_min']); ?>
                                    <?php if ($jobDetails['budget_max'] > $jobDetails['budget_min']): ?>
                                        - <?php echo formatCurrency($jobDetails['budget_max']); ?>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <?php echo formatCurrency($jobDetails['budget_min']); ?>
                                    <?php if ($jobDetails['budget_max'] > $jobDetails['budget_min']): ?>
                                        - <?php echo formatCurrency($jobDetails['budget_max']); ?>
                                    <?php endif; ?>
                                    /hr
                                <?php endif; ?>
                            </span>
                        </div>
                        
                        <div class="detail-row">
                            <strong>Category:</strong>
                            <span><?php echo ucwords(str_replace('-', ' ', $jobDetails['category'])); ?></span>
                        </div>
                        
                        <div class="detail-row">
                            <strong>Experience:</strong>
                            <span><?php echo ucfirst($jobDetails['experience_level']); ?></span>
                        </div>
                        
                        <div class="detail-row">
                            <strong>Proposals:</strong>
                            <span><?php echo $jobDetails['proposal_count']; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Proposal Tips -->
            <div class="card">
                <div class="card-header">
                    <h4>Proposal Tips</h4>
                </div>
                <div class="card-body">
                    <div class="tip-item">
                        <i class="fas fa-bullseye" style="color: var(--primary-color);"></i>
                        <div>
                            <h6>Be Specific</h6>
                            <p>Address the client's specific needs and requirements mentioned in the job description.</p>
                        </div>
                    </div>
                    
                    <div class="tip-item">
                        <i class="fas fa-star" style="color: var(--warning-color);"></i>
                        <div>
                            <h6>Showcase Experience</h6>
                            <p>Highlight relevant past work and explain how it applies to this project.</p>
                        </div>
                    </div>
                    
                    <div class="tip-item">
                        <i class="fas fa-clock" style="color: var(--success-color);"></i>
                        <div>
                            <h6>Be Realistic</h6>
                            <p>Provide honest timelines and competitive but fair pricing.</p>
                        </div>
                    </div>
                    
                    <div class="tip-item">
                        <i class="fas fa-question-circle" style="color: var(--error-color);"></i>
                        <div>
                            <h6>Ask Questions</h6>
                            <p>Show engagement by asking clarifying questions about the project.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.input-group {
    display: flex;
}

.input-group-text {
    background-color: var(--background-color);
    border: 1px solid var(--border-color);
    border-right: none;
    padding: 0.75rem;
    border-radius: 0.5rem 0 0 0.5rem;
    color: var(--text-secondary);
}

.input-group .form-control {
    border-left: none;
    border-radius: 0 0.5rem 0.5rem 0;
}

.job-details {
    margin-top: 1rem;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid var(--border-color);
}

.detail-row:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.detail-row strong {
    color: var(--text-primary);
}

.detail-row span {
    color: var(--text-secondary);
    text-align: right;
}

.tip-item {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--border-color);
}

.tip-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.tip-item i {
    font-size: 1.25rem;
    margin-top: 0.25rem;
}

.tip-item h6 {
    margin-bottom: 0.25rem;
    font-weight: 600;
}

.tip-item p {
    font-size: 0.875rem;
    color: var(--text-secondary);
    margin-bottom: 0;
}
</style>

<?php require_once '../includes/footer.php'; ?>
