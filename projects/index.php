<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Project.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

$project = new Project(getDB());
$projects = $project->getProjectsByUser($_SESSION['user_id'], $_SESSION['role']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Projects - FreelanceHub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>My Projects</h1>
            <p>Manage your active projects and collaborations</p>
        </div>
        
        <?php if (empty($projects)): ?>
            <div class="empty-state">
                <h3>No Projects Yet</h3>
                <p>You don't have any active projects at the moment.</p>
                <?php if ($_SESSION['role'] === 'freelancer'): ?>
                    <a href="../jobs/index.php" class="btn btn-primary">Browse Jobs</a>
                <?php else: ?>
                    <a href="../jobs/post.php" class="btn btn-primary">Post a Job</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="projects-grid">
                <?php foreach ($projects as $proj): ?>
                    <div class="project-card">
                        <div class="project-header">
                            <h3><?php echo htmlspecialchars($proj['title']); ?></h3>
                            <span class="status-badge status-<?php echo $proj['status']; ?>">
                                <?php echo ucfirst($proj['status']); ?>
                            </span>
                        </div>
                        
                        <div class="project-info">
                            <p class="project-budget">Budget: $<?php echo number_format($proj['budget'], 2); ?></p>
                            <p class="project-participants">
                                <?php if ($_SESSION['role'] === 'client'): ?>
                                    <strong>Freelancer:</strong> <?php echo htmlspecialchars($proj['freelancer_name'] . ' ' . $proj['freelancer_lastname']); ?>
                                <?php else: ?>
                                    <strong>Client:</strong> <?php echo htmlspecialchars($proj['client_name'] . ' ' . $proj['client_lastname']); ?>
                                <?php endif; ?>
                            </p>
                            <p class="project-date">Started: <?php echo date('M j, Y', strtotime($proj['created_at'])); ?></p>
                        </div>
                        
                        <div class="project-description">
                            <p><?php echo htmlspecialchars(substr($proj['description'], 0, 150)) . '...'; ?></p>
                        </div>
                        
                        <div class="project-actions">
                            <a href="view.php?id=<?php echo $proj['id']; ?>" class="btn btn-primary">View Project</a>
                            <a href="messages.php?project_id=<?php echo $proj['id']; ?>" class="btn btn-secondary">Messages</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <?php include '../includes/footer.php'; ?>
</body>
</html>/** 
