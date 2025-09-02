<?php
$page_title = 'Find Freelancers';
require_once '../config/config.php';
require_once '../classes/FreelancerProfile.php';

// Get filters from URL
$filters = [
    'skills' => array_filter(array_map('intval', explode(',', $_GET['skills'] ?? ''))),
    'experience_level' => sanitizeInput($_GET['experience_level'] ?? ''),
    'hourly_rate_min' => floatval($_GET['hourly_rate_min'] ?? 0),
    'hourly_rate_max' => floatval($_GET['hourly_rate_max'] ?? 0),
    'search' => sanitizeInput($_GET['search'] ?? '')
];

// Remove empty filters
$filters = array_filter($filters, function($value) {
    return !empty($value) || $value === 0;
});

$freelancerProfile = new FreelancerProfile();
$freelancers = $freelancerProfile->getAll($filters, 20);

// Get all skills for filter
$skillsQuery = "SELECT * FROM skills ORDER BY category, name";
$skillsStmt = getDB()->prepare($skillsQuery);
$skillsStmt->execute();
$allSkills = $skillsStmt->fetchAll();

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
                                placeholder="Search freelancers..."
                                value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>"
                            >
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
                                name="hourly_rate_min" 
                                class="form-control" 
                                placeholder="Min Rate"
                                value="<?php echo $_GET['hourly_rate_min'] ?? ''; ?>"
                                min="0"
                            >
                        </div>
                    </div>
                    
                    <div class="col-2">
                        <div class="form-group">
                            <input 
                                type="number" 
                                name="hourly_rate_max" 
                                class="form-control" 
                                placeholder="Max Rate"
                                value="<?php echo $_GET['hourly_rate_max'] ?? ''; ?>"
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
                
                <!-- Skills Filter -->
                <div class="row mt-3">
                    <div class="col-12">
                        <label class="form-label">Skills (select multiple):</label>
                        <div class="skills-filter">
                            <?php 
                            $selectedSkills = explode(',', $_GET['skills'] ?? '');
                            $currentCategory = '';
                            foreach ($allSkills as $skill): 
                                if ($skill['category'] !== $currentCategory):
                                    if ($currentCategory !== '') echo '</div>';
                                    echo '<div class="skill-category">';
                                    echo '<h6>' . htmlspecialchars($skill['category']) . '</h6>';
                                    $currentCategory = $skill['category'];
                                endif;
                            ?>
                                <label class="skill-checkbox">
                                    <input type="checkbox" name="skills[]" value="<?php echo $skill['id']; ?>"
                                           <?php echo in_array($skill['id'], $selectedSkills) ? 'checked' : ''; ?>>
                                    <span><?php echo htmlspecialchars($skill['name']); ?></span>
                                </label>
                            <?php endforeach; ?>
                            <?php if ($currentCategory !== '') echo '</div>'; ?>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Results Header -->
    <div class="d-flex justify-between align-center mb-4">
        <div>
            <h1>Find Freelancers</h1>
            <p class="text-secondary">
                <?php echo count($freelancers); ?> freelancer<?php echo count($freelancers) !== 1 ? 's' : ''; ?> found
                <?php if (!empty($filters)): ?>
                    <a href="index.php" class="btn btn-sm btn-outline ml-2">Clear Filters</a>
                <?php endif; ?>
            </p>
        </div>
    </div>
    
    <!-- Freelancer Listings -->
    <?php if (empty($freelancers)): ?>
        <div class="card">
            <div class="card-body text-center p-5">
                <i class="fas fa-users fa-4x mb-3" style="color: var(--text-secondary);"></i>
                <h3>No freelancers found</h3>
                <p class="text-secondary">Try adjusting your search criteria to find more freelancers.</p>
                <a href="index.php" class="btn btn-primary">View All Freelancers</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($freelancers as $freelancer): ?>
                <div class="col-6 mb-4">
                    <div class="card freelancer-card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-3">
                                    <?php if ($freelancer['profile_image']): ?>
                                        <img src="<?php echo BASE_URL . $freelancer['profile_image']; ?>" 
                                             alt="Profile" class="freelancer-avatar">
                                    <?php else: ?>
                                        <div class="freelancer-avatar-placeholder">
                                            <i class="fas fa-user fa-2x"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-9">
                                    <h5><?php echo htmlspecialchars($freelancer['first_name'] . ' ' . $freelancer['last_name']); ?></h5>
                                    <p class="text-secondary"><?php echo htmlspecialchars($freelancer['title'] ?: 'Freelancer'); ?></p>
                                    
                                    <?php if ($freelancer['average_rating'] > 0): ?>
                                        <div class="rating">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star <?php echo $i <= $freelancer['average_rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                            <?php endfor; ?>
                                            <span class="ml-2"><?php echo number_format($freelancer['average_rating'], 1); ?></span>
                                            <span class="text-secondary">
                                                (<?php echo $freelancer['total_jobs_completed']; ?> jobs)
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($freelancer['hourly_rate'] > 0): ?>
                                        <div class="hourly-rate">
                                            <strong><?php echo formatCurrency($freelancer['hourly_rate']); ?>/hr</strong>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <?php if ($freelancer['description']): ?>
                                <p class="freelancer-description mt-3">
                                    <?php echo substr(htmlspecialchars($freelancer['description']), 0, 150); ?>...
                                </p>
                            <?php endif; ?>
                            
                            <?php if ($freelancer['skills_list']): ?>
                                <div class="freelancer-skills mt-3">
                                    <?php 
                                    $skills = explode(',', $freelancer['skills_list']);
                                    $displaySkills = array_slice($skills, 0, 5);
                                    foreach ($displaySkills as $skill): 
                                    ?>
                                        <span class="skill-tag"><?php echo htmlspecialchars(trim($skill)); ?></span>
                                    <?php endforeach; ?>
                                    
                                    <?php if (count($skills) > 5): ?>
                                        <span class="skill-tag more-skills">+<?php echo count($skills) - 5; ?> more</span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="freelancer-meta mt-3">
                                <div class="meta-item">
                                    <i class="fas fa-signal"></i>
                                    <span><?php echo ucfirst($freelancer['experience_level']); ?> Level</span>
                                </div>
                                
                                <div class="meta-item">
                                    <i class="fas fa-circle availability-<?php echo $freelancer['availability']; ?>"></i>
                                    <span><?php echo ucfirst($freelancer['availability']); ?></span>
                                </div>
                            </div>
                            
                            <div class="freelancer-actions mt-3">
                                <a href="view.php?id=<?php echo $freelancer['id']; ?>" class="btn btn-primary">
                                    View Profile
                                </a>
                                
                                <?php if (isLoggedIn() && getUserRole() === 'client'): ?>
                                    <a href="../messages/compose.php?to=<?php echo $freelancer['user_id']; ?>" class="btn btn-outline">
                                        <i class="fas fa-envelope"></i>
                                        Contact
                                    </a>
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

.skills-filter {
    display: flex;
    flex-wrap: wrap;
    gap: 2rem;
}

.skill-category {
    min-width: 200px;
}

.skill-category h6 {
    margin-bottom: 0.5rem;
    color: var(--primary-color);
    font-weight: 600;
}

.skill-checkbox {
    display: block;
    margin-bottom: 0.25rem;
    cursor: pointer;
    font-size: 0.875rem;
}

.skill-checkbox input {
    margin-right: 0.5rem;
}

.freelancer-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    height: 100%;
}

.freelancer-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.freelancer-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--border-color);
}

.freelancer-avatar-placeholder {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background-color: var(--background-color);
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid var(--border-color);
    color: var(--text-secondary);
}

.rating {
    margin: 0.5rem 0;
}

.hourly-rate {
    color: var(--success-color);
    font-size: 1.125rem;
    margin-top: 0.5rem;
}

.freelancer-description {
    color: var(--text-secondary);
    line-height: 1.5;
}

.freelancer-skills {
    display: flex;
    flex-wrap: wrap;
    gap: 0.25rem;
}

.skill-tag {
    background-color: var(--background-color);
    color: var(--text-primary);
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
    font-size: 0.75rem;
    border: 1px solid var(--border-color);
}

.skill-tag.more-skills {
    background-color: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.freelancer-meta {
    display: flex;
    gap: 1rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.meta-item i {
    width: 16px;
}

.availability-available {
    color: var(--success-color);
}

.availability-busy {
    color: var(--warning-color);
}

.availability-unavailable {
    color: var(--error-color);
}

.freelancer-actions {
    display: flex;
    gap: 0.5rem;
}
</style>

<?php require_once '../includes/footer.php'; ?>
