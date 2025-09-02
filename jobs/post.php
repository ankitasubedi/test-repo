<?php
$page_title = 'Post a Job';
require_once '../config/config.php';
require_once '../classes/Job.php';

requireRole('client');

$error = '';
$success = '';

// Get client profile ID
$query = "SELECT id FROM client_profiles WHERE user_id = ?";
$stmt = getDB()->prepare($query);
$stmt->execute([$_SESSION['user_id']]);
$clientProfile = $stmt->fetch();
$clientId = $clientProfile['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'client_id' => $clientId,
        'title' => sanitizeInput($_POST['title'] ?? ''),
        'description' => sanitizeInput($_POST['description'] ?? ''),
        'category' => sanitizeInput($_POST['category'] ?? ''),
        'budget_type' => sanitizeInput($_POST['budget_type'] ?? ''),
        'budget_min' => floatval($_POST['budget_min'] ?? 0),
        'budget_max' => floatval($_POST['budget_max'] ?? 0),
        'duration' => sanitizeInput($_POST['duration'] ?? ''),
        'experience_level' => sanitizeInput($_POST['experience_level'] ?? ''),
        'deadline' => $_POST['deadline'] ?? null
    ];
    
    // Validation
    if (empty($data['title']) || empty($data['description']) || empty($data['category'])) {
        $error = 'Please fill in all required fields';
    } elseif ($data['budget_min'] <= 0) {
        $error = 'Please enter a valid budget';
    } elseif ($data['budget_type'] === 'fixed' && $data['budget_max'] < $data['budget_min']) {
        $error = 'Maximum budget must be greater than minimum budget';
    } else {
        $job = new Job();
        $result = $job->create($data);
        
        if ($result['success']) {
            $success = $result['message'];
            // Clear form data
            $data = [];
        } else {
            $error = $result['message'];
        }
    }
}

$job = new Job();
$categories = $job->getCategories();

require_once '../includes/header.php';
?>

