<?php
$page_title = 'Freelancer Profile';
require_once '../config/config.php';
require_once '../classes/FreelancerProfile.php';

requireRole('freelancer');

$error = '';
$success = '';

// Get freelancer profile
$freelancerProfile = new FreelancerProfile();
$profile = $freelancerProfile->getByUserId($_SESSION['user_id']);
$freelancerId = $profile['id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        $data = [
            'first_name' => sanitizeInput($_POST['first_name'] ?? ''),
            'last_name' => sanitizeInput($_POST['last_name'] ?? ''),
            'phone' => sanitizeInput($_POST['phone'] ?? ''),
            'address' => sanitizeInput($_POST['address'] ?? ''),
            'title' => sanitizeInput($_POST['title'] ?? ''),
            'description' => sanitizeInput($_POST['description'] ?? ''),
            'hourly_rate' => floatval($_POST['hourly_rate'] ?? 0),
            'portfolio_url' => sanitizeInput($_POST['portfolio_url'] ?? ''),
            'experience_level' => sanitizeInput($_POST['experience_level'] ?? ''),
            'availability' => sanitizeInput($_POST['availability'] ?? '')
        ];
        
        // Validation
        if (empty($data['first_name']) || empty($data['last_name'])) {
            $error = 'First name and last name are required';
        } elseif ($data['hourly_rate'] < 0) {
            $error = 'Hourly rate must be a positive number';
        } else {
            $result = $freelancerProfile->update($freelancerId, $data);
            
            if ($result['success']) {
                $success = $result['message'];
                // Refresh profile data
                $profile = $freelancerProfile->getByUserId($_SESSION['user_id']);
            } else {
                $error = $result['message'];
            }
        }
    }
    
    // Handle skill addition
    if (isset($_POST['add_skill'])) {
        $skillId = intval($_POST['skill_id'] ?? 0);
        $proficiencyLevel = sanitizeInput($_POST['proficiency_level'] ?? 'basic');
        
        if ($skillId > 0) {
            $result = $freelancerProfile->addSkill($freelancerId, $skillId, $proficiencyLevel);
            if ($result['success']) {
                $success = $result['message'];
            } else {
                $error = $result['message'];
            }
        }
    }
    
    // Handle skill removal
    if (isset($_POST['remove_skill'])) {
        $skillId = intval($_POST['skill_id'] ?? 0);
        if ($skillId > 0) {
            $freelancerProfile->removeSkill($freelancerId, $skillId);
            $success = 'Skill removed successfully';
        }
    }
}

