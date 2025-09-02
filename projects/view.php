<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Project.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header('Location: ../auth/login.php');
    exit();
}

$projectClass = new Project($pdo);
$project = $projectClass->getProjectById($_GET['id'], $_SESSION['user_id']);

if (!$project) {
    header('Location: index.php');
    exit();
}

$milestones = $projectClass->getMilestones($_GET['id']);

// Handle milestone creation
if ($_POST && isset($_POST['add_milestone']) && $_SESSION['role'] === 'client') {
    $title = $_POST['milestone_title'];
    $description = $_POST['milestone_description'];
    $due_date = $_POST['due_date'];
    $amount = $_POST['amount'];
    
    if ($projectClass->addMilestone($_GET['id'], $title, $description, $due_date, $amount)) {
        header('Location: view.php?id=' . $_GET['id'] . '&success=milestone_added');
        exit();
    }
}

// Handle status updates
if ($_POST && isset($_POST['update_status'])) {
    $new_status = $_POST['status'];
    if ($projectClass->updateProjectStatus($_GET['id'], $new_status, $_SESSION['user_id'])) {
        header('Location: view.php?id=' . $_GET['id'] . '&success=status_updated');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($project['title']); ?> - Project Details</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container">
        <div class="project-workspace">
            <div class="project-header">
                <div class="project-title">
                    <h1><?php echo htmlspecialchars($project['title']); ?></h1>
                    <span class="status-badge status-<?php echo $project['status']; ?>">
                        <?php echo ucfirst($project['status']); ?>
                    </span>
                </div>
                
                <div class="project-actions">
                    <a href="messages.php?project_id=<?php echo $project['id']; ?>" class="btn btn-primary">
                        Messages
                    </a>
                    <a href="files.php?project_id=<?php echo $project['id']; ?>" class="btn btn-secondary">
                        Files
                    </a>
                </div>
            </div>
            
            <div class="project-content">
                <div class="project-main">
                    <div class="project-details">
                        <h3>Project Details</h3>
                        <div class="detail-grid">
                            <div class="detail-item">
                                <label>Budget:</label>
                                <span>$<?php echo number_format($project['budget'], 2); ?></span>
                            </div>
                            <div class="detail-item">
                                <label>Category:</label>
                                <span><?php echo htmlspecialchars($project['category']); ?></span>
                            </div>
                            <div class="detail-item">
                                <label>Started:</label>
                                <span><?php echo date('M j, Y', strtotime($project['created_at'])); ?></span>
                            </div>
                            <div class="detail-item">
                                <label><?php echo $_SESSION['role'] === 'client' ? 'Freelancer:' : 'Client:'; ?></label>
                                <span>
                                    <?php 
                                    if ($_SESSION['role'] === 'client') {
                                        echo htmlspecialchars($project['freelancer_name'] . ' ' . $project['freelancer_lastname']);
                                    } else {
                                        echo htmlspecialchars($project['client_name'] . ' ' . $project['client_lastname']);
                                    }
                                    ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="project-description">
                            <h4>Description</h4>
                            <p><?php echo nl2br(htmlspecialchars($project['description'])); ?></p>
                        </div>
                    </div>
                    
                    <div class="project-milestones">
                        <div class="section-header">
                            <h3>Milestones</h3>
                            <?php if ($_SESSION['role'] === 'client'): ?>
                                <button class="btn btn-primary" onclick="toggleMilestoneForm()">Add Milestone</button>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($_SESSION['role'] === 'client'): ?>
                            <div id="milestone-form" class="milestone-form" style="display: none;">
                                <form method="POST">
                                    <div class="form-group">
                                        <label>Milestone Title</label>
                                        <input type="text" name="milestone_title" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Description</label>
                                        <textarea name="milestone_description" rows="3"></textarea>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Due Date</label>
                                            <input type="date" name="due_date" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Amount ($)</label>
                                            <input type="number" name="amount" step="0.01" required>
                                        </div>
                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" name="add_milestone" class="btn btn-primary">Add Milestone</button>
                                        <button type="button" onclick="toggleMilestoneForm()" class="btn btn-secondary">Cancel</button>
                                    </div>
                                </form>
                            </div>
                        <?php endif; ?>
                        
                        <div class="milestones-list">
                            <?php if (empty($milestones)): ?>
                                <p class="no-milestones">No milestones created yet.</p>
                            <?php else: ?>
                                <?php foreach ($milestones as $milestone): ?>
                                    <div class="milestone-item">
                                        <div class="milestone-header">
                                            <h4><?php echo htmlspecialchars($milestone['title']); ?></h4>
                                            <span class="milestone-status status-<?php echo $milestone['status']; ?>">
                                                <?php echo ucfirst($milestone['status']); ?>
                                            </span>
                                        </div>
                                        <p><?php echo htmlspecialchars($milestone['description']); ?></p>
                                        <div class="milestone-meta">
                                            <span>Due: <?php echo date('M j, Y', strtotime($milestone['due_date'])); ?></span>
                                            <span>Amount: $<?php echo number_format($milestone['amount'], 2); ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="project-sidebar">
                    <div class="status-update">
                        <h3>Update Status</h3>
                        <form method="POST">
                            <select name="status" class="form-control">
                                <option value="active" <?php echo $project['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="on_hold" <?php echo $project['status'] === 'on_hold' ? 'selected' : ''; ?>>On Hold</option>
                                <option value="completed" <?php echo $project['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo $project['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                    
                    <div class="quick-actions">
                        <h3>Quick Actions</h3>
                        <a href="messages.php?project_id=<?php echo $project['id']; ?>" class="action-link">
                            Send Message
                        </a>
                        <a href="files.php?project_id=<?php echo $project['id']; ?>" class="action-link">
                            Upload File
                        </a>
                        <?php if ($project['status'] === 'completed'): ?>
                            <a href="../reviews/create.php?project_id=<?php echo $project['id']; ?>" class="action-link">
                                Leave Review
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function toggleMilestoneForm() {
            const form = document.getElementById('milestone-form');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }
    </script>
    
    <?php include '../includes/footer.php'; ?>
</body>
</html>
