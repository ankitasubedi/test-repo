<?php
require_once '../config/config.php';

class User {
    private $conn;
    private $table = 'users';
    
    public $id;
    public $email;
    public $password;
    public $role;
    public $status;
    public $email_verified;
    public $verification_token;
    public $created_at;
    public $updated_at;
    
    public function __construct() {
        $this->conn = getDB();
    }
    
    // Register new user
    public function register($email, $password, $role) {
        try {
            // Check if email already exists
            if ($this->emailExists($email)) {
                return ['success' => false, 'message' => 'Email already exists'];
            }
            
            // Validate input
            if (!$this->validateEmail($email)) {
                return ['success' => false, 'message' => 'Invalid email format'];
            }
            
            if (!$this->validatePassword($password)) {
                return ['success' => false, 'message' => 'Password must be at least 8 characters long'];
            }
            
            if (!in_array($role, ['client', 'freelancer'])) {
                return ['success' => false, 'message' => 'Invalid role'];
            }
            
            // Hash password and generate verification token
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $verificationToken = bin2hex(random_bytes(32));
            
            // Insert user
            $query = "INSERT INTO " . $this->table . " 
                     (email, password, role, verification_token) 
                     VALUES (?, ?, ?, ?)";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$email, $hashedPassword, $role, $verificationToken]);
            
            $userId = $this->conn->lastInsertId();
            
            // Create profile based on role
            $this->createProfile($userId, $role);
            
            // Send verification email (implement later)
            // $this->sendVerificationEmail($email, $verificationToken);
            
            return [
                'success' => true, 
                'message' => 'Registration successful. Please check your email to verify your account.',
                'user_id' => $userId
            ];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
        }
    }
    
    // Login user
    public function login($email, $password) {
        try {
            $query = "SELECT * FROM " . $this->table . " WHERE email = ? AND status = 'active'";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() == 1) {
                $user = $stmt->fetch();
                
                if (password_verify($password, $user['password'])) {
                    // Set session variables
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['login_time'] = time();
                    
                    // Get user profile info
                    $profileInfo = $this->getProfileInfo($user['id'], $user['role']);
                    $_SESSION['user_name'] = $profileInfo['name'] ?? 'User';
                    
                    return [
                        'success' => true, 
                        'message' => 'Login successful',
                        'user' => $user,
                        'redirect' => $this->getRedirectUrl($user['role'])
                    ];
                } else {
                    return ['success' => false, 'message' => 'Invalid password'];
                }
            } else {
                return ['success' => false, 'message' => 'User not found or account inactive'];
            }
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Login failed: ' . $e->getMessage()];
        }
    }
    
    // Logout user
    public function logout() {
        session_unset();
        session_destroy();
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    // Check if email exists
    private function emailExists($email) {
        $query = "SELECT id FROM " . $this->table . " WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$email]);
        return $stmt->rowCount() > 0;
    }
    
    // Validate email
    private function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
    
    // Validate password
    private function validatePassword($password) {
        return strlen($password) >= PASSWORD_MIN_LENGTH;
    }
    
    // Create user profile based on role
    private function createProfile($userId, $role) {
        if ($role === 'client') {
            $query = "INSERT INTO client_profiles (user_id, first_name, last_name) VALUES (?, '', '')";
        } else {
            $query = "INSERT INTO freelancer_profiles (user_id, first_name, last_name) VALUES (?, '', '')";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$userId]);
    }
    
    // Get profile information
    private function getProfileInfo($userId, $role) {
        if ($role === 'client') {
            $query = "SELECT CONCAT(first_name, ' ', last_name) as name FROM client_profiles WHERE user_id = ?";
        } else {
            $query = "SELECT CONCAT(first_name, ' ', last_name) as name FROM freelancer_profiles WHERE user_id = ?";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$userId]);
        return $stmt->fetch() ?: ['name' => 'User'];
    }
    
    // Get redirect URL based on role
    private function getRedirectUrl($role) {
        switch ($role) {
            case 'admin':
                return 'admin/dashboard.php';
            case 'client':
                return 'dashboard/client.php';
            case 'freelancer':
                return 'dashboard/freelancer.php';
            default:
                return 'dashboard/';
        }
    }
    
    // Verify email
    public function verifyEmail($token) {
        try {
            $query = "UPDATE " . $this->table . " 
                     SET email_verified = 1, verification_token = NULL 
                     WHERE verification_token = ?";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$token]);
            
            if ($stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Email verified successfully'];
            } else {
                return ['success' => false, 'message' => 'Invalid verification token'];
            }
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Verification failed: ' . $e->getMessage()];
        }
    }
    
    // Request password reset
    public function requestPasswordReset($email) {
        try {
            $query = "SELECT id FROM " . $this->table . " WHERE email = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $resetToken = bin2hex(random_bytes(32));
                $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
                
                // Store reset token (you might want to create a separate table for this)
                $query = "UPDATE " . $this->table . " 
                         SET verification_token = ? 
                         WHERE email = ?";
                
                $stmt = $this->conn->prepare($query);
                $stmt->execute([$resetToken, $email]);
                
                // Send reset email (implement later)
                // $this->sendPasswordResetEmail($email, $resetToken);
                
                return ['success' => true, 'message' => 'Password reset link sent to your email'];
            } else {
                return ['success' => false, 'message' => 'Email not found'];
            }
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Reset request failed: ' . $e->getMessage()];
        }
    }
    
    // Reset password
    public function resetPassword($token, $newPassword) {
        try {
            if (!$this->validatePassword($newPassword)) {
                return ['success' => false, 'message' => 'Password must be at least 8 characters long'];
            }
            
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            $query = "UPDATE " . $this->table . " 
                     SET password = ?, verification_token = NULL 
                     WHERE verification_token = ?";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$hashedPassword, $token]);
            
            if ($stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Password reset successfully'];
            } else {
                return ['success' => false, 'message' => 'Invalid or expired reset token'];
            }
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Password reset failed: ' . $e->getMessage()];
        }
    }
    
    // Get user by ID
    public function getUserById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Update user status
    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table . " SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$status, $id]);
    }
}
?>
