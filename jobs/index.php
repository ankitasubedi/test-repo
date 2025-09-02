<?php
$page_title = 'Browse Jobs';
require_once '../config/config.php';
require_once '../classes/Job.php';

// Get filters from URL
$filters = [
    'category' => sanitizeInput($_GET['category'] ?? ''),
    'budget_min' => floatval($_GET['budget_min'] ?? 0),
    'budget_max' => floatval($_GET['budget_max'] ?? 0),
    'experience_level' => sanitizeInput($_GET['experience_level'] ?? ''),
    'search' => sanitizeInput($_GET['search'] ?? '')
];

// Remove empty filters
$filters = array_filter($filters);

$job = new Job();
$jobs = $job->getAll($filters, 20);
$categories = $job->getCategories();

require_once '../includes/header.php';
?>

<div class="container">
    <!-- Search and Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="search-form">
                <div class="row">
                    <div class="col-4">
                        <div class="form-group">
                            <input 
                                type="text" 
                                name="search" 
                                class="form-control" 
                                placeholder="Search jobs..."
                                value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>"
                            >
                        </div>
                    </div>
                    
                    <div class="col-2">
                        <div class="form-group">
                            <select name="category" class="form-control">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $key => $value): ?>
                                    <option value="<?php echo $key; ?>" 
                                            <?php echo ($_GET['category'] ?? '') === $key ? 'selected' : ''; ?>>
                                        <?php echo $value; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-2">
                        <div class="form-group">
                            <select name="experience_level" class="form-control">
                                <option value="">All Levels</option>
                                <option value="beginner" <?php echo ($_GET['experience_level'] ?? '') === 'beginner' ? 'selected' : ''; ?>>
                                    Beginner
                                </option>
                                <option value="intermediate" <?php echo ($_GET['experience_level'] ?? '') === 'intermediate' ? 'selected' : ''; ?>>
                                    Intermediate
                                </option>
                                <option value="expert" <?php echo ($_GET['experience_level'] ?? '') === 'expert' ? 'selected' : ''; ?>>
                                    Expert
                                </option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-2">
                        <div class="form-group">
                            <input 
                                type="number" 
                                name="budget_min" 
                                class="form-control" 
                                placeholder="Min Budget"
                                value="<?php echo $_GET['budget_min'] ?? ''; ?>"
                                min="0"
                            >
                        </div>
                    </div>
                    
                    <div class="col-2">
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary" style="width: 100%;">
                                <i class="fas fa-search"></i>
                                Search
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Results Header -->
    <div class="d-flex justify-between align-center mb-4">
        <div>
            <h1>Browse Jobs</h1>
            <p class="text-secondary">
                <?php echo count($jobs); ?> job<?php echo count($jobs) !== 1 ? 's' : ''; ?> found
                <?php if (!empty($filters)): ?>
                    <a href="index.php" class="btn btn-sm btn-outline ml-2">Clear Filters</a>
                <?php endif; ?>
            </p>
        </div>
    </div>
    
    <!-- Job Listings -->
    <?php if (empty($jobs)): ?>
        <div class="card">
            <div class="card-body text-center p-5">
                <i class="fas fa-search fa-4x mb-3" style="color: var(--text-secondary);"></i>
                <h3>No jobs found</h3>
                <p class="text-secondary">Try adjusting your search criteria or check back later for new opportunities.</p>
                <a href="index.php" class="btn btn-primary">View All Jobs</a>
            </div>
        </div>
    <?php else: ?>
        <div class="jobs-list">
            <?php foreach ($jobs as $jobItem): ?>
                <div class="card job-card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-8">
                                <h4>
                                    <a href="view.php?id=<?php echo $jobItem['id']; ?>">
                                        <?php echo htmlspecialchars($jobItem['title']); ?>
                                    </a>
                                </h4>
                                
                                <p class="text-secondary mb-3">
                                    <?php echo substr(htmlspecialchars($jobItem['description']), 0, 200); ?>...
                                </p>
                                
                                <div class="job-meta">
                                    <div class="meta-item">
                                        <i class="fas fa-tag"></i>
                                        <span><?php echo ucwords(str_replace('-', ' ', $jobItem['category'])); ?></span>
                                    </div>
                                    
                                    <div class="meta-item">
                                        <i class="fas fa-signal"></i>
                                        <span><?php echo ucfirst($jobItem['experience_level']); ?> Level</span>
                                    </div>
                                    
                                    <div class="meta-item">
                                        <i class="fas fa-clock"></i>
                                        <span><?php echo timeAgo($jobItem['created_at']); ?></span>
                                    </div>
                                    
                                    <div class="meta-item">
                                        <i class="fas fa-file-alt"></i>
                                        <span><?php echo $jobItem['proposal_count']; ?> proposals</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-4 text-right">
                                <div class="job-budget">
                                    <?php if ($jobItem['budget_type'] === 'fixed'): ?>
                                        <div class="budget-amount">
                                            <?php echo formatCurrency($jobItem['budget_min']); ?>
                                            <?php if ($jobItem['budget_max'] > $jobItem['budget_min']): ?>
                                                - <?php echo formatCurrency($jobItem['budget_max']); ?>
                                            <?php endif; ?>
                                        </div>
                                        <div class="budget-type">Fixed Price</div>
                                    <?php else: ?>
                                        <div class="budget-amount">
                                            <?php echo formatCurrency($jobItem['budget_min']); ?>/hr
                                        </div>
                                        <div class="budget-type">Hourly</div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="mt-3">
                                    <a href="view.php?id=<?php echo $jobItem['id']; ?>" class="btn btn-primary">
                                        View Details
                                    </a>
                                </div>
                                
                                <?php if (isLoggedIn() && getUserRole() === 'freelancer'): ?>
                                    <div class="mt-2">
                                        <a href="proposal.php?job_id=<?php echo $jobItem['id']; ?>" class="btn btn-success btn-sm">
                                            Submit Proposal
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
.search-form .form-group {
    margin-bottom: 0;
}

.job-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.job-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.job-card h4 a {
    color: var(--text-primary);
    text-decoration: none;
}

.job-card h4 a:hover {
    color: var(--primary-color);
}

.job-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem;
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

.job-budget {
    text-align: center;
    padding: 1rem;
    background-color: var(--background-color);
    border-radius: 0.5rem;
}

.budget-amount {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--success-color);
    margin-bottom: 0.25rem;
}

.budget-type {
    font-size: 0.875rem;
    color: var(--text-secondary);
}
</style>

<?php require_once '../includes/footer.php'; ?>
