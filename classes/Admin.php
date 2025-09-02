<?php
class Admin {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function getDashboardStats() {
        $stats = [];
        
        // Total users
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM users WHERE role != 'admin'");
        $stats['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Active projects
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM projects WHERE status = 'active'");
        $stats['active_projects'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Total jobs
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM jobs");
        $stats['total_jobs'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Pending proposals
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM proposals WHERE status = 'pending'");
        $stats['pending_proposals'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Revenue (completed projects)
        $stmt = $this->db->query("SELECT SUM(j.budget) as revenue FROM projects p JOIN jobs j ON p.job_id = j.id WHERE p.status = 'completed'");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['total_revenue'] = $result['revenue'] ?? 0;
        
        // Recent registrations (last 30 days)
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
        $stats['recent_registrations'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        return $stats;
    }
    
    public function getAllUsers($limit = 50, $offset = 0) {
        $stmt = $this->db->prepare("
            SELECT u.*, 
                   COUNT(DISTINCT CASE WHEN u.role = 'client' THEN j.id END) as jobs_posted,
                   COUNT(DISTINCT CASE WHEN u.role = 'freelancer' THEN p.id END) as projects_completed
            FROM users u
            LEFT JOIN jobs j ON u.id = j.client_id
            LEFT JOIN projects p ON u.id = p.freelancer_id AND p.status = 'completed'
            WHERE u.role != 'admin'
            GROUP BY u.id
            ORDER BY u.created_at DESC
            LIMIT $limit OFFSET $offset
        ");
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function updateUserStatus($user_id, $status) {
        $stmt = $this->db->prepare("UPDATE users SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $user_id]);
    }
    
    public function deleteUser($user_id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
        return $stmt->execute([$user_id]);
    }
    
    public function getAllJobs($limit = 50, $offset = 0) {
        $stmt = $this->db->prepare("
            SELECT j.*, u.first_name, u.last_name, u.email,
                   COUNT(p.id) as proposal_count
            FROM jobs j
            JOIN users u ON j.client_id = u.id
            LEFT JOIN proposals p ON j.id = p.job_id
            GROUP BY j.id
            ORDER BY j.created_at DESC
            LIMIT $limit OFFSET $offset
        ");
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function updateJobStatus($job_id, $status) {
        $stmt = $this->db->prepare("UPDATE jobs SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $job_id]);
    }
    
    public function deleteJob($job_id) {
        $stmt = $this->db->prepare("DELETE FROM jobs WHERE id = ?");
        return $stmt->execute([$job_id]);
    }
    
    public function getAllProjects($limit = 50, $offset = 0) {
        $stmt = $this->db->prepare("
            SELECT p.*, j.title, j.budget,
                   c.first_name as client_name, c.last_name as client_lastname,
                   f.first_name as freelancer_name, f.last_name as freelancer_lastname
            FROM projects p
            JOIN jobs j ON p.job_id = j.id
            JOIN users c ON p.client_id = c.id
            JOIN users f ON p.freelancer_id = f.id
            ORDER BY p.created_at DESC
            LIMIT $limit OFFSET $offset
        ");
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getRecentActivity($limit = 20) {
        $activities = [];
        
        // Recent user registrations
        $stmt = $this->db->prepare("
            SELECT 'user_registered' as type, first_name, last_name, created_at 
            FROM users 
            WHERE role != 'admin' 
            ORDER BY created_at DESC 
            LIMIT $limit
        ");
        $stmt->execute([$limit/4]);
        $activities = array_merge($activities, $stmt->fetchAll(PDO::FETCH_ASSOC));
        
        // Recent job posts
        $stmt = $this->db->prepare("
            SELECT 'job_posted' as type, j.title, u.first_name, u.last_name, j.created_at 
            FROM jobs j 
            JOIN users u ON j.client_id = u.id 
            ORDER BY j.created_at DESC 
            LIMIT $limit
        ");
        $stmt->execute([$limit/4]);
        $activities = array_merge($activities, $stmt->fetchAll(PDO::FETCH_ASSOC));
        
        // Recent project starts
        $stmt = $this->db->prepare("
            SELECT 'project_started' as type, j.title, c.first_name, c.last_name, p.created_at 
            FROM projects p 
            JOIN jobs j ON p.job_id = j.id 
            JOIN users c ON p.client_id = c.id 
            ORDER BY p.created_at DESC 
            LIMIT $limit
        ");
        $stmt->execute([$limit/4]);
        $activities = array_merge($activities, $stmt->fetchAll(PDO::FETCH_ASSOC));
        
        // Sort by date
        usort($activities, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        
        return array_slice($activities, 0, $limit);
    }
}
?>
