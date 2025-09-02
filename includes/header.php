<?php
require_once __DIR__ . "/../config/config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . APP_NAME : APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <a href="<?php echo BASE_URL; ?>" class="brand-link">
                    <i class="fas fa-briefcase"></i>
                    <?php echo APP_NAME; ?>
                </a>
            </div>
            
            <div class="nav-menu">
                <a href="<?php echo BASE_URL; ?>jobs/" class="nav-link">Find Jobs</a>
                <a href="<?php echo BASE_URL; ?>freelancers/" class="nav-link">Find Freelancers</a>
                
                <?php if (isLoggedIn()): ?>
                    <div class="nav-dropdown">
                        <a href="#" class="nav-link dropdown-toggle">
                            <i class="fas fa-user"></i>
                            <?php echo $_SESSION['user_name'] ?? 'User'; ?>
                        </a>
                        <div class="dropdown-menu">
                            <a href="<?php echo BASE_URL; ?>dashboard/" class="dropdown-item">Dashboard</a>
                            <a href="<?php echo BASE_URL; ?>profile/" class="dropdown-item">Profile</a>
                            <a href="<?php echo BASE_URL; ?>messages/" class="dropdown-item">Messages</a>
                            <div class="dropdown-divider"></div>
                            <a href="<?php echo BASE_URL; ?>auth/logout.php" class="dropdown-item">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>auth/login.php" class="nav-link">Login</a>
                    <a href="<?php echo BASE_URL; ?>auth/register.php" class="btn btn-primary">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <main class="main-content">