<div class="container">
    <div class="row">
        <div class="col-8">
            <div class="card">
                <div class="card-header">
                    <h2>Post a New Job</h2>
                    <p>Tell us about your project and find the perfect freelancer for the job.</p>
                </div>
                
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <?php echo $success; ?>
                            <br><a href="../dashboard/client.php">Go to Dashboard</a>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" data-validate>
                        <div class="form-group">
                            <label for="title" class="form-label">Job Title *</label>
                            <input 
                                type="text" 
                                id="title" 
                                name="title" 
                                class="form-control" 
                                value="<?php echo htmlspecialchars($data['title'] ?? ''); ?>"
                                placeholder="e.g. Build a responsive website for my business"
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="category" class="form-label">Category *</label>
                            <select id="category" name="category" class="form-control" required>
                                <option value="">Select a category</option>
                                <?php foreach ($categories as $key => $value): ?>
                                    <option value="<?php echo $key; ?>" 
                                            <?php echo ($data['category'] ?? '') === $key ? 'selected' : ''; ?>>
                                        <?php echo $value; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="description" class="form-label">Job Description *</label>
                            <textarea 
                                id="description" 
                                name="description" 
                                class="form-control" 
                                rows="6"
                                placeholder="Describe your project in detail. Include requirements, deliverables, and any specific skills needed."
                                required
                            ><?php echo htmlspecialchars($data['description'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="budget_type" class="form-label">Budget Type *</label>
                                    <select id="budget_type" name="budget_type" class="form-control" required>
                                        <option value="">Select budget type</option>
                                        <option value="fixed" <?php echo ($data['budget_type'] ?? '') === 'fixed' ? 'selected' : ''; ?>>
                                            Fixed Price
                                        </option>
                                        <option value="hourly" <?php echo ($data['budget_type'] ?? '') === 'hourly' ? 'selected' : ''; ?>>
                                            Hourly Rate
                                        </option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="experience_level" class="form-label">Experience Level</label>
                                    <select id="experience_level" name="experience_level" class="form-control">
                                        <option value="beginner" <?php echo ($data['experience_level'] ?? '') === 'beginner' ? 'selected' : ''; ?>>
                                            Beginner
                                        </option>
                                        <option value="intermediate" <?php echo ($data['experience_level'] ?? '') === 'intermediate' ? 'selected' : ''; ?>>
                                            Intermediate
                                        </option>
                                        <option value="expert" <?php echo ($data['experience_level'] ?? '') === 'expert' ? 'selected' : ''; ?>>
                                            Expert
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="budget_min" class="form-label">
                                        <span id="budget_min_label">Minimum Budget *</span>
                                    </label>
                                    <input 
                                        type="number" 
                                        id="budget_min" 
                                        name="budget_min" 
                                        class="form-control" 
                                        value="<?php echo $data['budget_min'] ?? ''; ?>"
                                        min="1"
                                        step="0.01"
                                        required
                                    >
                                </div>
                            </div>
                            
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="budget_max" class="form-label">
                                        <span id="budget_max_label">Maximum Budget</span>
                                    </label>
                                    <input 
                                        type="number" 
                                        id="budget_max" 
                                        name="budget_max" 
                                        class="form-control" 
                                        value="<?php echo $data['budget_max'] ?? ''; ?>"
                                        min="1"
                                        step="0.01"
                                    >
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="duration" class="form-label">Project Duration</label>
                                    <select id="duration" name="duration" class="form-control">
                                        <option value="">Select duration</option>
                                        <option value="Less than 1 week" <?php echo ($data['duration'] ?? '') === 'Less than 1 week' ? 'selected' : ''; ?>>
                                            Less than 1 week
                                        </option>
                                        <option value="1-2 weeks" <?php echo ($data['duration'] ?? '') === '1-2 weeks' ? 'selected' : ''; ?>>
                                            1-2 weeks
                                        </option>
                                        <option value="2-4 weeks" <?php echo ($data['duration'] ?? '') === '2-4 weeks' ? 'selected' : ''; ?>>
                                            2-4 weeks
                                        </option>
                                        <option value="1-2 months" <?php echo ($data['duration'] ?? '') === '1-2 months' ? 'selected' : ''; ?>>
                                            1-2 months
                                        </option>
                                        <option value="2-6 months" <?php echo ($data['duration'] ?? '') === '2-6 months' ? 'selected' : ''; ?>>
                                            2-6 months
                                        </option>
                                        <option value="More than 6 months" <?php echo ($data['duration'] ?? '') === 'More than 6 months' ? 'selected' : ''; ?>>
                                            More than 6 months
                                        </option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="deadline" class="form-label">Deadline (Optional)</label>
                                    <input 
                                        type="date" 
                                        id="deadline" 
                                        name="deadline" 
                                        class="form-control" 
                                        value="<?php echo $data['deadline'] ?? ''; ?>"
                                        min="<?php echo date('Y-m-d'); ?>"
                                    >
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane"></i>
                                Post Job
                            </button>
                            <a href="../dashboard/client.php" class="btn btn-secondary btn-lg">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-4">
            <div class="card">
                <div class="card-header">
                    <h4>Tips for Success</h4>
                </div>
                <div class="card-body">
                    <div class="tip-item">
                        <i class="fas fa-lightbulb" style="color: var(--warning-color);"></i>
                        <div>
                            <h6>Write a Clear Title</h6>
                            <p>Be specific about what you need. Good titles get 3x more proposals.</p>
                        </div>
                    </div>
                    
                    <div class="tip-item">
                        <i class="fas fa-list-ul" style="color: var(--success-color);"></i>
                        <div>
                            <h6>Detail Your Requirements</h6>
                            <p>Include specific deliverables, timeline, and any technical requirements.</p>
                        </div>
                    </div>
                    
                    <div class="tip-item">
                        <i class="fas fa-dollar-sign" style="color: var(--primary-color);"></i>
                        <div>
                            <h6>Set a Fair Budget</h6>
                            <p>Research market rates to attract quality freelancers.</p>
                        </div>
                    </div>
                    
                    <div class="tip-item">
                        <i class="fas fa-clock" style="color: var(--error-color);"></i>
                        <div>
                            <h6>Be Realistic with Timeline</h6>
                            <p>Allow adequate time for quality work and revisions.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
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

<script>
// Update budget labels based on budget type
document.getElementById('budget_type').addEventListener('change', function() {
    const budgetType = this.value;
    const minLabel = document.getElementById('budget_min_label');
    const maxLabel = document.getElementById('budget_max_label');
    
    if (budgetType === 'hourly') {
        minLabel.textContent = 'Hourly Rate *';
        maxLabel.textContent = 'Maximum Hourly Rate';
    } else {
        minLabel.textContent = 'Minimum Budget *';
        maxLabel.textContent = 'Maximum Budget';
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>
