<?php
$page_title = 'Email Verification';
require_once '../classes/User.php';

$message = '';
$success = false;
$token = $_GET['token'] ?? '';

if (!empty($token)) {
    $user = new User();
    $result = $user->verifyEmail($token);
    
    $message = $result['message'];
    $success = $result['success'];
} else {
    $message = 'Invalid verification link';
}

require_once '../includes/header.php';
?>

<div class="container">
    <div class="row justify-center">
        <div class="col-4">
            <div class="card mt-5">
                <div class="card-header text-center">
                    <h2>Email Verification</h2>
                </div>
                
                <div class="card-body text-center">
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle fa-3x mb-3" style="color: var(--success-color);"></i>
                            <h4>Email Verified Successfully!</h4>
                            <p><?php echo $message; ?></p>
                            <a href="login.php" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt"></i>
                                Login to Your Account
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-error">
                            <i class="fas fa-times-circle fa-3x mb-3" style="color: var(--error-color);"></i>
                            <h4>Verification Failed</h4>
                            <p><?php echo $message; ?></p>
                            <a href="register.php" class="btn btn-primary">
                                <i class="fas fa-user-plus"></i>
                                Create New Account
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
