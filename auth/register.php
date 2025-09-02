<?php
$page_title = 'Register';
require_once '../classes/User.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $role = sanitizeInput($_POST['role'] ?? '');
    
    // Validation
    if (empty($email) || empty($password) || empty($confirmPassword) || empty($role)) {
        $error = 'Please fill in all fields';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match';
    } elseif (!in_array($role, ['client', 'freelancer'])) {
        $error = 'Please select a valid account type';
    } else {
        $user = new User();
        $result = $user->register($email, $password, $role);
        
        if ($result['success']) {
            $success = $result['message'];
            // Clear form data
            $email = $role = '';
        } else {
            $error = $result['message'];
        }
    }
}

require_once '../includes/header.php';
?>

<div class="container">
    <div class="row justify-center">
        <div class="col-4">
            <div class="card mt-5">
                <div class="card-header text-center">
                    <h2>Join <?php echo APP_NAME; ?></h2>
                    <p>Create your account and start connecting with opportunities.</p>
                </div>
                
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" data-validate>
                        <div class="form-group">
                            <label for="role" class="form-label">I want to:</label>
                            <select id="role" name="role" class="form-control" required>
                                <option value="">Select account type</option>
                                <option value="client" <?php echo ($role ?? '') === 'client' ? 'selected' : ''; ?>>
                                    Hire freelancers (Client)
                                </option>
                                <option value="freelancer" <?php echo ($role ?? '') === 'freelancer' ? 'selected' : ''; ?>>
                                    Work as a freelancer
                                </option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                class="form-control" 
                                value="<?php echo htmlspecialchars($email ?? ''); ?>"
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                class="form-control" 
                                required
                                minlength="8"
                            >
                            <small class="text-secondary">Must be at least 8 characters long</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input 
                                type="password" 
                                id="confirm_password" 
                                name="confirm_password" 
                                class="form-control" 
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary" style="width: 100%;">
                                <i class="fas fa-user-plus"></i>
                                Create Account
                            </button>
                        </div>
                        
                        <div class="text-center">
                            <small class="text-secondary">
                                By creating an account, you agree to our 
                                <a href="#">Terms of Service</a> and 
                                <a href="#">Privacy Policy</a>
                            </small>
                        </div>
                    </form>
                </div>
                
                <div class="card-footer text-center">
                    <p>Already have an account? <a href="login.php">Sign in here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