// Get freelancer skills and all available skills
$freelancerSkills = $freelancerProfile->getSkills($freelancerId);
$allSkillsQuery = "SELECT * FROM skills ORDER BY category, name";
$allSkillsStmt = getDB()->prepare($allSkillsQuery);
$allSkillsStmt->execute();
$allSkills = $allSkillsStmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="container">
    <div class="row">
        <div class="col-8">
            <div class="card">
                <div class="card-header">
                    <h2>Freelancer Profile</h2>
                    <p>Keep your profile updated to attract more clients and job opportunities.</p>
                </div>
                
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" data-validate>
                        <input type="hidden" name="update_profile" value="1">
                        
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="first_name" class="form-label">First Name *</label>
                                    <input 
                                        type="text" 
                                        id="first_name" 
                                        name="first_name" 
                                        class="form-control" 
                                        value="<?php echo htmlspecialchars($profile['first_name'] ?? ''); ?>"
                                        required
                                    >
                                </div>
                            </div>
                            
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="last_name" class="form-label">Last Name *</label>
                                    <input 
                                        type="text" 
                                        id="last_name" 
                                        name="last_name" 
                                        class="form-control" 
                                        value="<?php echo htmlspecialchars($profile['last_name'] ?? ''); ?>"
                                        required
                                    >
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="title" class="form-label">Professional Title</label>
                            <input 
                                type="text" 
                                id="title" 
                                name="title" 
                                class="form-control" 
                                value="<?php echo htmlspecialchars($profile['title'] ?? ''); ?>"
                                placeholder="e.g. Full Stack Web Developer, Graphic Designer"
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="description" class="form-label">Professional Summary</label>
                            <textarea 
                                id="description" 
                                name="description" 
                                class="form-control" 
                                rows="5"
                                placeholder="Describe your experience, skills, and what makes you unique as a freelancer."
                            ><?php echo htmlspecialchars($profile['description'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="hourly_rate" class="form-label">Hourly Rate ($)</label>
                                    <input 
                                        type="number" 
                                        id="hourly_rate" 
                                        name="hourly_rate" 
                                        class="form-control" 
                                        value="<?php echo $profile['hourly_rate'] ?? ''; ?>"
                                        min="0"
                                        step="0.01"
                                    >
                                </div>
                            </div>
                            
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="experience_level" class="form-label">Experience Level</label>
                                    <select id="experience_level" name="experience_level" class="form-control">
                                        <option value="beginner" <?php echo ($profile['experience_level'] ?? '') === 'beginner' ? 'selected' : ''; ?>>
                                            Beginner
                                        </option>
                                        <option value="intermediate" <?php echo ($profile['experience_level'] ?? '') === 'intermediate' ? 'selected' : ''; ?>>
                                            Intermediate
                                        </option>
                                        <option value="expert" <?php echo ($profile['experience_level'] ?? '') === 'expert' ? 'selected' : ''; ?>>
                                            Expert
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input 
                                        type="tel" 
                                        id="phone" 
                                        name="phone" 
                                        class="form-control" 
                                        value="<?php echo htmlspecialchars($profile['phone'] ?? ''); ?>"
                                    >
                                </div>
                            </div>
                            
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="availability" class="form-label">Availability</label>
                                    <select id="availability" name="availability" class="form-control">
                                        <option value="available" <?php echo ($profile['availability'] ?? '') === 'available' ? 'selected' : ''; ?>>
                                            Available
                                        </option>
                                        <option value="busy" <?php echo ($profile['availability'] ?? '') === 'busy' ? 'selected' : ''; ?>>
                                            Busy
                                        </option>
                                        <option value="unavailable" <?php echo ($profile['availability'] ?? '') === 'unavailable' ? 'selected' : ''; ?>>
                                            Unavailable
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="portfolio_url" class="form-label">Portfolio URL</label>
                            <input 
                                type="url" 
                                id="portfolio_url" 
                                name="portfolio_url" 
                                class="form-control" 
                                value="<?php echo htmlspecialchars($profile['portfolio_url'] ?? ''); ?>"
                                placeholder="https://your-portfolio.com"
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="address" class="form-label">Address</label>
                            <textarea 
                                id="address" 
                                name="address" 
                                class="form-control" 
                                rows="2"
                            ><?php echo htmlspecialchars($profile['address'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                Update Profile
                            </button>
                            <a href="../dashboard/freelancer.php" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-4">
            <!-- Skills Management -->
            <div class="card mb-4">
                <div class="card-header">
                    <h4>Skills</h4>
                </div>
                <div class="card-body">
                    <!-- Current Skills -->
                    <?php if (!empty($freelancerSkills)): ?>
                        <div class="skills-list mb-3">
                            <?php foreach ($freelancerSkills as $skill): ?>
                                <div class="skill-item">
                                    <span class="skill-name"><?php echo htmlspecialchars($skill['name']); ?></span>
                                    <span class="skill-level badge badge-<?php 
                                        echo $skill['proficiency_level'] === 'expert' ? 'success' : 
                                            ($skill['proficiency_level'] === 'advanced' ? 'primary' : 
                                            ($skill['proficiency_level'] === 'intermediate' ? 'warning' : 'secondary')); 
                                    ?>">
                                        <?php echo ucfirst($skill['proficiency_level']); ?>
                                    </span>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="remove_skill" value="1">
                                        <input type="hidden" name="skill_id" value="<?php echo $skill['id']; ?>">
                                        <button type="submit" class="btn-remove" onclick="return confirm('Remove this skill?')">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Add New Skill -->
                    <form method="POST">
                        <input type="hidden" name="add_skill" value="1">
                        
                        <div class="form-group">
                            <label for="skill_id" class="form-label">Add Skill</label>
                            <select id="skill_id" name="skill_id" class="form-control" required>
                                <option value="">Select a skill</option>
                                <?php 
                                $currentCategory = '';
                                foreach ($allSkills as $skill): 
                                    if ($skill['category'] !== $currentCategory):
                                        if ($currentCategory !== '') echo '</optgroup>';
                                        echo '<optgroup label="' . htmlspecialchars($skill['category']) . '">';
                                        $currentCategory = $skill['category'];
                                    endif;
                                ?>
                                    <option value="<?php echo $skill['id']; ?>">
                                        <?php echo htmlspecialchars($skill['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                                <?php if ($currentCategory !== '') echo '</optgroup>'; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="proficiency_level" class="form-label">Proficiency Level</label>
                            <select id="proficiency_level" name="proficiency_level" class="form-control">
                                <option value="basic">Basic</option>
                                <option value="intermediate">Intermediate</option>
                                <option value="advanced">Advanced</option>
                                <option value="expert">Expert</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus"></i>
                            Add Skill
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Profile Tips -->
            <div class="card">
                <div class="card-header">
                    <h4>Profile Tips</h4>
                </div>
                <div class="card-body">
                    <div class="tip-item">
                        <i class="fas fa-user-edit" style="color: var(--primary-color);"></i>
                        <div>
                            <h6>Complete Your Profile</h6>
                            <p>Profiles with photos and detailed descriptions get 5x more views.</p>
                        </div>
                    </div>
                    
                    <div class="tip-item">
                        <i class="fas fa-star" style="color: var(--warning-color);"></i>
                        <div>
                            <h6>Showcase Your Skills</h6>
                            <p>Add relevant skills to appear in more search results.</p>
                        </div>
                    </div>
                    
                    <div class="tip-item">
                        <i class="fas fa-portfolio" style="color: var(--success-color);"></i>
                        <div>
                            <h6>Add Portfolio Link</h6>
                            <p>Show your best work to attract quality clients.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.skills-list {
    max-height: 200px;
    overflow-y: auto;
}

.skill-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--border-color);
}

.skill-item:last-child {
    border-bottom: none;
}

.skill-name {
    flex: 1;
    font-weight: 500;
}

.skill-level {
    margin-right: 0.5rem;
}

.btn-remove {
    background: none;
    border: none;
    color: var(--error-color);
    cursor: pointer;
    padding: 0.25rem;
    border-radius: 0.25rem;
    transition: background-color 0.2s ease;
}

.btn-remove:hover {
    background-color: var(--error-color);
    color: white;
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
