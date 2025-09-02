<?php
require_once '../config/config.php';

class FreelancerProfile {
    private $conn;
    private $table = 'freelancer_profiles';
    
    public function __construct() {
        $this->conn = getDB();
    }
    
    // Get freelancer profile by user ID
    public function getByUserId($userId) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }
    
    // Get freelancer profile by ID
    public function getById($id) {
        $query = "SELECT fp.*, u.email, u.email_verified 
                  FROM " . $this->table . " fp
                  JOIN users u ON fp.user_id = u.id
                  WHERE fp.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Update freelancer profile
    public function update($id, $data) {
        try {
            $query = "UPDATE " . $this->table . " 
                     SET first_name = ?, last_name = ?, phone = ?, address = ?, 
                         title = ?, description = ?, hourly_rate = ?, 
                         portfolio_url = ?, experience_level = ?, availability = ?
                     WHERE id = ?";
            
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([
                $data['first_name'],
                $data['last_name'],
                $data['phone'],
                $data['address'],
                $data['title'],
                $data['description'],
                $data['hourly_rate'],
                $data['portfolio_url'],
                $data['experience_level'],
                $data['availability'],
                $id
            ]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Profile updated successfully'];
            } else {
                return ['success' => false, 'message' => 'Failed to update profile'];
            }
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    // Get freelancer skills
    public function getSkills($freelancerId) {
        $query = "SELECT s.*, fs.proficiency_level 
                  FROM skills s 
                  JOIN freelancer_skills fs ON s.id = fs.skill_id 
                  WHERE fs.freelancer_id = ?
                  ORDER BY s.category, s.name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$freelancerId]);
        return $stmt->fetchAll();
    }
    
    // Add skill to freelancer
    public function addSkill($freelancerId, $skillId, $proficiencyLevel = 'basic') {
        try {
            $query = "INSERT INTO freelancer_skills (freelancer_id, skill_id, proficiency_level) 
                     VALUES (?, ?, ?)
                     ON DUPLICATE KEY UPDATE proficiency_level = VALUES(proficiency_level)";
            
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([$freelancerId, $skillId, $proficiencyLevel]);
            
            return ['success' => $result, 'message' => $result ? 'Skill added successfully' : 'Failed to add skill'];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    // Remove skill from freelancer
    public function removeSkill($freelancerId, $skillId) {
        $query = "DELETE FROM freelancer_skills WHERE freelancer_id = ? AND skill_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$freelancerId, $skillId]);
    }
    
    // Get all freelancers with filters
    public function getAll($filters = [], $limit = 12, $offset = 0) {
        $where = ["fp.availability != 'unavailable'"];
        $params = [];
        
        if (!empty($filters['skills'])) {
            $skillIds = implode(',', array_map('intval', $filters['skills']));
            $where[] = "fp.id IN (SELECT freelancer_id FROM freelancer_skills WHERE skill_id IN ($skillIds))";
        }
        
        if (!empty($filters['experience_level'])) {
            $where[] = "fp.experience_level = ?";
            $params[] = $filters['experience_level'];
        }
        
        if (!empty($filters['hourly_rate_min'])) {
            $where[] = "fp.hourly_rate >= ?";
            $params[] = $filters['hourly_rate_min'];
        }
        
        if (!empty($filters['hourly_rate_max'])) {
            $where[] = "fp.hourly_rate <= ?";
            $params[] = $filters['hourly_rate_max'];
        }
        
        if (!empty($filters['search'])) {
            $where[] = "(fp.title LIKE ? OR fp.description LIKE ? OR CONCAT(fp.first_name, ' ', fp.last_name) LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $whereClause = implode(' AND ', $where);
        
        $query = "SELECT fp.*, 
                         (SELECT GROUP_CONCAT(s.name) FROM skills s 
                          JOIN freelancer_skills fs ON s.id = fs.skill_id 
                          WHERE fs.freelancer_id = fp.id LIMIT 5) as skills_list
                  FROM " . $this->table . " fp
                  WHERE $whereClause
                  ORDER BY fp.average_rating DESC, fp.total_jobs_completed DESC
                  LIMIT $limit OFFSET $offset ";
        
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // Get freelancer statistics
    public function getStats($freelancerId) {
        $stats = [];
        
        // Total proposals submitted
        $query = "SELECT COUNT(*) as count FROM proposals WHERE freelancer_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$freelancerId]);
        $stats['total_proposals'] = $stmt->fetch()['count'];
        
        // Pending proposals
        $query = "SELECT COUNT(*) as count FROM proposals WHERE freelancer_id = ? AND status = 'pending'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$freelancerId]);
        $stats['pending_proposals'] = $stmt->fetch()['count'];
        
        // Active projects
        $query = "SELECT COUNT(*) as count FROM projects WHERE freelancer_id = ? AND status = 'active'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$freelancerId]);
        $stats['active_projects'] = $stmt->fetch()['count'];
        
        // Get profile data for additional stats
        $profile = $this->getById($freelancerId);
        $stats['total_earned'] = $profile['total_earned'] ?? 0;
        $stats['total_jobs_completed'] = $profile['total_jobs_completed'] ?? 0;
        $stats['average_rating'] = $profile['average_rating'] ?? 0;
        
        return $stats;
    }
    
    // Update profile image
    public function updateProfileImage($id, $imagePath) {
        $query = "UPDATE " . $this->table . " SET profile_image = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$imagePath, $id]);
    }
}
?>
